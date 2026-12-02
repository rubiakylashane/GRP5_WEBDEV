-- Demo data (walang totoong personal data). Import AFTER schema.sql.
-- Accounts:
--   admin@ukayukay.test  / Admin@12345
--   buyer@ukayukay.test  / Buyer@12345
USE g5_ukyuky;

INSERT INTO users (full_name,email,password_hash,role,contact_no) VALUES ('Admin User','admin@ukayukay.test','$2y$10$qyBs6E3kQvD1Ox4uruQXouou0LBV1MzfqYqANjllXZdOpFa6S6NIG','admin','09170000000');
INSERT INTO users (full_name,email,password_hash,role,contact_no) VALUES ('Demo Buyer','buyer@ukayukay.test','$2y$10$p9AKZT7GBlZqpb.eElSBQeddWuCufPjUSWwXSZVmqJsGSwBgXCy7K','buyer','09170000000');

-- Products: names and descriptions match the photos in public/images.
-- Every category used here exists in the categories table created by schema.sql.
INSERT INTO products
(item_name,category,price,stock_quantity,size,item_condition,description,image_path,status)
VALUES
(
    'Rust Plaid Button-Up Shirt',
    'Shirts',650,1,'M','Good',
    'Rust-colored plaid short-sleeve shirt with a classic button-up design.',
    '/images/item1.jpg','AVAILABLE'
),
(
    'Fitted Plaid Blouse',
    'Tops',250,1,'S','Like New',
    'Fitted short-sleeve plaid blouse with a shaped waist and button-front design.',
    '/images/item2.jpg','AVAILABLE'
),
(
    'Olive Plaid Overshirt',
    'Outerwear',420,1,'L','Good',
    'Olive plaid overshirt suitable for casual layered outfits.',
    '/images/item3.jpg','AVAILABLE'
),
(
    'Beige Mandarin Collar Shirt',
    'Shirts',780,1,'M','Like New',
    'Beige short-sleeve shirt featuring a mandarin collar and decorative front closures.',
    '/images/item4.jpg','AVAILABLE'
),
(
    'Brown Plaid Short-Sleeve Shirt',
    'Shirts',180,1,'XL','Fair',
    'Brown plaid button-up shirt with a relaxed short-sleeve design.',
    '/images/item5.jpg','AVAILABLE'
),
(
    'Black Ruffled Mini Dress',
    'Tops',350,1,'M','Like New',
    'Black mini dress featuring short sleeves, a fitted waist and a ruffled hem.',
    '/images/item6.jpg','AVAILABLE'
),
(
    'Green Striped Rugby Shirt',
    'Shirts',300,1,'S','Good',
    'Green and white striped long-sleeve rugby shirt with a contrasting collar.',
    '/images/item7.jpg','AVAILABLE'
),
(
    'Dark Brown Wide-Leg Trousers',
    'Bottoms',200,1,'M','Good',
    'Dark brown wide-leg trousers suitable for casual and everyday styling.',
    '/images/item8.jpg','AVAILABLE'
);
