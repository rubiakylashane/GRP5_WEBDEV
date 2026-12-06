-- Demo products only. Import this into if0_43629156_ukyuky ONCE (products table must be empty).

INSERT INTO products
(item_name, category, price, stock_quantity, size, item_condition, description, image_path, status, date_added)
VALUES
(
    'Rust Plaid Button-Up Shirt',
    'Shirts', 120, 1, 'M', 'Good',
    'Rust-colored plaid short-sleeve shirt with a classic button-up design.',
    '/images/item1.jpg', 'AVAILABLE', NOW()
),
(
    'Fitted Plaid Blouse',
    'Tops', 80, 1, 'S', 'Like New',
    'Fitted short-sleeve plaid blouse with a shaped waist and button-front design.',
    '/images/item2.jpg', 'AVAILABLE', NOW()
),
(
    'Olive Plaid Overshirt',
    'Outerwear', 150, 1, 'L', 'Good',
    'Olive plaid overshirt suitable for casual layered outfits.',
    '/images/item3.jpg', 'AVAILABLE', NOW()
),
(
    'Beige Mandarin Collar Shirt',
    'Shirts', 180, 1, 'M', 'Like New',
    'Beige short-sleeve shirt featuring a mandarin collar and decorative front closures.',
    '/images/item4.jpg', 'AVAILABLE', NOW()
),
(
    'Brown Plaid Short-Sleeve Shirt',
    'Shirts', 60, 1, 'XL', 'Fair',
    'Brown plaid button-up shirt with a relaxed short-sleeve design.',
    '/images/item5.jpg', 'AVAILABLE', NOW()
),
(
    'Black Ruffled Mini Dress',
    'Tops', 130, 1, 'M', 'Like New',
    'Black mini dress featuring short sleeves, a fitted waist and a ruffled hem.',
    '/images/item6.jpg', 'AVAILABLE', NOW()
),
(
    'Green Striped Rugby Shirt',
    'Shirts', 100, 1, 'S', 'Good',
    'Green and white striped long-sleeve rugby shirt with a contrasting collar.',
    '/images/item7.jpg', 'AVAILABLE', NOW()
),
(
    'Dark Brown Wide-Leg Trousers',
    'Bottoms', 90, 1, 'M', 'Good',
    'Dark brown wide-leg trousers suitable for casual and everyday styling.',
    '/images/item8.jpg', 'AVAILABLE', NOW()
),
(
    'Brown Charm Shoulder Bag',
    'Bags', 199, 1, 'One Size', 'Good',
    'Brown shoulder bag with multiple front pockets, a ribbon and playful charms.',
    '/images/bags.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Black Wrap Sunglasses',
    'Accessories', 50, 1, 'One Size', 'Like New',
    'Black wrap-around sunglasses with a sleek, sporty frame.',
    '/images/accessories.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Gray Star Denim Shorts',
    'Bottoms', 99, 1, 'M', 'Good',
    'Washed gray denim shorts with a star patch and a zip cargo pocket.',
    '/images/bottoms.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Vintage Layered Ruffle Top',
    'Tops', 145, 1, 'M', 'Good',
    'Gray fitted top with a black lace-trimmed neckline, paired with a layered black skirt. Pre-loved and suitable for casual or dressed-up styling.',
    '/images/item9.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Blue Wide-Leg Denim Jeans',
    'Bottoms', 160, 1, 'M', 'Good',
    'Pre-loved blue wide-leg denim jeans with a relaxed fit and gently worn finish. The listing photo shows the jeans only.',
    '/images/jeans-only.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Vintage Dark Toggle Jacket',
    'Outerwear', 220, 1, 'M', 'Good',
    'Dark charcoal vintage-style jacket with a stand collar and traditional toggle closures. A versatile layering piece.',
    '/images/item11.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'White Casual Button Shirt',
    'Shirts', 110, 1, 'L', 'Good',
    'Light-colored short-sleeve button shirt with a relaxed fit and subtle chest pocket detail.',
    '/images/item12.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Burgundy Textured Blouse',
    'Tops', 95, 1, 'S', 'Good',
    'Burgundy short-sleeve blouse with a textured finish, collared neckline and button-front detail.',
    '/images/item13.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Gray Relaxed Button-Up Shirt',
    'Shirts', 125, 1, 'M', 'Like New',
    'Gray short-sleeve button-up shirt with a clean, minimalist look. Gently used and in very good condition.',
    '/images/item14.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Beige Everyday Overshirt',
    'Outerwear', 190, 1, 'L', 'Like New',
    'Beige long-sleeve overshirt with a contrasting collar and simple button closure. Easy to layer over everyday outfits.',
    '/images/outerwear.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Dusty Rose Short-Sleeve Blouse',
    'Tops', 105, 1, 'M', 'Good',
    'Dusty rose short-sleeve blouse with a collared neckline and a softly structured silhouette.',
    '/images/tops.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Black Athletic Graphic T-Shirt',
    'Shirts', 95, 1, 'M', 'Good',
    'Pre-loved black athletic-style graphic T-shirt with white piping and a relaxed short-sleeve fit.',
    '/images/shirts.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    'Gray Plaid Short-Sleeve Blouse',
    'Tops', 115, 1, 'M', 'Good',
    'Pre-loved gray plaid short-sleeve blouse with a relaxed shape and button-front detail.',
    '/images/item16.jpg', 'AVAILABLE', DATE_SUB(NOW(), INTERVAL 30 DAY)
);
