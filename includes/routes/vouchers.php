<?php
// Vouchers: admins create them, customers type the code at checkout.
// The server is the source of truth for every discount - the checkout page only displays what it is told.

// ---------- Shared helpers (also used by the checkout route in shop.php) ----------

function voucher_normalize_code($v): string
{
    return strtoupper(trim((string)$v));
}

// Looks a voucher up by code. $lock = true inside the checkout transaction so two orders cannot
// use the last remaining use at the same time.
function voucher_find(string $code, bool $lock = false): array
{
    $v = q('SELECT * FROM vouchers WHERE code = ?' . ($lock ? ' FOR UPDATE' : ''), [$code])->fetch();
    if (!$v) {
        fail(404, 'Invalid voucher code.');
    }
    return $v;
}

// Checks every rule and returns the peso discount for this subtotal (items only, shipping is never discounted).
function voucher_discount(array $v, int $uid, float $subtotal): float
{
    $now = date('Y-m-d H:i:s');
    if ((int)$v['is_active'] !== 1) {
        fail(409, 'This voucher is no longer active.');
    }
    if ($v['starts_at'] && $v['starts_at'] > $now) {
        fail(409, 'This voucher is not active yet.');
    }
    if ($v['expires_at'] && $v['expires_at'] < $now) {
        fail(409, 'This voucher has expired.');
    }
    if ($v['usage_limit'] !== null && (int)$v['used_count'] >= (int)$v['usage_limit']) {
        fail(409, 'This voucher has been fully redeemed.');
    }
    $mine = (int)q('SELECT COUNT(*) FROM voucher_redemptions WHERE voucher_id = ? AND user_id = ?', [$v['voucher_id'], $uid])->fetchColumn();
    if ($mine >= (int)$v['per_user_limit']) {
        fail(409, 'You have already used this voucher.');
    }
    if ($subtotal < (float)$v['min_spend']) {
        fail(409, 'Spend at least ₱' . number_format((float)$v['min_spend'], 2) . ' on items to use this voucher.');
    }
    if ($v['discount_type'] === 'PERCENT') {
        $d = $subtotal * ((float)$v['discount_value'] / 100);
        if ($v['max_discount'] !== null) {
            $d = min($d, (float)$v['max_discount']);
        }
    } else {
        $d = (float)$v['discount_value'];
    }
    $d = round(min($d, $subtotal), 2);
    if ($d <= 0) {
        fail(409, 'This voucher gives no discount on your current items.');
    }
    return $d;
}

// Called inside the checkout transaction once the order row exists.
function voucher_record(array $v, int $uid, int $orderId, float $discount): void
{
    q('INSERT INTO voucher_redemptions (voucher_id, user_id, order_id, discount_amount, redeemed_at) VALUES (?,?,?,?,?)',
        [$v['voucher_id'], $uid, $orderId, $discount, date('Y-m-d H:i:s')]);
    q('UPDATE vouchers SET used_count = used_count + 1 WHERE voucher_id = ?', [$v['voucher_id']]);
}

// Called when an order is cancelled: the use goes back to the voucher and to the customer.
function release_voucher(int $orderId): void
{
    foreach (q('SELECT redemption_id, voucher_id FROM voucher_redemptions WHERE order_id = ?', [$orderId])->fetchAll() as $r) {
        q('UPDATE vouchers SET used_count = GREATEST(used_count - 1, 0) WHERE voucher_id = ?', [$r['voucher_id']]);
        q('DELETE FROM voucher_redemptions WHERE redemption_id = ?', [$r['redemption_id']]);
    }
}

function voucher_status(array $v): string
{
    $now = date('Y-m-d H:i:s');
    if ((int)$v['is_active'] !== 1) {
        return 'DISABLED';
    }
    if ($v['expires_at'] && $v['expires_at'] < $now) {
        return 'EXPIRED';
    }
    if ($v['starts_at'] && $v['starts_at'] > $now) {
        return 'SCHEDULED';
    }
    if ($v['usage_limit'] !== null && (int)$v['used_count'] >= (int)$v['usage_limit']) {
        return 'USED_UP';
    }
    return 'ACTIVE';
}

function map_voucher(array $v): array
{
    return [
        'voucherId'     => (int)$v['voucher_id'],
        'code'          => $v['code'],
        'description'   => $v['description'],
        'discountType'  => $v['discount_type'],
        'discountValue' => (float)$v['discount_value'],
        'minSpend'      => (float)$v['min_spend'],
        'maxDiscount'   => $v['max_discount'] !== null ? (float)$v['max_discount'] : null,
        'usageLimit'    => $v['usage_limit'] !== null ? (int)$v['usage_limit'] : null,
        'perUserLimit'  => (int)$v['per_user_limit'],
        'usedCount'     => (int)$v['used_count'],
        'startsAt'      => iso($v['starts_at']),
        'expiresAt'     => iso($v['expires_at']),
        'isActive'      => (int)$v['is_active'] === 1,
        'status'        => voucher_status($v),
        'createdAt'     => iso($v['created_at']),
    ];
}

// ---------- Customer: check a code before placing the order ----------
route('POST', '/api/vouchers/validate', function () {
    $u = current_user();
    $uid = (int)$u['user_id'];
    $b = body_json();
    $code = voucher_normalize_code($b['code'] ?? '');
    if ($code === '') {
        fail(400, 'Please enter a voucher code.');
    }

    // Same items the checkout page is about to order: one "buy now" product, or the selected cart rows / whole cart
    if (isset($b['buyNow']) && is_array($b['buyNow'])) {
        $pid = (int)($b['buyNow']['productId'] ?? 0);
        $subtotal = (float)q("SELECT COALESCE(SUM(price), 0) FROM products WHERE product_id = ? AND status = 'AVAILABLE'", [$pid])->fetchColumn();
        if ($subtotal <= 0) {
            fail(400, 'This item is no longer available.');
        }
    } else {
        $sql = 'SELECT COALESCE(SUM(c.quantity * p.price), 0) FROM cart_items c JOIN products p ON p.product_id = c.product_id WHERE c.user_id = ?';
        $params = [$uid];
        if (array_key_exists('cartIds', $b)) {
            $ids = is_array($b['cartIds']) ? array_values(array_unique(array_filter(array_map('intval', $b['cartIds']), fn($n) => $n > 0))) : [];
            if (!$ids) {
                fail(400, 'No items selected for checkout.');
            }
            $sql .= ' AND c.cart_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')';
            $params = array_merge($params, $ids);
        }
        $subtotal = (float)q($sql, $params)->fetchColumn();
        if ($subtotal <= 0) {
            fail(400, 'Your cart is empty.');
        }
    }

    $v = voucher_find($code);
    $discount = voucher_discount($v, $uid, $subtotal);
    return [
        'code'           => $v['code'],
        'description'    => $v['description'],
        'discountType'   => $v['discount_type'],
        'discountValue'  => (float)$v['discount_value'],
        'discountAmount' => $discount,
        'subtotal'       => round($subtotal, 2),
    ];
});

// ---------- Admin: manage vouchers ----------
function voucher_num(array $b, string $key, bool $required = false): ?float
{
    if (!array_key_exists($key, $b) || $b[$key] === null || $b[$key] === '') {
        if ($required) {
            fail(400, "$key is required.");
        }
        return null;
    }
    if (!is_numeric($b[$key])) {
        fail(400, "$key must be a number.");
    }
    return (float)$b[$key];
}

function voucher_date(array $b, string $key): ?string
{
    $raw = trim((string)($b[$key] ?? ''));
    if ($raw === '') {
        return null;
    }
    $t = strtotime(str_replace('T', ' ', $raw));
    if ($t === false) {
        fail(400, "$key is not a valid date.");
    }
    return date('Y-m-d H:i:s', $t);
}

// Validates the form body shared by create and update
function voucher_input(array $b): array
{
    $code = voucher_normalize_code(str_field($b, 'code', 30, true));
    if (!preg_match('/^[A-Z0-9_-]{3,30}$/', $code)) {
        fail(400, 'Code must be 3-30 characters: letters, numbers, dash or underscore.');
    }
    $type = strtoupper((string)($b['discountType'] ?? ''));
    if (!in_array($type, ['PERCENT', 'FIXED'], true)) {
        fail(400, 'Discount type must be PERCENT or FIXED.');
    }
    $value = voucher_num($b, 'discountValue', true);
    if ($type === 'PERCENT' && ($value < 1 || $value > 100)) {
        fail(400, 'A percent discount must be between 1 and 100.');
    }
    if ($type === 'FIXED' && ($value <= 0 || $value > 100000)) {
        fail(400, 'A fixed discount must be more than 0 and at most 100,000.');
    }
    $minSpend = voucher_num($b, 'minSpend') ?? 0.0;
    if ($minSpend < 0) {
        fail(400, 'Minimum spend cannot be negative.');
    }
    $maxDiscount = voucher_num($b, 'maxDiscount');
    if ($maxDiscount !== null && $maxDiscount <= 0) {
        fail(400, 'Maximum discount must be more than 0.');
    }
    if ($type === 'FIXED') {
        $maxDiscount = null;   // the cap only makes sense for percent vouchers
    }
    $usageLimit = voucher_num($b, 'usageLimit');
    if ($usageLimit !== null && ($usageLimit < 1 || $usageLimit != floor($usageLimit))) {
        fail(400, 'Total uses must be a whole number of at least 1 (or empty for unlimited).');
    }
    $perUser = voucher_num($b, 'perUserLimit') ?? 1.0;
    if ($perUser < 1 || $perUser != floor($perUser)) {
        fail(400, 'Uses per customer must be a whole number of at least 1.');
    }
    $starts = voucher_date($b, 'startsAt');
    $expires = voucher_date($b, 'expiresAt');
    if ($starts && $expires && $expires <= $starts) {
        fail(400, 'The expiry must be after the start date.');
    }
    return [
        'code' => $code, 'type' => $type, 'value' => $value, 'minSpend' => $minSpend, 'maxDiscount' => $maxDiscount,
        'usageLimit' => $usageLimit !== null ? (int)$usageLimit : null, 'perUser' => (int)$perUser,
        'starts' => $starts, 'expires' => $expires,
        'description' => clean_text(str_field($b, 'description', 150)) ?: null,
    ];
}

route('GET', '/api/admin/vouchers', function () {
    admin_id();
    return array_map('map_voucher', q('SELECT * FROM vouchers ORDER BY voucher_id DESC')->fetchAll());
});

route('POST', '/api/admin/vouchers', function () {
    $aid = admin_id();
    $in = voucher_input(body_json());
    if (q('SELECT 1 FROM vouchers WHERE code = ?', [$in['code']])->fetch()) {
        fail(409, 'A voucher with this code already exists.');
    }
    q('INSERT INTO vouchers (code, description, discount_type, discount_value, min_spend, max_discount, usage_limit, per_user_limit, starts_at, expires_at, is_active, created_at)
       VALUES (?,?,?,?,?,?,?,?,?,?,1,?)',
        [$in['code'], $in['description'], $in['type'], $in['value'], $in['minSpend'], $in['maxDiscount'], $in['usageLimit'], $in['perUser'], $in['starts'], $in['expires'], date('Y-m-d H:i:s')]);
    $id = insert_id();
    audit($aid, 'Created voucher ' . $in['code'], 'vouchers');
    return map_voucher(q('SELECT * FROM vouchers WHERE voucher_id = ?', [$id])->fetch());
});

route('PUT', '/api/admin/vouchers/(\d+)', function (int $id) {
    $aid = admin_id();
    $cur = q('SELECT * FROM vouchers WHERE voucher_id = ?', [$id])->fetch();
    if (!$cur) {
        fail(404, 'Voucher not found.');
    }
    $in = voucher_input(body_json());
    if ($in['code'] !== $cur['code']) {
        if ((int)$cur['used_count'] > 0) {
            fail(409, 'The code of a voucher that has been used cannot be changed.');
        }
        if (q('SELECT 1 FROM vouchers WHERE code = ? AND voucher_id <> ?', [$in['code'], $id])->fetch()) {
            fail(409, 'A voucher with this code already exists.');
        }
    }
    if ($in['usageLimit'] !== null && $in['usageLimit'] < (int)$cur['used_count']) {
        fail(409, 'Total uses cannot be lower than the ' . (int)$cur['used_count'] . ' already used.');
    }
    q('UPDATE vouchers SET code = ?, description = ?, discount_type = ?, discount_value = ?, min_spend = ?, max_discount = ?,
          usage_limit = ?, per_user_limit = ?, starts_at = ?, expires_at = ? WHERE voucher_id = ?',
        [$in['code'], $in['description'], $in['type'], $in['value'], $in['minSpend'], $in['maxDiscount'], $in['usageLimit'], $in['perUser'], $in['starts'], $in['expires'], $id]);
    audit($aid, 'Updated voucher ' . $in['code'], 'vouchers');
    return map_voucher(q('SELECT * FROM vouchers WHERE voucher_id = ?', [$id])->fetch());
});

// Vouchers are never deleted (orders keep a record of the code used) - switch them off instead.
route('PUT', '/api/admin/vouchers/(\d+)/status', function (int $id) {
    $aid = admin_id();
    $active = qs_bool('isActive');
    $cur = q('SELECT * FROM vouchers WHERE voucher_id = ?', [$id])->fetch();
    if (!$cur) {
        fail(404, 'Voucher not found.');
    }
    q('UPDATE vouchers SET is_active = ? WHERE voucher_id = ?', [$active ? 1 : 0, $id]);
    audit($aid, ($active ? 'Enabled' : 'Disabled') . ' voucher ' . $cur['code'], 'vouchers');
    return map_voucher(q('SELECT * FROM vouchers WHERE voucher_id = ?', [$id])->fetch());
});
