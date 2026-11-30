<?php
// Cart, orders, shipments

const PAYMENT_METHODS = ['GCash', 'PayMaya', 'Card', 'Cash on Delivery'];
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
    $rows = q('SELECT c.cart_id, c.user_id, c.quantity, p.*, u.full_name AS seller_name
               FROM cart_items c JOIN products p ON p.product_id = c.product_id JOIN users u ON u.user_id = p.seller_id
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
    $p = q('SELECT p.*, u.is_active, u.is_shadow_banned FROM products p JOIN users u ON u.user_id = p.seller_id WHERE p.product_id = ?', [$pid])->fetch();
    if (!$p || $p['status'] !== 'AVAILABLE' || (int)$p['is_active'] !== 1) {
        fail(404, 'This item is no longer available.');
    }
    if ((int)$p['seller_id'] === $uid) {
        fail(400, 'You cannot buy your own item.');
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

// ---------- Checkout ----------
route('POST', '/api/orders/checkout/(\d+)', function (int $uid) {
    require_self($uid);
    $b = body_json();
    $address = clean_text(str_field($b, 'shippingAddress', 500, true));
    $payment = (string)($b['paymentMethod'] ?? 'Cash on Delivery');
    if (!in_array($payment, PAYMENT_METHODS, true)) {
        fail(400, 'Invalid payment method.');
    }

    $items = q('SELECT c.cart_id, c.quantity, p.product_id, p.seller_id, p.item_name, p.price
                FROM cart_items c JOIN products p ON p.product_id = c.product_id WHERE c.user_id = ?', [$uid])->fetchAll();
    if (!$items) {
        fail(400, 'Your cart is empty.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $total = 0.0;
        foreach ($items as $it) {
            // Atomic na bawas sa stock: mabibigo kung may nakabili na o hindi na available.
            $n = q("UPDATE products SET stock_quantity = stock_quantity - ?
                    WHERE product_id = ? AND status = 'AVAILABLE' AND stock_quantity >= ? AND seller_id <> ?",
                [$it['quantity'], $it['product_id'], $it['quantity'], $uid])->rowCount();
            if (!$n) {
                throw new ApiError('"' . $it['item_name'] . '" is no longer available. Please remove it from your cart.', 409);
            }
            q("UPDATE products SET status = 'SOLD' WHERE product_id = ? AND stock_quantity <= 0", [$it['product_id']]);
            $total += (float)$it['price'] * (int)$it['quantity'];
        }
        q('INSERT INTO orders (buyer_id, order_status, total_amount, shipping_address, payment_method, order_date) VALUES (?,?,?,?,?,?)',
            [$uid, 'PENDING', round($total, 2), $address, $payment, date('Y-m-d H:i:s')]);
        $orderId = insert_id();
        foreach ($items as $it) {
            q('INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?,?,?,?)',
                [$orderId, $it['product_id'], $it['quantity'], $it['price']]);
        }
        q('INSERT INTO shipments (order_id, status, tracking_number, courier_company, estimated_delivery_date) VALUES (?,?,?,?,?)',
            [$orderId, 'PENDING', 'UKY' . date('ymd') . strtoupper(bin2hex(random_bytes(3))), 'Ukay Express', date('Y-m-d', strtotime('+5 days'))]);
        q('DELETE FROM cart_items WHERE user_id = ?', [$uid]);

        notify($uid, 'Order placed', "Your order #$orderId has been placed.", $orderId);
        foreach (array_unique(array_column($items, 'seller_id')) as $sid) {
            notify((int)$sid, 'New order', "You have a new order #$orderId to prepare.", $orderId);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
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

function seller_has_item(int $orderId, int $sellerId): bool
{
    return (bool)q('SELECT 1 FROM order_items oi JOIN products p ON p.product_id = oi.product_id
                    WHERE oi.order_id = ? AND p.seller_id = ?', [$orderId, $sellerId])->fetch();
}

function assert_order_access(array $o, array $u): void
{
    $ok = $u['role'] === 'admin' || (int)$o['buyer_id'] === (int)$u['user_id']
        || ($u['role'] === 'seller' && seller_has_item((int)$o['order_id'], (int)$u['user_id']));
    if (!$ok) {
        fail(403, 'You do not have access to this order.');
    }
}

route('GET', '/api/orders/customer/(\d+)', function (int $uid) {
    require_self($uid, true);
    return array_map('map_order', q('SELECT * FROM orders WHERE buyer_id = ? ORDER BY order_id DESC', [$uid])->fetchAll());
});

route('GET', '/api/orders/seller/(\d+)', function (int $sid) {
    require_self($sid, true);
    $rows = q('SELECT DISTINCT o.* FROM orders o JOIN order_items oi ON oi.order_id = o.order_id
               JOIN products p ON p.product_id = oi.product_id WHERE p.seller_id = ? ORDER BY o.order_id DESC', [$sid])->fetchAll();
    return array_map('map_order', $rows);
});

route('GET', '/api/orders/(\d+)/items', function (int $id) {
    $u = current_user();
    $o = load_order($id);
    assert_order_access($o, $u);
    $rows = q('SELECT oi.quantity, oi.price_at_purchase, p.*, s.full_name AS seller_name
               FROM order_items oi JOIN products p ON p.product_id = oi.product_id JOIN users s ON s.user_id = p.seller_id
               WHERE oi.order_id = ?', [$id])->fetchAll();
    return array_map(fn($r) => [
        'quantity'        => (int)$r['quantity'],
        'priceAtPurchase' => (float)$r['price_at_purchase'],
        'product'         => map_product($r),
    ], $rows);
});

// Buyer cancel (PENDING lang) - ibinabalik ang stock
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
        foreach (q('SELECT product_id, quantity FROM order_items WHERE order_id = ?', [$id])->fetchAll() as $it) {
            q("UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?", [$it['quantity'], $it['product_id']]);
            q("UPDATE products SET status = 'AVAILABLE' WHERE product_id = ? AND status = 'SOLD' AND stock_quantity > 0", [$it['product_id']]);
        }
        q("UPDATE orders SET order_status = 'CANCELLED' WHERE order_id = ?", [$id]);
        q("UPDATE shipments SET status = 'CANCELLED' WHERE order_id = ?", [$id]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return map_order(load_order($id));
});

// Seller (sa sariling items) o admin: PENDING -> PACKED -> SHIPPED -> DELIVERED
route('PUT', '/api/orders/(\d+)/status', function (int $id) {
    $u = require_role('seller', 'admin');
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
    if ($u['role'] === 'admin') {
        audit((int)$u['user_id'], "Set order #$id to $new", 'orders');
    }
    return map_order(load_order($id));
});

route('GET', '/api/shipments/order/(\d+)', function (int $id) {
    $u = current_user();
    assert_order_access(load_order($id), $u);
    return array_map('map_shipment', q('SELECT * FROM shipments WHERE order_id = ?', [$id])->fetchAll());
});
