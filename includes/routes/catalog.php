<?php
// Products (catalog managed by admins), reviews

// AVAILABLE = on sale, DRAFT = hidden from the shop, SOLD = sold out,
// DELETED = in the admin's Deleted list (hidden everywhere, can be restored).
const PRODUCT_STATUSES = ['AVAILABLE', 'DRAFT', 'SOLD', 'DELETED'];
// Statuses an admin can pick by hand. DELETED is only reached through Delete / Restore.
const PRODUCT_EDITABLE_STATUSES = ['AVAILABLE', 'DRAFT', 'SOLD'];
const PUBLIC_VISIBLE_SQL = "p.status = 'AVAILABLE'";
const PRODUCT_MAX_CATEGORIES = 3;   // most categories one product can be in (its main one + extras)

function product_select(): string
{
    return 'SELECT p.* FROM products p';
}

function find_product(int $id): array
{
    $row = q(product_select() . ' WHERE p.product_id = ?', [$id])->fetch();
    if (!$row) {
        fail(404, 'Product not found.');
    }
    return $row;
}

// ---------- Categories (stored in the categories table; products.category holds the category name) ----------
const CATEGORY_MAX_LENGTH = 50;

// Returns the stored spelling of a category name, or null when it does not exist (case-insensitive).
function find_category_name(string $name): ?string
{
    $row = q('SELECT name FROM categories WHERE name = ? LIMIT 1', [$name])->fetch();
    return $row ? $row['name'] : null;
}

// A product must use a category from the Categories page. An empty value falls back to the first category.
function resolve_product_category(?string $given): string
{
    if ($given === null || $given === '') {
        $first = q('SELECT name FROM categories ORDER BY category_id LIMIT 1')->fetch();
        if (!$first) {
            fail(400, 'Please add a category on the Categories page first.');
        }
        return $first['name'];
    }
    $name = find_category_name($given);
    if ($name === null) {
        fail(400, 'Unknown category "' . $given . '". Add it on the Categories page first.');
    }
    return $name;
}

// ---------- More than one category per product ----------
// products.category = the MAIN category (kept so analytics and older pages keep working).
// product_extra_categories = the ADDITIONAL categories. A product shows up in every category it has.
// Being new (date_added in the last 7 days) never depends on categories.
function extra_categories_ready(): bool
{
    static $ready = null;
    if ($ready === null) {
        $ready = (bool)q("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'product_extra_categories'")->fetchColumn();
    }
    return $ready;
}

// SQL condition: product alias $p is in the category given by SQL expression $cat (a ? placeholder or a column).
// Uses 2 placeholders when $cat is '?', so callers pass the value twice (see in_category_params()).
function in_category_sql(string $p, string $cat): string
{
    if (!extra_categories_ready()) {
        return "$p.category = $cat";
    }
    return "($p.category = $cat OR EXISTS (SELECT 1 FROM product_extra_categories pec WHERE pec.product_id = $p.product_id AND pec.category = $cat))";
}

function in_category_params(string $name): array
{
    return extra_categories_ready() ? [$name, $name] : [$name];
}

// The categories sent by the admin form: "categories" (a list) or the old single "category". First one = main category.
function product_category_list(array $b): array
{
    $given = [];
    if (isset($b['categories']) && is_array($b['categories'])) {
        $given = $b['categories'];
    } elseif (isset($b['category'])) {
        $given = [$b['category']];
    }
    $names = [];
    foreach ($given as $g) {
        $g = clean_text(is_string($g) ? mb_substr($g, 0, CATEGORY_MAX_LENGTH) : '');
        if ($g === null || $g === '') {
            continue;
        }
        $name = resolve_product_category($g);
        if (!in_array($name, $names, true)) {
            $names[] = $name;
        }
    }
    if (!$names) {
        $names[] = resolve_product_category(null);
    }
    if (count($names) > PRODUCT_MAX_CATEGORIES) {
        fail(400, 'Please choose at most ' . PRODUCT_MAX_CATEGORIES . ' categories.');
    }
    if (count($names) > 1 && !extra_categories_ready()) {
        fail(500, 'The database needs one update: run database/add_product_categories.sql in phpMyAdmin (see README), then try again.');
    }
    return $names;
}

function save_extra_categories(int $productId, array $names): void
{
    if (!extra_categories_ready()) {
        return;
    }
    q('DELETE FROM product_extra_categories WHERE product_id = ?', [$productId]);
    foreach (array_slice($names, 1) as $n) {
        q('INSERT INTO product_extra_categories (product_id, category) VALUES (?, ?)', [$productId, $n]);
    }
}

// Adds "categories" (main category first, then the others A-Z) to products already run through map_product().
function with_categories(array $products): array
{
    $extra = [];
    if ($products && extra_categories_ready()) {
        $ids = array_map(fn($p) => (int)$p['productId'], $products);
        $rows = q('SELECT product_id, category FROM product_extra_categories WHERE product_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ') ORDER BY category', $ids)->fetchAll();
        foreach ($rows as $r) {
            $extra[(int)$r['product_id']][] = $r['category'];
        }
    }
    return array_map(function ($p) use ($extra) {
        $p['categories'] = array_values(array_unique(array_merge([$p['category']], $extra[$p['productId']] ?? [])));
        return $p;
    }, $products);
}

// ---------- Sold lock ----------
// A SOLD product cannot go back to AVAILABLE or DRAFT while an order that is not cancelled still holds it.
// Cancelling that order puts the item back in stock automatically (see restock_order in shop.php).
// Returns the id of the order that holds the product, or null when nothing holds it.
function sold_lock_order_id(int $productId): ?int
{
    $id = q("SELECT o.order_id FROM order_items oi JOIN orders o ON o.order_id = oi.order_id
             WHERE oi.product_id = ? AND o.order_status <> 'CANCELLED' ORDER BY o.order_id DESC LIMIT 1", [$productId])->fetchColumn();
    return $id === false ? null : (int)$id;
}

// product_id => order_id for every SOLD product that is currently held by a live order (one query for the list page).
function sold_lock_map(): array
{
    $rows = q("SELECT oi.product_id, MAX(o.order_id) AS order_id
               FROM order_items oi
               JOIN orders o   ON o.order_id = oi.order_id
               JOIN products p ON p.product_id = oi.product_id
               WHERE p.status = 'SOLD' AND o.order_status <> 'CANCELLED'
               GROUP BY oi.product_id")->fetchAll();
    $map = [];
    foreach ($rows as $r) {
        $map[(int)$r['product_id']] = (int)$r['order_id'];
    }
    return $map;
}

// Call before changing a product's status by hand. Does nothing unless a locked SOLD product is being put back on sale or hidden.
function assert_sold_change_allowed(array $p, string $newStatus): void
{
    if ($p['status'] !== 'SOLD' || !in_array($newStatus, ['AVAILABLE', 'DRAFT'], true)) {
        return;
    }
    $orderId = sold_lock_order_id((int)$p['product_id']);
    if ($orderId !== null) {
        fail(409, "This item was sold in order #$orderId, so its status is locked. Cancel that order first to make it available again.");
    }
}

function can_manage_product(array $p, array $u): bool
{
    return $u['role'] === 'admin';
}

// Validates fields; $partial = True sa update (mga naka-send lang ang chine-check)
function product_fields(array $b, bool $partial, bool $isAdmin = false): array
{
    $out = [];
    $has = fn($k) => array_key_exists($k, $b);

    if (!$partial || $has('itemName')) {
        $out['item_name'] = clean_text(str_field($b, 'itemName', 150, true));
    }
    if (!$partial || $has('price')) {
        $price = str_replace(',', '', (string)($b['price'] ?? ''));
        if (!is_numeric($price) || (float)$price < 0 || (float)$price > 1000000) {
            fail(400, 'Please enter a valid price (0 to 1,000,000).');
        }
        $out['price'] = round((float)$price, 2);
    }
    if ($has('categories') || $has('category') || !$partial) {
        $names = product_category_list($b);
        $out['category'] = $names[0];     // main category
        $out['_categories'] = $names;     // not a column: split off by the caller
    }
    if ($has('stockQuantity') || !$partial) {
        $s = $b['stockQuantity'] ?? 1;
        if (!is_numeric($s) || (int)$s < 0 || (int)$s > 9999 || (int)$s != $s) {
            fail(400, 'Stock quantity must be a whole number from 0 to 9999.');
        }
        $out['stock_quantity'] = (int)$s;
    }
    foreach (['size' => ['size', 20], 'itemCondition' => ['item_condition', 30], 'color' => ['color', 40],
              'style' => ['style', 100], 'description' => ['description', 5000]] as $key => [$col, $max]) {
        if ($has($key)) {
            $out[$col] = clean_text(str_field($b, $key, $max)) ?: null;
        }
    }
    if ($has('status')) {
        $st = strtoupper((string)$b['status']);
        if (!in_array($st, PRODUCT_EDITABLE_STATUSES, true)) {
            fail(400, 'Status must be AVAILABLE, DRAFT or SOLD. Use Delete to remove a product.');
        }
        $out['status'] = $st;
    }
    return $out;
}

function product_image_from_upload(): ?string
{
    $files = files_for_request();
    if (empty($files['image']) || ($files['image']['error'] ?? 0) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    return save_upload($files['image'], IMAGE_MIMES, 5 * 1048576, 'images/uploaded')['path'];
}

// ---------- Listing ----------
function list_public_products(?string $category, ?string $search, int $limit = 200, bool $onlyNew = false): array
{
    $sql = product_select() . ' WHERE ' . PUBLIC_VISIBLE_SQL;
    $params = [];
    if ($onlyNew) {   // ?filter=new : only new arrivals (same rule as the isNew flag)
        $sql .= ' AND p.date_added >= ?';
        $params[] = new_arrival_cutoff();
    }
    if ($category !== null && $category !== '') {
        $sql .= ' AND ' . in_category_sql('p', '?');   // a product in several categories is listed once in each
        array_push($params, ...in_category_params($category));
    }
    if ($search !== null && $search !== '') {
        $sql .= ' AND (p.item_name LIKE ? OR p.description LIKE ? OR p.style LIKE ?)';
        $like = '%' . mb_substr($search, 0, 60) . '%';
        array_push($params, $like, $like, $like);
    }
    $sql .= ' ORDER BY p.date_added DESC, p.product_id DESC LIMIT ' . (int)$limit;
    return with_categories(array_map('map_product', q($sql, $params)->fetchAll()));
}

route('GET', '/api/products', fn() => list_public_products($_GET['category'] ?? null, $_GET['q'] ?? ($_GET['search'] ?? null), 200, strtolower((string)($_GET['filter'] ?? '')) === 'new'));

route('GET', '/api/products/recommended', fn() => list_public_products($_GET['category'] ?? null, null, 30));

route('GET', '/api/products/admin', function () {
    require_role('admin');
    $locks = sold_lock_map();
    return with_categories(array_map(fn($r) => map_product($r) + ['lockedByOrderId' => $locks[(int)$r['product_id']] ?? null],
        q(product_select() . ' ORDER BY p.date_added DESC, p.product_id DESC')->fetchAll()));
});

route('GET', '/api/products/(\d+)', function (int $id) {
    $p = find_product($id);
    $viewer = current_user(false);
    $manager = $viewer && can_manage_product($p, $viewer);
    if (!$manager) {
        if (!in_array($p['status'], ['AVAILABLE', 'SOLD'], true)) {
            fail(404, 'Product not found.');
        }
    }
    $out = with_categories([map_product($p)])[0];
    if ($manager && $p['status'] === 'SOLD') {
        $out['lockedByOrderId'] = sold_lock_order_id($id);
    }
    return $out;
});

// ---------- Create / update / delete ----------
route('POST', '/api/admin/products', function () {
    $u = require_role('admin');
    $f = product_fields(body_any('product'), false, true);
    if (isset($f['status']) && !in_array($f['status'], ['AVAILABLE', 'DRAFT'], true)) {
        fail(400, 'New products must be AVAILABLE or DRAFT.');
    }
    $f['status'] = $f['status'] ?? 'AVAILABLE';
    $f['image_path'] = product_image_from_upload() ?? '/images/default-product.png';
    $f['date_added'] = date('Y-m-d H:i:s');
    $cats = $f['_categories'];
    unset($f['_categories']);
    q('INSERT INTO products (' . implode(',', array_keys($f)) . ') VALUES (' . implode(',', array_fill(0, count($f), '?')) . ')',
        array_values($f));
    $id = insert_id();
    save_extra_categories($id, $cats);
    audit((int)$u['user_id'], "Added product #$id", 'products');
    return with_categories([map_product(find_product($id))])[0];
});

route('PUT', '/api/products/(\d+)', function (int $id) {
    $u = current_user();
    $p = find_product($id);
    if (!can_manage_product($p, $u)) {
        fail(403, 'Only admins can edit products.');
    }
    $isAdmin = $u['role'] === 'admin';
    if ($p['status'] === 'DELETED') {
        fail(409, 'This product is deleted. Restore it first, then edit it.');
    }
    $f = product_fields(body_json(), true, $isAdmin);
    if (!$f) {
        fail(400, 'Nothing to update.');
    }
    if (isset($f['status']) && $f['status'] !== $p['status']) {
        assert_sold_change_allowed($p, $f['status']);
        if ($p['status'] === 'DRAFT' && $f['status'] === 'AVAILABLE') {
            $f['date_added'] = date('Y-m-d H:i:s');   // published now -> counts as a new arrival from today
        }
    }
    $cats = $f['_categories'] ?? null;
    unset($f['_categories']);
    if ($f) {
        $sets = implode(', ', array_map(fn($c) => "$c = ?", array_keys($f)));
        q("UPDATE products SET $sets WHERE product_id = ?", array_merge(array_values($f), [$id]));
    }
    if ($cats !== null) {
        save_extra_categories($id, $cats);
    }
    if ($isAdmin) {
        audit((int)$u['user_id'], "Edited product #$id", 'products');
    }
    return with_categories([map_product(find_product($id))])[0];
});

route('PUT', '/api/products/(\d+)/image', function (int $id) {
    $u = current_user();
    $p = find_product($id);
    if (!can_manage_product($p, $u)) {
        fail(403, 'Only admins can edit products.');
    }
    if ($p['status'] === 'DELETED') {
        fail(409, 'This product is deleted. Restore it first, then edit it.');
    }
    $path = product_image_from_upload();
    if (!$path) {
        fail(400, 'Image file is required.');
    }
    q('UPDATE products SET image_path = ? WHERE product_id = ?', [$path, $id]);
    return map_product(find_product($id));
});

// Delete = move to the Deleted list (status DELETED). Nothing is lost and it can be restored.
// Add ?permanent=1 on an already-deleted product to erase it for good (blocked if it was ever ordered).
route('DELETE', '/api/products/(\d+)', function (int $id) {
    $u = current_user();
    $p = find_product($id);
    if (!can_manage_product($p, $u)) {
        fail(403, 'Only admins can delete products.');
    }
    $uid = (int)$u['user_id'];

    if (($_GET['permanent'] ?? '') === '1') {
        if ($p['status'] !== 'DELETED') {
            fail(409, 'Delete the product first, then remove it permanently from the Deleted list.');
        }
        if (q('SELECT 1 FROM order_items WHERE product_id = ? LIMIT 1', [$id])->fetch()) {
            fail(409, 'This product is part of past orders, so it cannot be erased. It stays in the Deleted list.');
        }
        q('DELETE FROM products WHERE product_id = ?', [$id]);
        audit($uid, "Permanently deleted product #$id", 'products');
        return ['deleted' => true, 'permanent' => true, 'message' => 'Product permanently deleted.'];
    }

    if ($p['status'] === 'DELETED') {
        fail(409, 'This product is already deleted.');
    }
    q("UPDATE products SET status = 'DELETED' WHERE product_id = ?", [$id]);
    audit($uid, "Deleted product #$id (was {$p['status']})", 'products');
    return ['deleted' => true, 'permanent' => false, 'message' => 'Product moved to Deleted. You can restore it anytime.'];
});

// ---------- Reviews ----------
function map_review(array $r): array
{
    return [
        'reviewId'  => (int)$r['review_id'],
        'productId' => (int)$r['product_id'],
        'userId'    => (int)$r['user_id'],
        'reviewer'  => $r['full_name'] ?? null,
        'rating'    => (int)$r['rating'],
        'comment'   => $r['comment'],
        'createdAt' => iso($r['created_at']),
    ];
}

route('POST', '/api/reviews', function () {
    $u = current_user();
    $b = body_json();
    $pid = (int)($b['productId'] ?? 0);
    $uid = (int)($b['userId'] ?? ($b['buyerId'] ?? $u['user_id']));
    if ($uid !== (int)$u['user_id']) {
        fail(403, 'You can only review as yourself.');
    }
    $rating = $b['rating'] ?? null;
    if (!is_numeric($rating) || (int)$rating < 1 || (int)$rating > 5) {
        fail(400, 'Rating must be from 1 to 5.');
    }
    $comment = clean_text(str_field($b, 'comment', 1000));
    find_product($pid);
    $bought = q("SELECT o.order_id FROM orders o JOIN order_items oi ON oi.order_id = o.order_id
                 WHERE o.buyer_id = ? AND oi.product_id = ? AND o.order_status <> 'CANCELLED' LIMIT 1", [$uid, $pid])->fetch();
    if (!$bought) {
        fail(403, 'You can only review products you have purchased.');
    }
    if (q('SELECT 1 FROM reviews WHERE user_id = ? AND product_id = ?', [$uid, $pid])->fetch()) {
        fail(409, 'You already reviewed this product.');
    }
    q('INSERT INTO reviews (product_id, user_id, order_id, rating, comment, created_at) VALUES (?,?,?,?,?,?)',
        [$pid, $uid, (int)$bought['order_id'], (int)$rating, $comment ?: null, date('Y-m-d H:i:s')]);
    $row = q('SELECT r.*, u.full_name FROM reviews r JOIN users u ON u.user_id = r.user_id WHERE r.review_id = ?', [insert_id()])->fetch();
    audit_user($uid, "Reviewed product #$pid", 'reviews');
    return map_review($row);
});

route('GET', '/api/reviews/product/(\d+)', function (int $pid) {
    $rows = q('SELECT r.*, u.full_name FROM reviews r JOIN users u ON u.user_id = r.user_id
               WHERE r.product_id = ? ORDER BY r.review_id DESC', [$pid])->fetchAll();
    return array_map('map_review', $rows);
});