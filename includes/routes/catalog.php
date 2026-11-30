<?php
// Products, reviews, shop profile

const PRODUCT_STATUSES = ['AVAILABLE', 'DRAFT', 'ARCHIVED', 'SOLD'];
const PUBLIC_VISIBLE_SQL = "p.status = 'AVAILABLE' AND u.is_active = 1 AND u.is_shadow_banned = 0";

function product_select(): string
{
    return 'SELECT p.*, u.full_name AS seller_name FROM products p JOIN users u ON u.user_id = p.seller_id';
}

function find_product(int $id): array
{
    $row = q(product_select() . ' WHERE p.product_id = ?', [$id])->fetch();
    if (!$row) {
        fail(404, 'Product not found.');
    }
    return $row;
}

function can_manage_product(array $p, array $u): bool
{
    return $u['role'] === 'admin' || (int)$u['user_id'] === (int)$p['seller_id'];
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
    if ($has('category') || !$partial) {
        $out['category'] = clean_text(str_field($b, 'category', 50)) ?: 'Tops';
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
        $allowed = $isAdmin ? array_merge(PRODUCT_STATUSES, ['REMOVED']) : PRODUCT_STATUSES;
        if (!in_array($st, $allowed, true)) {
            fail(400, 'Invalid product status.');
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
function list_public_products(?string $category, ?string $search, int $limit = 200): array
{
    $sql = product_select() . ' WHERE ' . PUBLIC_VISIBLE_SQL;
    $params = [];
    if ($category !== null && $category !== '') {
        $sql .= ' AND p.category = ?';
        $params[] = $category;
    }
    if ($search !== null && $search !== '') {
        $sql .= ' AND (p.item_name LIKE ? OR p.description LIKE ? OR p.style LIKE ?)';
        $like = '%' . mb_substr($search, 0, 60) . '%';
        array_push($params, $like, $like, $like);
    }
    $sql .= ' ORDER BY p.date_added DESC, p.product_id DESC LIMIT ' . (int)$limit;
    return array_map('map_product', q($sql, $params)->fetchAll());
}

route('GET', '/api/products', fn() => list_public_products($_GET['category'] ?? null, $_GET['q'] ?? ($_GET['search'] ?? null)));

route('GET', '/api/products/recommended', fn() => list_public_products($_GET['category'] ?? null, null, 30));

route('GET', '/api/products/admin', function () {
    require_role('admin');
    return array_map('map_product', q(product_select() . ' ORDER BY p.date_added DESC, p.product_id DESC')->fetchAll());
});

route('GET', '/api/products/seller/(\d+)', function (int $sid) {
    $viewer = current_user(false);
    $own = $viewer && ((int)$viewer['user_id'] === $sid || $viewer['role'] === 'admin');
    $sql = product_select() . ' WHERE p.seller_id = ?';
    if (!$own) {
        $sql .= ' AND ' . PUBLIC_VISIBLE_SQL;
    }
    return array_map('map_product', q($sql . ' ORDER BY p.date_added DESC, p.product_id DESC', [$sid])->fetchAll());
});

route('GET', '/api/products/(\d+)', function (int $id) {
    $p = find_product($id);
    $viewer = current_user(false);
    $manager = $viewer && can_manage_product($p, $viewer);
    if (!$manager) {
        $seller = q('SELECT is_active, is_shadow_banned FROM users WHERE user_id = ?', [$p['seller_id']])->fetch();
        $visible = in_array($p['status'], ['AVAILABLE', 'SOLD'], true) && (int)$seller['is_active'] === 1 && (int)$seller['is_shadow_banned'] === 0;
        if (!$visible) {
            fail(404, 'Product not found.');
        }
    }
    return map_product($p);
});

// ---------- Create / update / delete ----------
route('POST', '/api/products/seller/(\d+)', function (int $sid) {
    $u = require_self($sid);
    if ($u['role'] !== 'seller' || (int)$u['seller_approved'] !== 1) {
        fail(403, 'Only approved sellers can add products.');
    }
    $f = product_fields(body_any('product'), false);
    if (isset($f['status']) && !in_array($f['status'], ['AVAILABLE', 'DRAFT'], true)) {
        fail(400, 'New products must be AVAILABLE or DRAFT.');
    }
    $f['status'] = $f['status'] ?? 'AVAILABLE';
    $f['seller_id'] = $sid;
    $f['image_path'] = product_image_from_upload() ?? '/images/default-product.png';
    $f['date_added'] = date('Y-m-d H:i:s');
    q('INSERT INTO products (' . implode(',', array_keys($f)) . ') VALUES (' . implode(',', array_fill(0, count($f), '?')) . ')',
        array_values($f));
    return map_product(find_product(insert_id()));
});

route('PUT', '/api/products/(\d+)', function (int $id) {
    $u = current_user();
    $p = find_product($id);
    if (!can_manage_product($p, $u)) {
        fail(403, 'You can only edit your own products.');
    }
    $isAdmin = $u['role'] === 'admin';
    if ($p['status'] === 'REMOVED' && !$isAdmin) {
        fail(403, 'This product was removed by a moderator.');
    }
    $f = product_fields(body_json(), true, $isAdmin);
    if (!$f) {
        fail(400, 'Nothing to update.');
    }
    $sets = implode(', ', array_map(fn($c) => "$c = ?", array_keys($f)));
    q("UPDATE products SET $sets WHERE product_id = ?", array_merge(array_values($f), [$id]));
    if ($isAdmin) {
        audit((int)$u['user_id'], "Edited product #$id", 'products');
    }
    return map_product(find_product($id));
});

route('PUT', '/api/products/(\d+)/image', function (int $id) {
    $u = current_user();
    $p = find_product($id);
    if (!can_manage_product($p, $u)) {
        fail(403, 'You can only edit your own products.');
    }
    $path = product_image_from_upload();
    if (!$path) {
        fail(400, 'Image file is required.');
    }
    q('UPDATE products SET image_path = ? WHERE product_id = ?', [$path, $id]);
    return map_product(find_product($id));
});

route('DELETE', '/api/products/(\d+)', function (int $id) {
    $u = current_user();
    $p = find_product($id);
    if (!can_manage_product($p, $u)) {
        fail(403, 'You can only delete your own products.');
    }
    // May order history na? Huwag burahin (para di masira ang orders); i-archive na lang.
    if (q('SELECT 1 FROM order_items WHERE product_id = ?', [$id])->fetch()) {
        q("UPDATE products SET status = 'ARCHIVED' WHERE product_id = ?", [$id]);
        $result = ['deleted' => false, 'archived' => true, 'message' => 'Product has order history, so it was archived instead.'];
    } else {
        q('DELETE FROM products WHERE product_id = ?', [$id]);
        $result = ['deleted' => true];
    }
    if ($u['role'] === 'admin') {
        audit((int)$u['user_id'], "Deleted product #$id", 'products');
    }
    return $result;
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
    return map_review($row);
});

route('GET', '/api/reviews/product/(\d+)', function (int $pid) {
    $rows = q('SELECT r.*, u.full_name FROM reviews r JOIN users u ON u.user_id = r.user_id
               WHERE r.product_id = ? ORDER BY r.review_id DESC', [$pid])->fetchAll();
    return array_map('map_review', $rows);
});

// ---------- Shop profile (stats ng seller) ----------
route('GET', '/api/shops/seller/(\d+)', function (int $sid) {
    $seller = q("SELECT * FROM users WHERE user_id = ? AND role = 'seller' AND is_active = 1", [$sid])->fetch();
    if (!$seller) {
        fail(404, 'Shop not found.');
    }
    $sold = q("SELECT COALESCE(SUM(oi.quantity),0) FROM order_items oi
               JOIN products p ON p.product_id = oi.product_id
               JOIN orders o ON o.order_id = oi.order_id
               WHERE p.seller_id = ? AND o.order_status <> 'CANCELLED'", [$sid])->fetchColumn();
    $rate = q('SELECT COUNT(*) AS n, AVG(r.rating) AS avg FROM reviews r JOIN products p ON p.product_id = r.product_id
               WHERE p.seller_id = ?', [$sid])->fetch();
    return [
        'sellerId'        => $sid,
        'shopName'        => $seller['business_name'],
        'shopDescription' => $seller['business_description'],
        'shopLogoUrl'     => null,
        'totalSales'      => (int)$sold,
        'totalRatings'    => (int)$rate['n'],
        'averageRating'   => $rate['avg'] !== null ? round((float)$rate['avg'], 1) : null,
        'responseRate'    => null,
    ];
});
