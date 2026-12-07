<?php
// Cart, orders, shipments

const PAYMENT_METHODS = ['GCash', 'Card', 'Cash on Delivery'];
const ORDER_FLOW = ['PENDING', 'PACKED', 'SHIPPED', 'DELIVERED'];

// ---------- Cart ----------
function map_cart_row(array $r): array
{
    return [
        'cartId'   => (int)$r['cart_id'],
        'userId'   => (int)$r['user_id'],
        'quantity' => (int)$r['quantity'],
        'product'  => map_product($r),
    ];
}

route('GET', '/api/cart/user/(\d+)', function (int $uid) {
    require_self($uid);
    $rows = q('SELECT c.cart_id, c.user_id, c.quantity, p.*
               FROM cart_items c JOIN products p ON p.product_id = c.product_id
               WHERE c.user_id = ? ORDER BY c.cart_id DESC', [$uid])->fetchAll();
    return array_map('map_cart_row', $rows);
});

route('POST', '/api/cart/add', function () {
    $uid = qs_int('userId');
    $pid = qs_int('productId');
    if (!$uid || !$pid) {
        fail(400, 'userId and productId are required.');
    }
    require_self($uid);
    $p = q('SELECT * FROM products WHERE product_id = ?', [$pid])->fetch();
    if (!$p || $p['status'] !== 'AVAILABLE') {
        fail(404, 'This item is no longer available.');
    }
    $existing = q('SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?', [$uid, $pid])->fetch();
    if ($existing) {
        if ((int)$existing['quantity'] + 1 > (int)$p['stock_quantity']) {
            fail(409, 'This item is already in your cart (only ' . (int)$p['stock_quantity'] . ' in stock).');
        }
        q('UPDATE cart_items SET quantity = quantity + 1 WHERE cart_id = ?', [$existing['cart_id']]);
        $cartId = (int)$existing['cart_id'];
    } else {
        if ((int)$p['stock_quantity'] < 1) {
            fail(409, 'This item is out of stock.');
        }
        q('INSERT INTO cart_items (user_id, product_id, quantity, added_at) VALUES (?,?,?,?)', [$uid, $pid, 1, date('Y-m-d H:i:s')]);
        $cartId = insert_id();
    }
    return ['cartId' => $cartId, 'message' => 'Added to cart.'];
});

route('DELETE', '/api/cart/(\d+)', function (int $cartId) {
    $u = current_user();
    $n = q('DELETE FROM cart_items WHERE cart_id = ? AND user_id = ?', [$cartId, $u['user_id']])->rowCount();
    if (!$n) {
        fail(404, 'Cart item not found.');
    }
    return ['deleted' => true];
});

// ---------- Payment details ----------
// Only a masked summary is ever stored (never a full card number, CVV or card holder name).
const CARD_BRANDS = ['Visa', 'Mastercard', 'American Express', 'JCB'];

// True once database/add_payment_details.sql has been run; until then checkout keeps working without the column.
function orders_has_payment_details(): bool
{
    static $has = null;
    if ($has === null) {
        $has = (bool)q("SELECT 1 FROM information_schema.COLUMNS
                        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'payment_details'")->fetchColumn();
    }
    return $has;
}

// Validates what the checkout page sent for the chosen payment method.
// Returns the masked summary to store (e.g. "GCash 0917***4567", "Visa ending 4242"), or null for Cash on Delivery.
function payment_details_from_body(string $payment, array $b): ?string
{
    if ($payment === 'GCash') {
        $mobile = preg_replace('/[\s\-]/', '', (string)($b['gcashNumber'] ?? ''));
        if (preg_match('/^(?:\+?63)(9\d{9})$/', $mobile, $m)) {
            $mobile = '0' . $m[1];
        }
        if (!preg_match('/^09\d{9}$/', $mobile)) {
            fail(400, 'Please enter a valid GCash mobile number (e.g. 0917 123 4567).');
        }
        return 'GCash ' . substr($mobile, 0, 4) . '***' . substr($mobile, -4);
    }
    if ($payment === 'Card') {
        $brand = (string)($b['cardBrand'] ?? '');
        $last4 = (string)($b['cardLast4'] ?? '');
        $month = (int)($b['cardExpMonth'] ?? 0);
        $year  = (int)($b['cardExpYear'] ?? 0);
        if (!in_array($brand, CARD_BRANDS, true) || !preg_match('/^\d{4}$/', $last4)) {
            fail(400, 'Please enter valid card details.');
        }
        if ($month < 1 || $month > 12 || $year < (int)date('Y') || ($year === (int)date('Y') && $month < (int)date('n'))) {
            fail(400, 'This card has expired or the expiry date is invalid.');
        }
        return $brand . ' ending ' . $last4;
    }
    return null;
}

// ---------- Checkout ----------
// Shipping fees in pesos. The server is the source of truth: the checkout page only displays these.
const SHIPPING_RATES = ['standard' => 49.00, 'express' => 99.00];

route('POST', '/api/orders/checkout/(\d+)', function (int $uid) {
    require_self($uid);
    $b = body_json();
    $address = clean_text(str_field($b, 'shippingAddress', 500, true));
    $payment = (string)($b['paymentMethod'] ?? 'Cash on Delivery');
    if (!in_array($payment, PAYMENT_METHODS, true)) {
        fail(400, 'Invalid payment method.');
    }
    $paymentDetails = payment_details_from_body($payment, $b);   // masked summary, or a 400 if the details are wrong
    $shippingOption = $b['shippingOption'] ?? '';
    if (!is_string($shippingOption) || !array_key_exists($shippingOption, SHIPPING_RATES)) {
        fail(400, 'Invalid shipping option.');
    }
    $shippingFee = SHIPPING_RATES[$shippingOption];
    $voucherCode = voucher_normalize_code($b['voucherCode'] ?? '');   // optional

    // Direct checkout ("buy now"): one product, nothing is read from or written to the cart.
    // Otherwise: optionally only the selected cart rows (cartIds); without it, the whole cart is used.
    if (isset($b['buyNow']) && is_array($b['buyNow'])) {
        $pid = (int)($b['buyNow']['productId'] ?? 0);
        if ($pid < 1) {
            fail(400, 'No item selected for checkout.');
        }
        $items = q('SELECT NULL AS cart_id, 1 AS quantity, p.product_id, p.item_name, p.price
                    FROM products p WHERE p.product_id = ? AND p.status = \'AVAILABLE\'', [$pid])->fetchAll();
        if (!$items) {
            fail(404, 'This item is no longer available.');
        }
    } else {
        $sql = 'SELECT c.cart_id, c.quantity, p.product_id, p.item_name, p.price
                FROM cart_items c JOIN products p ON p.product_id = c.product_id WHERE c.user_id = ?';
        $params = [$uid];
        if (array_key_exists('cartIds', $b)) {
            $ids = is_array($b['cartIds']) ? array_values(array_unique(array_filter(array_map('intval', $b['cartIds']), fn($v) => $v > 0))) : [];
            if (!$ids) {
                fail(400, 'No items selected for checkout.');
            }
            $sql .= ' AND c.cart_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')';
            $params = array_merge($params, $ids);
        }
        $items = q($sql, $params)->fetchAll();
        if (!$items) {
            fail(400, 'Your cart is empty.');
        }
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $total = 0.0;
        foreach ($items as $it) {
            // Atomic na bawas sa stock: mabibigo kung may nakabili na o hindi na available.
            $n = q("UPDATE products SET stock_quantity = stock_quantity - ?
                    WHERE product_id = ? AND status = 'AVAILABLE' AND stock_quantity >= ?",
                [$it['quantity'], $it['product_id'], $it['quantity']])->rowCount();
            if (!$n) {
                throw new ApiError('"' . $it['item_name'] . '" is no longer available. Please remove it from your cart.', 409);
            }
            q("UPDATE products SET status = 'SOLD' WHERE product_id = ? AND stock_quantity <= 0", [$it['product_id']]);
            $total += (float)$it['price'] * (int)$it['quantity'];
        }
        // Optional voucher: re-checked here (with a row lock) so the discount can never be forged from the browser.
        $voucher = null;
        $discount = 0.0;
        if ($voucherCode !== '') {
            $voucher = voucher_find($voucherCode, true);
            $discount = voucher_discount($voucher, $uid, $total);
        }
        q('INSERT INTO orders (buyer_id, order_status, total_amount, shipping_address, payment_method, shipping_option, shipping_fee, voucher_code, discount_amount, order_date)
           VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$uid, 'PENDING', round($total - $discount + $shippingFee, 2), $address, $payment, $shippingOption, $shippingFee,
             $voucher ? $voucher['code'] : null, $voucher ? $discount : null, date('Y-m-d H:i:s')]);
        $orderId = insert_id();
        if ($paymentDetails !== null && orders_has_payment_details()) {
            q('UPDATE orders SET payment_details = ? WHERE order_id = ?', [$paymentDetails, $orderId]);
        }
        if ($voucher) {
            voucher_record($voucher, $uid, $orderId, $discount);
        }
        foreach ($items as $it) {
            q('INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?,?,?,?)',
                [$orderId, $it['product_id'], $it['quantity'], $it['price']]);
        }
        q('INSERT INTO shipments (order_id, status, tracking_number, courier_company, estimated_delivery_date) VALUES (?,?,?,?,?)',
            [$orderId, 'PENDING', 'UKY' . date('ymd') . strtoupper(bin2hex(random_bytes(3))), 'Ukay Express', date('Y-m-d', strtotime('+5 days'))]);
        // Only the cart items that were just ordered leave the cart (a direct "buy now" order never touched it)
        $orderedCartIds = array_values(array_filter(array_map('intval', array_column($items, 'cart_id'))));
        if ($orderedCartIds) {
            q('DELETE FROM cart_items WHERE user_id = ? AND cart_id IN (' . implode(',', array_fill(0, count($orderedCartIds), '?')) . ')',
                array_merge([$uid], $orderedCartIds));
        }

        notify($uid, 'Order placed', "Your order #$orderId has been placed.", $orderId);
        notify_admins('New order', "New order #$orderId is waiting to be prepared.", $orderId);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    audit_user($uid, "Placed order #$orderId" . (!empty($voucher) ? " (voucher {$voucher['code']})" : ''), 'orders');
    return map_order(q('SELECT * FROM orders WHERE order_id = ?', [$orderId])->fetch());
});

// ---------- Orders ----------
function load_order(int $id): array
{
    $o = q('SELECT * FROM orders WHERE order_id = ?', [$id])->fetch();
    if (!$o) {
        fail(404, 'Order not found.');
    }
    return $o;
}

function assert_order_access(array $o, array $u): void
{
    $ok = $u['role'] === 'admin' || (int)$o['buyer_id'] === (int)$u['user_id'];
    if (!$ok) {
        fail(403, 'You do not have access to this order.');
    }
}

route('GET', '/api/orders/customer/(\d+)', function (int $uid) {
    require_self($uid, true);
    $rows = q('SELECT * FROM orders WHERE buyer_id = ? ORDER BY order_id DESC', [$uid])->fetchAll();
    $n = count($rows);   // newest first, so the newest order has the highest number and the oldest is #1
    return array_map(fn($r, $i) => map_order($r, $n - $i), $rows, array_keys($rows));
});

route('GET', '/api/orders/(\d+)/items', function (int $id) {
    $u = current_user();
    $o = load_order($id);
    assert_order_access($o, $u);
    $rows = q('SELECT oi.quantity, oi.price_at_purchase, p.*
               FROM order_items oi JOIN products p ON p.product_id = oi.product_id
               WHERE oi.order_id = ?', [$id])->fetchAll();
    return array_map(fn($r) => [
        'quantity'        => (int)$r['quantity'],
        'priceAtPurchase' => (float)$r['price_at_purchase'],
        'product'         => map_product($r),
    ], $rows);
});

// Puts every item of an order back in stock (used when an order is cancelled by the customer or an admin)
function restock_order(int $orderId): void
{
    foreach (q('SELECT product_id, quantity FROM order_items WHERE order_id = ?', [$orderId])->fetchAll() as $it) {
        q('UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?', [$it['quantity'], $it['product_id']]);
        q("UPDATE products SET status = 'AVAILABLE' WHERE product_id = ? AND status = 'SOLD' AND stock_quantity > 0", [$it['product_id']]);
    }
}

// Customer cancel (PENDING lang) - ibinabalik ang stock
route('PUT', '/api/orders/(\d+)/cancel', function (int $id) {
    $u = current_user();
    $o = load_order($id);
    if ((int)$o['buyer_id'] !== (int)$u['user_id']) {
        fail(403, 'You can only cancel your own orders.');
    }
    if ($o['order_status'] !== 'PENDING') {
        fail(409, 'Only pending orders can be cancelled.');
    }
    $pdo = db();
    $pdo->beginTransaction();
    try {
        restock_order($id);
        release_voucher($id);
        q("UPDATE orders SET order_status = 'CANCELLED' WHERE order_id = ?", [$id]);
        q("UPDATE shipments SET status = 'CANCELLED' WHERE order_id = ?", [$id]);
        notify((int)$u['user_id'], 'Order cancelled', "Your order #$id was cancelled.", $id);
        notify_admins('Order cancelled', "Order #$id was cancelled by the customer.", $id);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    audit_user((int)$u['user_id'], "Cancelled order #$id", 'orders');
    return map_order(load_order($id));
});

// Admin lang: PENDING -> PACKED -> SHIPPED -> DELIVERED
route('PUT', '/api/orders/(\d+)/status', function (int $id) {
    $u = require_role('admin');
    $o = load_order($id);
    assert_order_access($o, $u);
    $new = strtoupper((string)($_GET['status'] ?? (body_json()['status'] ?? '')));
    $cur = $o['order_status'];
    $ci = array_search($cur, ORDER_FLOW, true);
    $ni = array_search($new, ORDER_FLOW, true);
    if ($ni === false) {
        fail(400, 'Status must be one of: ' . implode(', ', ORDER_FLOW) . '.');
    }
    if ($ci === false || $ni !== $ci + 1) {
        fail(409, "Cannot change order from $cur to $new.");
    }
    q('UPDATE orders SET order_status = ? WHERE order_id = ?', [$new, $id]);
    $now = date('Y-m-d H:i:s');
    if ($new === 'SHIPPED') {
        q('UPDATE shipments SET status = ?, shipped_date = ? WHERE order_id = ?', [$new, $now, $id]);
    } elseif ($new === 'DELIVERED') {
        q('UPDATE shipments SET status = ?, delivered_date = ? WHERE order_id = ?', [$new, $now, $id]);
    } else {
        q('UPDATE shipments SET status = ? WHERE order_id = ?', [$new, $id]);
    }
    notify((int)$o['buyer_id'], 'Order update', "Your order #$id is now $new.", $id);
    audit((int)$u['user_id'], "Set order #$id to $new", 'orders');
    return map_order(load_order($id));
});

// Admin exception 1: cancel an order that has not been shipped yet (PENDING or PACKED). Items go back to stock.
route('PUT', '/api/admin/orders/(\d+)/cancel', function (int $id) {
    $u = require_role('admin');
    $o = load_order($id);
    if (!in_array($o['order_status'], ['PENDING', 'PACKED'], true)) {
        fail(409, 'Only PENDING or PACKED orders can be cancelled (this one is ' . $o['order_status'] . ').');
    }
    $pdo = db();
    $pdo->beginTransaction();
    try {
        restock_order($id);
        release_voucher($id);
        q("UPDATE orders SET order_status = 'CANCELLED' WHERE order_id = ?", [$id]);
        q("UPDATE shipments SET status = 'CANCELLED' WHERE order_id = ?", [$id]);
        notify((int)$o['buyer_id'], 'Order cancelled', "Your order #$id was cancelled by the store. Please contact us if you have questions.", $id);
        audit((int)$u['user_id'], "Cancelled order #$id (was {$o['order_status']})", 'orders');
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return map_order(load_order($id));
});

// Admin exception 2: undo the last step (PACKED -> PENDING, SHIPPED -> PACKED). Delivered orders are final.
route('PUT', '/api/admin/orders/(\d+)/undo', function (int $id) {
    $u = require_role('admin');
    $o = load_order($id);
    $cur = $o['order_status'];
    $ci = array_search($cur, ORDER_FLOW, true);
    if ($ci === false || $ci < 1 || $cur === 'DELIVERED') {
        fail(409, $cur === 'DELIVERED' ? 'A delivered order cannot be undone.' : "Nothing to undo for a $cur order.");
    }
    $prev = ORDER_FLOW[$ci - 1];
    $pdo = db();
    $pdo->beginTransaction();
    try {
        q('UPDATE orders SET order_status = ? WHERE order_id = ?', [$prev, $id]);
        if ($cur === 'SHIPPED') {
            q('UPDATE shipments SET status = ?, shipped_date = NULL WHERE order_id = ?', [$prev, $id]);
        } else {
            q('UPDATE shipments SET status = ? WHERE order_id = ?', [$prev, $id]);
        }
        notify((int)$o['buyer_id'], 'Order update', "Your order #$id was moved back to $prev.", $id);
        audit((int)$u['user_id'], "Undid order #$id: $cur back to $prev", 'orders');
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return map_order(load_order($id));
});

route('GET', '/api/shipments/order/(\d+)', function (int $id) {
    $u = current_user();
    assert_order_access(load_order($id), $u);
    return array_map('map_shipment', q('SELECT * FROM shipments WHERE order_id = ?', [$id])->fetchAll());
});