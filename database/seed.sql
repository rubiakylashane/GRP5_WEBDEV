-- =====================================================================
-- Ukay Ukay - demo data (no real personal data). Import AFTER schema.sql.
-- =====================================================================
-- Accounts (log in with the email OR the username):
--   admin   / admin@ukayukay.test  / Admin@12345
--   buyer   / buyer@ukayukay.test  / Buyer@12345   (username: demobuyer)
-- =====================================================================

USE g5_ukyuky;

-- ---------------------------------------------------------------------
-- Accounts
-- ---------------------------------------------------------------------
INSERT INTO users (full_name, username, email, password_hash, role, contact_no) VALUES
('Admin User', 'admin',     'admin@ukayukay.test', '$2y$10$qyBs6E3kQvD1Ox4uruQXouou0LBV1MzfqYqANjllXZdOpFa6S6NIG', 'admin', '09170000000'),
('Demo Buyer', 'demobuyer', 'buyer@ukayukay.test', '$2y$10$p9AKZT7GBlZqpb.eElSBQeddWuCufPjUSWwXSZVmqJsGSwBgXCy7K', 'buyer', '09170000000');

-- ---------------------------------------------------------------------
-- Products (names and descriptions match the photos in public/images;
-- every category used here is created by schema.sql)
--
-- New arrivals = products added in the last 7 days (date_added).
--   * The first 8 are dated NOW(), so they show as new arrivals.
--   * Bags, Accessories and Bottoms samples use the "Shop by category" photos
--     and are dated 30 days back, so they do NOT show as new arrivals.
-- A product can be in more than one category: products.category is the main one,
-- extra ones go in product_extra_categories (set them on Edit Product).
-- ---------------------------------------------------------------------
INSERT INTO products
(item_name, category, price, stock_quantity, size, item_condition, description, image_path, status, date_added)
VALUES
(
    'Rust Plaid Button-Up Shirt',
    'Shirts', 650, 1, 'M', 'Good',
    'Rust-colored plaid short-sleeve shirt with a classic button-up design.',
    '/images/item1.jpg', 'AVAILABLE', NOW()
),
(
    'Fitted Plaid Blouse',
    'Tops', 250, 1, 'S', 'Like New',
    'Fitted short-sleeve plaid blouse with a shaped waist and button-front design.',
    '/images/item2.jpg', 'AVAILABLE', NOW()
),
(
    'Olive Plaid Overshirt',
    'Outerwear', 420, 1, 'L', 'Good',
    'Olive plaid overshirt suitable for casual layered outfits.',
    '/images/item3.jpg', 'AVAILABLE', NOW()
),
(
    'Beige Mandarin Collar Shirt',
    'Shirts', 780, 1, 'M', 'Like New',
    'Beige short-sleeve shirt featuring a mandarin collar and decorative front closures.',
    '/images/item4.jpg', 'AVAILABLE', NOW()
),
(
    'Brown Plaid Short-Sleeve Shirt',
    'Shirts', 180, 1, 'XL', 'Fair',
    'Brown plaid button-up shirt with a relaxed short-sleeve design.',
    '/images/item5.jpg', 'AVAILABLE', NOW()
),
(
    'Black Ruffled Mini Dress',
    'Tops', 350, 1, 'M', 'Like New',
    'Black mini dress featuring short sleeves, a fitted waist and a ruffled hem.',
    '/images/item6.jpg', 'AVAILABLE', NOW()
),
(
    'Green Striped Rugby Shirt',
    'Shirts', 300, 1, 'S', 'Good',
    'Green and white striped long-sleeve rugby shirt with a contrasting collar.',
    '/images/item7.jpg', 'AVAILABLE', NOW()
),
(
    'Dark Brown Wide-Leg Trousers',
    'Bottoms', 200, 1, 'M', 'Good',
    'Dark brown wide-leg trousers suitable for casual and everyday styling.',
    '/images/item8.jpg', 'AVAILABLE', NOW()
),
(
    'Brown Charm Shoulder Bag',
    'Bags', 450, 1, 'One Size', 'Good',
    'Brown shoulder bag with multiple front pockets, a ribbon and playful charms.',
    '/images/bags.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Black Wrap Sunglasses',
    'Accessories', 150, 1, 'One Size', 'Like New',
    'Black wrap-around sunglasses with a sleek, sporty frame.',
    '/images/accessories.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Gray Star Denim Shorts',
    'Bottoms', 280, 1, 'M', 'Good',
    'Washed gray denim shorts with a star patch and a zip cargo pocket.',
    '/images/bottoms.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
);