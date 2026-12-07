-- =====================================================================
-- FIX FOR THE LIVE SITE (run ONCE in phpMyAdmin > your database > SQL tab)
-- Safe to run again: every step checks first, so a second run changes nothing.
--
--   1. Removes the duplicated products (keeps the oldest copy of each item_name).
--      Carts, orders, reviews and extra categories that pointed at a copy are moved to the kept product first.
--   2. Removes the 8 products you asked to drop.
--      If one of them was already ordered it cannot be erased, so it is set to DELETED
--      (hidden from the shop, restorable from the admin Deleted list).
--   3. Adds the 12 new products (only the ones that are not in the table yet).
--      They are dated 30 days back, so they are NOT new arrivals. Existing products keep their dates.
--
-- Upload the 12 new pictures in public/images/ BEFORE or right after running this.
-- =====================================================================

-- 1) Merge duplicates -------------------------------------------------
UPDATE order_items t
JOIN products d ON d.product_id = t.product_id
JOIN (SELECT item_name, MIN(product_id) AS keep_id FROM products GROUP BY item_name) k ON k.item_name = d.item_name
SET t.product_id = k.keep_id
WHERE d.product_id <> k.keep_id;

UPDATE IGNORE cart_items t
JOIN products d ON d.product_id = t.product_id
JOIN (SELECT item_name, MIN(product_id) AS keep_id FROM products GROUP BY item_name) k ON k.item_name = d.item_name
SET t.product_id = k.keep_id
WHERE d.product_id <> k.keep_id;

UPDATE IGNORE reviews t
JOIN products d ON d.product_id = t.product_id
JOIN (SELECT item_name, MIN(product_id) AS keep_id FROM products GROUP BY item_name) k ON k.item_name = d.item_name
SET t.product_id = k.keep_id
WHERE d.product_id <> k.keep_id;

UPDATE IGNORE product_extra_categories t
JOIN products d ON d.product_id = t.product_id
JOIN (SELECT item_name, MIN(product_id) AS keep_id FROM products GROUP BY item_name) k ON k.item_name = d.item_name
SET t.product_id = k.keep_id
WHERE d.product_id <> k.keep_id;

-- (rows that could not move because the buyer already has the kept product are removed together with the copy)
DELETE d FROM products d
JOIN products k ON k.item_name = d.item_name AND k.product_id < d.product_id;

-- 2) Remove the 8 products -------------------------------------------
UPDATE products SET status = 'DELETED'
WHERE item_name IN (
    'Gray Plaid Short-Sleeve Blouse',
    'Black Athletic Graphic T-Shirt',
    'Burgundy Textured Blouse',
    'Gray Relaxed Button-Up Shirt',
    'Dusty Rose Short-Sleeve Blouse',
    'Gray Star Denim Shorts',
    'Brown Charm Shoulder Bag',
    'Black Wrap Sunglasses'
) AND product_id IN (SELECT product_id FROM order_items);

DELETE FROM products
WHERE item_name IN (
    'Gray Plaid Short-Sleeve Blouse',
    'Black Athletic Graphic T-Shirt',
    'Burgundy Textured Blouse',
    'Gray Relaxed Button-Up Shirt',
    'Dusty Rose Short-Sleeve Blouse',
    'Gray Star Denim Shorts',
    'Brown Charm Shoulder Bag',
    'Black Wrap Sunglasses'
) AND product_id NOT IN (SELECT product_id FROM order_items);

-- 3) Add the 12 new products (not new arrivals) ----------------------
INSERT INTO products
(item_name, category, price, stock_quantity, size, item_condition, color, style, description, image_path, status, date_added)
SELECT d.* FROM (
    SELECT 'Washed Gray Graphic Wide-Leg Jeans' AS item_name,
           'Bottoms' AS category,
           185 AS price,
           1 AS stock_quantity,
           'M' AS size,
           'Good' AS item_condition,
           'Gray' AS color,
           'Streetwear, wide-leg' AS style,
           'Faded gray wide-leg jeans with a dark graphic print down the front of the leg, knee seam details and a relaxed, baggy fit.' AS description,
           '/images/gray-graphic-wide-leg-jeans.jpg' AS image_path,
           'AVAILABLE' AS status,
           DATE_SUB(NOW(), INTERVAL 30 DAY) AS date_added
    UNION ALL
    SELECT 'Blue Star Basketball Shorts',
           'Bottoms',
           120,
           1,
           'M',
           'Like New',
           'Blue',
           'Sportswear, basketball',
           'Royal blue pinstripe athletic shorts with a large white star on each leg, orange and white trim, an elastic waistband and a white drawstring.',
           '/images/blue-star-basketball-shorts.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Black Red-Embroidered Wide-Leg Jeans',
           'Bottoms',
           195,
           1,
           'M',
           'Good',
           'Black',
           'Streetwear, wide-leg',
           'Black wide-leg jeans with red contrast stitching and red embroidered skeleton and cross graphics on the back pocket and leg.',
           '/images/black-red-embroidered-jeans.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Camo Denim Bermuda Shorts',
           'Bottoms',
           110,
           1,
           'M',
           'Good',
           'Camo gray',
           'Casual, Bermuda',
           'Dark gray camouflage-print denim shorts in a longer Bermuda cut, with a zip fly, button closure and five-pocket styling.',
           '/images/camo-denim-bermuda-shorts.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Tiered Maxi Skirt',
           'Bottoms',
           140,
           1,
           'M',
           'Like New',
           'Light blue / White',
           'Casual, tiered',
           'Flowy tiered maxi skirt with an elastic waistband and gathered layers. The listing photo shows the light blue and white versions together.',
           '/images/tiered-maxi-skirt.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Brown Ruched Bear-Charm Shoulder Bag',
           'Bags',
           175,
           1,
           'One Size',
           'Good',
           'Brown',
           'Casual, shoulder bag',
           'Brown suede-look shoulder bag with a ruched top handle, a subtle leopard-print texture and a plush bear charm.',
           '/images/brown-bear-charm-shoulder-bag.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Maroon Hobo Crossbody Bag',
           'Bags',
           165,
           1,
           'One Size',
           'Good',
           'Maroon',
           'Casual, hobo crossbody',
           'Slouchy maroon hobo bag with a wide adjustable red shoulder strap, a front pocket and braided cord charms. Can be worn crossbody or on the shoulder.',
           '/images/maroon-hobo-crossbody-bag.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Light Blue Butterfly Tote Bag',
           'Bags',
           210,
           1,
           'One Size',
           'Like New',
           'Light blue',
           'Casual, tote',
           'Pale blue textured tote bag with braided handles, small metal butterfly accents and a plush smiling cloud charm.',
           '/images/light-blue-butterfly-tote-bag.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Silver Rectangle Sunglasses',
           'Accessories',
           55,
           1,
           'One Size',
           'Like New',
           'Silver',
           'Retro, rectangle frame',
           'Slim rectangular sunglasses with thin silver metal frames and dark tinted lenses.',
           '/images/silver-rectangle-sunglasses.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Black Star Detail Sunglasses',
           'Accessories',
           65,
           1,
           'One Size',
           'Like New',
           'Black',
           'Streetwear, rectangle frame',
           'Thick black rectangular sunglasses with dark gray lenses and a silver star-shaped metal detail on each temple.',
           '/images/black-star-detail-sunglasses.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Navy Cat Graphic T-Shirt',
           'Shirts',
           90,
           1,
           'M',
           'Good',
           'Navy',
           'Graphic tee, streetwear',
           'Faded navy short-sleeve T-shirt with a large black and white cat face graphic on the front and a relaxed fit.',
           '/images/navy-cat-graphic-tee.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Black Layered Bow Top',
           'Tops',
           130,
           1,
           'S',
           'Like New',
           'Black / White',
           'Layered look, polka dot',
           'Black long-sleeve top with a tie-front bow, layered over a white polka-dot camisole with a ruffled hem for a two-piece look.',
           '/images/black-layered-bow-top.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
) d
WHERE NOT EXISTS (
    SELECT 1 FROM products p
    WHERE p.item_name = CONVERT(d.item_name USING utf8mb4) COLLATE utf8mb4_unicode_ci
);
