<?php
// Admin panel API (lahat ay admin-only, server-side check)

function admin_id(): int
{
    return (int)require_role('admin')['user_id'];
}

// ---------- Dashboard ----------
route('GET', '/api/admin/stats', function () {
    admin_id();
    $one = fn(string $sql) => (int)q($sql)->fetchColumn();
    // Don't break the dashboard if the contact_messages table hasn't been imported yet.
    try {
        $newMessages = $one("SELECT COUNT(*) FROM contact_messages WHERE status = 'NEW'");
    } catch (Throwable $e) {
        $newMessages = 0;
    }
    // Reviews waiting for an admin: held by the automatic check, or reported by customers.
    try {
        $pendingReviews = $one("SELECT COUNT(*) FROM reviews r WHERE r.status = 'PENDING'
                               OR (r.status = 'PUBLISHED' AND EXISTS (SELECT 1 FROM review_reports x WHERE x.review_id = r.review_id AND x.resolved = 0))");
    } catch (Throwable $e) {
        $pendingReviews = 0;
    }
    return [
        'customers'      => $one("SELECT COUNT(*) FROM users WHERE role = 'buyer'"),
        'deactivated'    => $one("SELECT COUNT(*) FROM users WHERE role = 'buyer' AND is_active = 0"),
        'products'       => $one("SELECT COUNT(*) FROM products WHERE status <> 'DELETED'"),
        'orders'         => $one('SELECT COUNT(*) FROM orders'),
        'newMessages'    => $newMessages,
        'pendingReviews' => $pendingReviews,
        'pendingOrders'  => $one("SELECT COUNT(*) FROM orders WHERE order_status = 'PENDING'"),
        // Revenue = money actually earned: delivered orders only (pending, packed, shipped and cancelled orders are left out).
        'revenue'        => (float)q("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE order_status = 'DELIVERED'")->fetchColumn(),
    ];
});

// ---------- Users ----------
route('GET', '/api/admin/users', function () {
    admin_id();
    $role = strtolower((string)($_GET['role'] ?? ''));
    if ($role !== '' && !in_array($role, ['buyer', 'admin'], true)) {
        fail(400, 'Invalid role filter.');
    }
    $rows = $role !== ''
        ? q('SELECT * FROM users WHERE role = ? ORDER BY user_id DESC', [$role])->fetchAll()
        : q('SELECT * FROM users ORDER BY user_id DESC')->fetchAll();
    return array_map('map_user', $rows);
});

function target_user(int $id, int $adminId): array
{
    $u = q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch();
    if (!$u) {
        fail(404, 'User not found.');
    }
    if ($id === $adminId) {
        fail(400, 'You cannot change your own account here.');
    }
    if ($u['role'] === 'admin') {
        fail(403, 'Admin accounts cannot be modified here.');
    }
    return $u;
}

route('PUT', '/api/admin/users/(\d+)/status', function (int $id) {
    $aid = admin_id();
    $active = qs_bool('isActive');
    target_user($id, $aid);
    q('UPDATE users SET is_active = ? WHERE user_id = ?', [$active ? 1 : 0, $id]);
    audit($aid, ($active ? 'Reactivated' : 'Deactivated') . " user #$id", 'users');
    return map_user(q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch());
});

// User records: Create + Update (Read is GET /api/admin/users, "Delete" = deactivate via /status below).
// Users are never removed from the database - their orders, reviews and logs depend on them.
// Only a logged-in admin can reach this route, so this is the only place a new admin can be created.
route('POST', '/api/admin/users', function () {
    $aid = admin_id();
    $b = body_json();
    $newRole = strtolower(trim((string)($b['role'] ?? 'buyer')));
    if (!in_array($newRole, ['buyer', 'admin'], true)) {
        fail(400, 'Invalid role.');
    }
    $fullName = clean_text(str_field($b, 'fullName', 150, true));
    if (!$fullName) {
        fail(400, 'Full name is required.');
    }
    $email = strtolower((string)str_field($b, 'email', 150, true));
    if (!valid_email($email)) {
        fail(400, 'Please enter a valid email address.');
    }
    $username = normalize_username((string)str_field($b, 'username', 30, true));
    check_username($username, true);   // admins may hand out names that are reserved for customers
    check_password((string)($b['password'] ?? ''));
    $contact = clean_text(str_field($b, 'contactNo', 30));
    if ($contact && !preg_match('/^[0-9+\-\s()]{7,20}$/', $contact)) {
        fail(400, 'Please enter a valid contact number.');
    }
    $address = clean_text(str_field($b, 'address', 255));
    if (q('SELECT 1 FROM users WHERE email = ?', [$email])->fetch()) {
        fail(409, 'Email is already registered.');
    }
    if (username_taken($username)) {
        fail(409, 'Username is already taken.');
    }
    try {
        q('INSERT INTO users (full_name, username, email, password_hash, contact_no, address, role, created_at)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$fullName, $username, $email, password_hash((string)$b['password'], PASSWORD_DEFAULT), $contact ?: null, $address ?: null, $newRole, date('Y-m-d H:i:s')]);
    } catch (PDOException $e) {
        rethrow_duplicate($e);
    }
    $newId = insert_id();
    sync_default_address($newId, $fullName, $contact ?: null, $address ?: null);
    audit($aid, 'Created ' . ($newRole === 'admin' ? 'admin' : 'customer') . " account #$newId", 'users');
    return map_user(q('SELECT * FROM users WHERE user_id = ?', [$newId])->fetch());
});

route('PUT', '/api/admin/users/(\d+)', function (int $id) {
    $aid = admin_id();
    target_user($id, $aid);
    $b = body_json();
    $fullName = clean_text(str_field($b, 'fullName', 150, true));
    if (!$fullName) {
        fail(400, 'Full name is required.');
    }
    $email = strtolower((string)str_field($b, 'email', 150, true));
    if (!valid_email($email)) {
        fail(400, 'Please enter a valid email address.');
    }
    if (q('SELECT 1 FROM users WHERE email = ? AND user_id <> ?', [$email, $id])->fetch()) {
        fail(409, 'Email is already registered.');
    }
    $username = normalize_username((string)str_field($b, 'username', 30, true));
    if ($username !== q('SELECT username FROM users WHERE user_id = ?', [$id])->fetchColumn()) {
        check_username($username, true);
        if (username_taken($username, $id)) {
            fail(409, 'Username is already taken.');
        }
    }
    $contact = clean_text(str_field($b, 'contactNo', 30));
    if ($contact && !preg_match('/^[0-9+\-\s()]{7,20}$/', $contact)) {
        fail(400, 'Please enter a valid contact number.');
    }
    $address = clean_text(str_field($b, 'address', 255));
    try {
        q('UPDATE users SET full_name = ?, username = ?, email = ?, contact_no = ?, address = ? WHERE user_id = ?',
            [$fullName, $username, $email, $contact ?: null, $address ?: null, $id]);
    } catch (PDOException $e) {
        rethrow_duplicate($e);
    }
    if ($address) {
        sync_default_address($id, $fullName, $contact ?: null, $address);
    } else {
        // Address cleared: remove the saved default checkout address too, so the old one is not offered again.
        // Past orders keep their own copy of the shipping address, so nothing else is affected.
        q('DELETE FROM addresses WHERE user_id = ? AND is_default = 1', [$id]);
    }
    audit($aid, "Updated user account #$id", 'users');
    return map_user(q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch());
});

// ---------- Products (hide / restore; add & edit live in catalog.php) ----------
route('PUT', '/api/admin/products/(\d+)/moderate', function (int $id) {
    $aid = admin_id();
    $status = strtoupper((string)($_GET['status'] ?? ''));
    if (!in_array($status, ['AVAILABLE', 'DRAFT'], true)) {
        fail(400, 'status must be AVAILABLE or DRAFT.');
    }
    $p = q('SELECT * FROM products WHERE product_id = ?', [$id])->fetch();
    if (!$p) {
        fail(404, 'Product not found.');
    }
    if ($p['status'] === 'DELETED') {
        fail(409, 'This product is deleted. Restore it first.');
    }
    if ($p['status'] !== $status) {
        assert_sold_change_allowed($p, $status);
    }
    q('UPDATE products SET status = ? WHERE product_id = ?', [$status, $id]);
    audit($aid, "Product #$id set to $status", 'products');
    return map_product(find_product($id));
});

// Bring a deleted product back. It returns to AVAILABLE, or SOLD when it has no stock left.
route('PUT', '/api/admin/products/(\d+)/restore', function (int $id) {
    $aid = admin_id();
    $p = find_product($id);
    if ($p['status'] !== 'DELETED') {
        fail(409, 'This product is not deleted.');
    }
    $status = (int)$p['stock_quantity'] > 0 ? 'AVAILABLE' : 'SOLD';
    // If its category was removed from the Categories page while it sat in Deleted, bring the category back.
    if ($p['category'] !== null && $p['category'] !== '' && find_category_name($p['category']) === null) {
        q('INSERT INTO categories (name, created_at) VALUES (?, ?)', [$p['category'], date('Y-m-d H:i:s')]);
    }
    q('UPDATE products SET status = ? WHERE product_id = ?', [$status, $id]);
    audit($aid, "Restored product #$id as $status", 'products');
    return map_product(find_product($id));
});

// ---------- Categories (Categories page + the category pickers on Add/Edit Product) ----------
// Deleted products are not counted. "hidden" = drafts (not on sale and not sold),
// so available + sold + hidden always adds up to total.
function category_rows(?int $id = null): array
{
    $sql = "SELECT c.category_id, c.name,
                   COUNT(p.product_id) AS total,
                   COALESCE(SUM(CASE WHEN p.status = 'AVAILABLE' THEN 1 ELSE 0 END), 0) AS available,
                   COALESCE(SUM(CASE WHEN p.status = 'SOLD' THEN 1 ELSE 0 END), 0) AS sold
            FROM categories c LEFT JOIN products p ON p.status <> 'DELETED' AND " . in_category_sql('p', 'c.name')
        . ($id !== null ? ' WHERE c.category_id = ?' : '')
        . ' GROUP BY c.category_id, c.name ORDER BY c.category_id';
    return array_map(function ($r) {
        $total = (int)$r['total'];
        $available = (int)$r['available'];
        $sold = (int)$r['sold'];
        return [
            'categoryId' => (int)$r['category_id'],
            'name'       => $r['name'],
            'total'      => $total,
            'available'  => $available,
            'sold'       => $sold,
            'hidden'     => max(0, $total - $available - $sold),
        ];
    }, q($sql, $id !== null ? [$id] : [])->fetchAll());
}

function find_category(int $id): array
{
    $row = q('SELECT * FROM categories WHERE category_id = ?', [$id])->fetch();
    if (!$row) {
        fail(404, 'Category not found.');
    }
    return $row;
}

function category_name_from_body(): string
{
    $name = clean_text(str_field(body_json(), 'name', CATEGORY_MAX_LENGTH, true));
    if ($name === null || $name === '') {
        fail(400, 'Category name is required.');
    }
    return $name;
}

route('GET', '/api/admin/categories', function () {
    admin_id();
    return category_rows();
});

// Totals for the cards on the Categories page. Each product is counted ONCE, even when it is in several
// categories (adding up the category rows would count it in every category it belongs to).
route('GET', '/api/admin/categories/summary', function () {
    admin_id();
    $r = q("SELECT COUNT(*) AS total,
                   COALESCE(SUM(CASE WHEN status = 'AVAILABLE' THEN 1 ELSE 0 END), 0) AS available,
                   COALESCE(SUM(CASE WHEN status = 'SOLD' THEN 1 ELSE 0 END), 0) AS sold
            FROM products WHERE status <> 'DELETED'")->fetch();
    $total = (int)$r['total'];
    $available = (int)$r['available'];
    $sold = (int)$r['sold'];
    return ['total' => $total, 'available' => $available, 'sold' => $sold, 'hidden' => max(0, $total - $available - $sold)];
});

route('POST', '/api/admin/categories', function () {
    $aid = admin_id();
    $name = category_name_from_body();
    if (find_category_name($name) !== null) {
        fail(409, 'A category named "' . $name . '" already exists.');
    }
    q('INSERT INTO categories (name, created_at) VALUES (?, ?)', [$name, date('Y-m-d H:i:s')]);
    $id = insert_id();
    audit($aid, "Added category #$id ($name)", 'categories');
    return category_rows($id)[0];
});

route('PUT', '/api/admin/categories/(\d+)', function (int $id) {
    $aid = admin_id();
    $old = find_category($id);
    $name = category_name_from_body();
    $clash = q('SELECT 1 FROM categories WHERE name = ? AND category_id <> ?', [$name, $id])->fetch();
    if ($clash) {
        fail(409, 'A category named "' . $name . '" already exists.');
    }
    // Rename the category and the products that use it together, so no product is left behind.
    $pdo = db();
    $pdo->beginTransaction();
    try {
        q('UPDATE categories SET name = ? WHERE category_id = ?', [$name, $id]);
        q('UPDATE products SET category = ? WHERE category = ?', [$name, $old['name']]);
        if (extra_categories_ready()) {
            q('UPDATE product_extra_categories SET category = ? WHERE category = ?', [$name, $old['name']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    audit($aid, "Renamed category #$id to $name", 'categories');
    return category_rows($id)[0];
});

route('DELETE', '/api/admin/categories/(\d+)', function (int $id) {
    $aid = admin_id();
    $cat = find_category($id);
    $used = (int)q("SELECT COUNT(*) FROM products p WHERE p.status <> 'DELETED' AND " . in_category_sql('p', '?'), in_category_params($cat['name']))->fetchColumn();
    if ($used > 0) {
        fail(409, '"' . $cat['name'] . '" still has ' . $used . ($used === 1 ? ' item' : ' items')
            . '. Move them to another category (or delete them) first.');
    }
    if (extra_categories_ready()) {
        q('DELETE FROM product_extra_categories WHERE category = ?', [$cat['name']]);   // only products in the Deleted list can still have it
    }
    q('DELETE FROM categories WHERE category_id = ?', [$id]);
    audit($aid, "Deleted category #$id ({$cat['name']})", 'categories');
    return ['deleted' => true];
});

// ---------- Orders ----------
route('GET', '/api/admin/orders', function () {
    admin_id();
    [$limit, $offset] = page_window(500, 1000);
    $rows = q("SELECT o.*, u.full_name AS buyer_name, u.email AS buyer_email FROM orders o
               JOIN users u ON u.user_id = o.buyer_id ORDER BY o.order_id DESC LIMIT $limit OFFSET $offset")->fetchAll();
    return array_map(fn($r) => map_order($r, false) + ['buyerName' => $r['buyer_name'], 'buyerEmail' => $r['buyer_email']], $rows);
});

// Sold line items (one row per item bought, delivered orders only) - used by Analytics
// to work out revenue per category for any month / year the admin picks.
route('GET', '/api/admin/sales-items', function () {
    admin_id();
    [$limit, $offset] = page_window(20000, 5000);
    $rows = q("SELECT o.order_id, o.order_date, oi.quantity, oi.price_at_purchase, p.category, p.product_id, p.item_name
               FROM order_items oi
               JOIN orders o   ON o.order_id   = oi.order_id
               JOIN products p ON p.product_id = oi.product_id
               WHERE o.order_status = 'DELIVERED'
               ORDER BY o.order_date DESC, oi.order_item_id DESC LIMIT $limit OFFSET $offset")->fetchAll();
    return array_map(fn($r) => [
        'orderId'         => (int)$r['order_id'],
        'orderDate'       => iso($r['order_date']),
        'category'        => $r['category'],
        'productId'       => (int)$r['product_id'],
        'productName'     => $r['item_name'],
        'quantity'        => (int)$r['quantity'],
        'priceAtPurchase' => (float)$r['price_at_purchase'],
    ], $rows);
});

// ---------- Audit logs ----------
route('GET', '/api/admin/audit-logs', function () {
    admin_id();
    [$limit, $offset] = page_window(1000, 1000);
    $rows = q("SELECT a.*, u.full_name, u.role FROM audit_logs a
               LEFT JOIN users u ON u.user_id = a.user_id ORDER BY a.log_id DESC LIMIT $limit OFFSET $offset")->fetchAll();
    return array_map(fn($r) => [
        'logId'         => (int)$r['log_id'],
        'adminId'       => (int)$r['user_id'],   // kept so older pages still work
        'userId'        => (int)$r['user_id'],
        'userName'      => $r['full_name'] ?? 'Unknown user',
        'role'          => ($r['role'] ?? 'buyer') === 'admin' ? 'admin' : 'customer',
        'action'        => $r['action'],
        'tableAffected' => $r['table_affected'],
        'timestamp'     => iso($r['created_at']),
    ], $rows);
});

// ---------- Review moderation ----------
// Hide = soft remove (kept in the database, the author is told why). Approve = publish / restore. Keep = dismiss the reports.
// Delete forever is only allowed for a hidden review.
function admin_review_item(array $r, array $reports): array
{
    return [
        'reviewId'         => (int)$r['review_id'],
        'productId'        => (int)$r['product_id'],
        'productName'      => $r['item_name'],
        'productImage'     => $r['image_path'],
        'userId'           => (int)$r['user_id'],
        'reviewer'         => $r['full_name'],
        'username'         => $r['username'] ?? null,
        'showUsername'     => !empty($r['show_username']),
        'publicName'       => review_public_name($r['username'] ?? null, !empty($r['show_username'])),
        'email'            => $r['email'],
        'rating'           => (int)$r['rating'],
        'comment'          => $r['comment'],
        'status'           => $r['status'],
        'moderationReason' => $r['moderation_reason'],
        'moderatedBy'      => $r['moderator'] ?? null,
        'moderatedAt'      => iso($r['moderated_at']),
        'createdAt'        => iso($r['created_at']),
        'editedAt'         => iso($r['edited_at']),
        'openReports'      => count($reports),
        'reports'          => $reports,
    ];
}

function admin_review_select(): string
{
    return 'SELECT r.*, u.full_name, u.username, u.email, p.item_name, p.image_path, m.full_name AS moderator
            FROM reviews r
            JOIN users u ON u.user_id = r.user_id
            JOIN products p ON p.product_id = r.product_id
            LEFT JOIN users m ON m.user_id = r.moderated_by';
}

function admin_open_reports(array $reviewIds): array
{
    if (!$reviewIds) {
        return [];
    }
    $in = implode(',', array_fill(0, count($reviewIds), '?'));
    $out = [];
    foreach (q("SELECT x.*, u.full_name FROM review_reports x JOIN users u ON u.user_id = x.user_id
                WHERE x.resolved = 0 AND x.review_id IN ($in) ORDER BY x.report_id", $reviewIds)->fetchAll() as $x) {
        $out[(int)$x['review_id']][] = [
            'reason'   => $x['reason'],
            'label'    => REVIEW_REPORT_REASONS[$x['reason']] ?? $x['reason'],
            'details'  => $x['details'],
            'reporter' => $x['full_name'],
            'at'       => iso($x['created_at']),
        ];
    }
    return $out;
}

route('GET', '/api/admin/reviews', function () {
    admin_id();
    [$limit, $offset] = page_window(2000, 1000);
    $rows = q(admin_review_select() . " ORDER BY r.review_id DESC LIMIT $limit OFFSET $offset")->fetchAll();
    $reports = admin_open_reports(array_map(fn($r) => (int)$r['review_id'], $rows));
    return array_map(fn($r) => admin_review_item($r, $reports[(int)$r['review_id']] ?? []), $rows);
});

function admin_review_one(int $id): array
{
    $r = q(admin_review_select() . ' WHERE r.review_id = ?', [$id])->fetch();
    if (!$r) {
        fail(404, 'Review not found.');
    }
    return $r;
}

route('PUT', '/api/admin/reviews/(\d+)/moderate', function (int $id) {
    $aid = admin_id();
    $b = body_json();
    $action = strtolower((string)($b['action'] ?? ''));
    $r = admin_review_one($id);
    $now = date('Y-m-d H:i:s');
    $title = '"' . mb_substr($r['item_name'], 0, 60) . '"';

    if ($action === 'hide') {
        $reason = clean_text(str_field($b, 'reason', 255, true));
        if (!$reason) {
            fail(400, 'Please give a reason. The customer will see it.');
        }
        if ($r['status'] === 'HIDDEN') {
            fail(409, 'This review is already hidden.');
        }
        q("UPDATE reviews SET status = 'HIDDEN', moderation_reason = ?, moderated_by = ?, moderated_at = ? WHERE review_id = ?", [$reason, $aid, $now, $id]);
        q('UPDATE review_reports SET resolved = 1 WHERE review_id = ?', [$id]);
        audit($aid, "Hid review #$id", 'reviews');
        notify((int)$r['user_id'], 'Your review was hidden', mb_substr("Your review of $title was hidden by our team. Reason: $reason", 0, 500));
    } elseif ($action === 'approve') {
        if ($r['status'] === 'PUBLISHED') {
            fail(409, 'This review is already published.');
        }
        q("UPDATE reviews SET status = 'PUBLISHED', moderation_reason = NULL, moderated_by = ?, moderated_at = ? WHERE review_id = ?", [$aid, $now, $id]);
        q('UPDATE review_reports SET resolved = 1 WHERE review_id = ?', [$id]);
        audit($aid, ($r['status'] === 'HIDDEN' ? 'Restored' : 'Approved') . " review #$id", 'reviews');
        notify((int)$r['user_id'], $r['status'] === 'HIDDEN' ? 'Your review is visible again' : 'Your review was approved',
            mb_substr("Your review of $title is now visible to everyone.", 0, 500));
    } elseif ($action === 'dismiss') {
        $open = (int)q('SELECT COUNT(*) FROM review_reports WHERE review_id = ? AND resolved = 0', [$id])->fetchColumn();
        if ($open === 0) {
            fail(409, 'This review has no open reports.');
        }
        q('UPDATE review_reports SET resolved = 1 WHERE review_id = ?', [$id]);
        audit($aid, "Kept review #$id (reports dismissed)", 'reviews');
    } else {
        fail(400, 'action must be hide, approve or dismiss.');
    }
    return admin_review_item(admin_review_one($id), admin_open_reports([$id])[$id] ?? []);
});

route('DELETE', '/api/admin/reviews/(\d+)', function (int $id) {
    $aid = admin_id();
    $r = admin_review_one($id);
    if ($r['status'] !== 'HIDDEN') {
        fail(409, 'Hide the review first. Only hidden reviews can be deleted permanently.');
    }
    q('DELETE FROM reviews WHERE review_id = ?', [$id]);
    audit($aid, "Deleted review #$id permanently", 'reviews');
    notify((int)$r['user_id'], 'Your review was removed',
        mb_substr('Your review of "' . mb_substr($r['item_name'], 0, 60) . '" was permanently removed. ' . ($r['moderation_reason'] ? 'Reason: ' . $r['moderation_reason'] : ''), 0, 500));
    return ['deleted' => true];
});