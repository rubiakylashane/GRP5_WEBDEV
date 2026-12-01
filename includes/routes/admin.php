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
    return [
        'customers'      => $one("SELECT COUNT(*) FROM users WHERE role = 'buyer'"),
        'suspended'      => $one('SELECT COUNT(*) FROM users WHERE is_active = 0'),
        'products'       => $one('SELECT COUNT(*) FROM products'),
        'orders'         => $one('SELECT COUNT(*) FROM orders'),
        'newMessages'    => $newMessages,
        'pendingOrders'  => $one("SELECT COUNT(*) FROM orders WHERE order_status = 'PENDING'"),
        'revenue'        => (float)q("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE order_status <> 'CANCELLED'")->fetchColumn(),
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
    audit($aid, ($active ? 'Reactivated' : 'Suspended') . " user #$id", 'users');
    return map_user(q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch());
});

route('PUT', '/api/admin/users/(\d+)/discount-status', function (int $id) {
    $aid = admin_id();
    $status = strtoupper((string)($_GET['status'] ?? ''));
    if (!in_array($status, ['APPROVED', 'REJECTED'], true)) {
        fail(400, 'status must be APPROVED or REJECTED.');
    }
    $u = target_user($id, $aid);
    if (!$u['discount_id_image_url']) {
        fail(409, 'This user has not submitted a discount ID.');
    }
    q('UPDATE users SET discount_status = ? WHERE user_id = ?', [$status, $id]);
    audit($aid, "Discount ID of user #$id set to $status", 'users');
    notify($id, 'Discount ID ' . strtolower($status), "Your PWD/Senior discount ID was $status.");
    return map_user(q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch());
});

// ---------- Products (hide / restore; add & edit live in catalog.php) ----------
route('PUT', '/api/admin/products/(\d+)/moderate', function (int $id) {
    $aid = admin_id();
    $status = strtoupper((string)($_GET['status'] ?? ''));
    if (!in_array($status, ['AVAILABLE', 'ARCHIVED', 'REMOVED'], true)) {
        fail(400, 'status must be AVAILABLE, ARCHIVED or REMOVED.');
    }
    $p = q('SELECT * FROM products WHERE product_id = ?', [$id])->fetch();
    if (!$p) {
        fail(404, 'Product not found.');
    }
    q('UPDATE products SET status = ? WHERE product_id = ?', [$status, $id]);
    audit($aid, "Product #$id set to $status", 'products');
    return map_product(find_product($id));
});

// ---------- Orders ----------
route('GET', '/api/admin/orders', function () {
    admin_id();
    $rows = q('SELECT o.*, u.full_name AS buyer_name, u.email AS buyer_email FROM orders o
               JOIN users u ON u.user_id = o.buyer_id ORDER BY o.order_id DESC LIMIT 500')->fetchAll();
    return array_map(fn($r) => map_order($r) + ['buyerName' => $r['buyer_name'], 'buyerEmail' => $r['buyer_email']], $rows);
});

// ---------- Audit logs ----------
route('GET', '/api/admin/audit-logs', function () {
    admin_id();
    $rows = q('SELECT * FROM audit_logs ORDER BY log_id DESC LIMIT 500')->fetchAll();
    return array_map(fn($r) => [
        'logId'         => (int)$r['log_id'],
        'adminId'       => (int)$r['admin_id'],
        'action'        => $r['action'],
        'tableAffected' => $r['table_affected'],
        'timestamp'     => iso($r['created_at']),
    ], $rows);
});
