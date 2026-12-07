-- HOSTING VERSION of schema.sql (InfinityFree etc.): same as schema.sql but without
-- CREATE DATABASE / USE. In the host's phpMyAdmin, click your database first, then Import this file.

-- =====================================================================
-- Uky Uky - complete MySQL schema (database: g5_ukyuky)
-- =====================================================================
-- ONE FILE = EVERYTHING. Import just this file (it has all tables, the default categories
-- and, at the very bottom, optional demo data + demo accounts). There are no other .sql files.
-- Works on MySQL 5.7+ / 8 and MariaDB 10.3+.
-- NOTE: CHECK constraints are enforced on MySQL 8.0.16+ and MariaDB 10.2.1+. On MySQL 5.7 they are
--       accepted but silently ignored (the PHP code still validates everything, so nothing breaks).
--
-- Tables (17):
--   Accounts   : users, password_resets, addresses
--   Catalog    : categories, products, product_extra_categories
--   Shopping   : cart_items, orders, order_items, shipments, reviews, review_reports
--   Vouchers   : vouchers, voucher_redemptions
--   Messaging  : notifications, contact_messages, audit_logs
--
-- SAFE TO RE-RUN: this file never drops or empties anything. Tables are created
-- only if they do not exist yet, and the default categories / demo data are
-- inserted only into tables that are still empty, so importing it again keeps all
-- existing data. (To wipe everything on purpose, drop the database yourself.)
-- On hosts that do not allow CREATE DATABASE / USE, remove those two lines below.
-- =====================================================================


-- ---------------------------------------------------------------------
-- Accounts
-- ---------------------------------------------------------------------

-- Customers (role 'buyer') and admins
CREATE TABLE IF NOT EXISTS users (
    user_id               INT AUTO_INCREMENT PRIMARY KEY,
    full_name             VARCHAR(150) NOT NULL,
    username              VARCHAR(30)  NOT NULL UNIQUE,        -- lowercase letters, numbers, . and _ ; can be used to log in instead of the email
    email                 VARCHAR(150) NOT NULL UNIQUE,
    password_hash         VARCHAR(255) NOT NULL,
    contact_no            VARCHAR(30)  NULL,
    address               VARCHAR(255) NULL,
    role                  ENUM('buyer','admin') NOT NULL DEFAULT 'buyer',
    is_active             TINYINT(1) NOT NULL DEFAULT 1,       -- 0 = suspended
    created_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Forgot password: one row per 6-digit code that was emailed. Only a SHA-256 hash is stored (never the code itself).
CREATE TABLE IF NOT EXISTS password_resets (
    reset_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    attempts   TINYINT NOT NULL DEFAULT 0,        -- wrong 6-digit code guesses (locked after 5)
    INDEX idx_pr_user (user_id),
    CONSTRAINT fk_pr_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Saved shipping addresses
CREATE TABLE IF NOT EXISTS addresses (
    address_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    recipient_name VARCHAR(150) NULL,
    phone          VARCHAR(30)  NULL,
    street_address VARCHAR(255) NOT NULL,
    zip_code       VARCHAR(10)  NULL,
    is_default     TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_a_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Catalog
-- ---------------------------------------------------------------------

-- Product categories, managed by admins on the Categories page.
-- products.category stores the category NAME, so the customer pages keep working unchanged.
-- Renaming a category also renames it on its products; a category that still has items cannot be deleted.
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(50) NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_category_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default categories: only when the table is empty (so deleted/renamed categories are not brought back)
INSERT INTO categories (name)
SELECT d.name FROM (
    SELECT 'Tops' AS name UNION ALL SELECT 'Bottoms' UNION ALL SELECT 'Outerwear'
    UNION ALL SELECT 'Bags' UNION ALL SELECT 'Accessories' UNION ALL SELECT 'Shirts'
) d
WHERE NOT EXISTS (SELECT 1 FROM categories);

-- Items for sale (the store catalog, managed by admins)
CREATE TABLE IF NOT EXISTS products (
    product_id     INT AUTO_INCREMENT PRIMARY KEY,
    item_name      VARCHAR(150) NOT NULL,
    category       VARCHAR(50)  NOT NULL DEFAULT 'Tops',     -- a name from categories
    price          DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 1,
    size           VARCHAR(20) NULL,
    item_condition VARCHAR(30) NULL,
    color          VARCHAR(40) NULL,
    style          VARCHAR(100) NULL,
    description    TEXT NULL,
    image_path     VARCHAR(255) NOT NULL DEFAULT '/images/default-product.png',
    status         VARCHAR(20) NOT NULL DEFAULT 'AVAILABLE', -- AVAILABLE / DRAFT / SOLD / DELETED (restorable)
    date_added     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_p_price  CHECK (price > 0),     -- the app also rejects 0 (a free item cannot be listed)
    CONSTRAINT chk_p_stock  CHECK (stock_quantity >= 0),
    CONSTRAINT chk_p_status CHECK (status IN ('AVAILABLE','DRAFT','SOLD','DELETED')),
    INDEX idx_p_status_cat (status, category),
    INDEX idx_p_added (date_added)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A product can be in more than one category: products.category is the MAIN one, these rows are the ADDITIONAL ones.
-- (New-arrival status only depends on products.date_added, never on categories.)
CREATE TABLE IF NOT EXISTS product_extra_categories (
    product_id INT         NOT NULL,
    category   VARCHAR(50) NOT NULL,
    PRIMARY KEY (product_id, category),
    INDEX idx_pec_category (category),
    CONSTRAINT fk_pec_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Shopping and orders
-- ---------------------------------------------------------------------

-- Shopping cart rows
CREATE TABLE IF NOT EXISTS cart_items (
    cart_id    INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    added_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_c_user    FOREIGN KEY (user_id)    REFERENCES users(user_id)       ON DELETE CASCADE,
    CONSTRAINT fk_c_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    CONSTRAINT chk_c_qty CHECK (quantity > 0),
    UNIQUE KEY uq_cart_user_product (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders placed by customers
CREATE TABLE IF NOT EXISTS orders (
    order_id         INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id         INT NOT NULL,
    order_status     VARCHAR(20) NOT NULL DEFAULT 'PENDING', -- PENDING / PACKED / SHIPPED / DELIVERED / CANCELLED
    total_amount     DECIMAL(10,2) NOT NULL,
    shipping_address VARCHAR(500) NOT NULL,
    payment_method   VARCHAR(30)  NOT NULL,
    payment_details  VARCHAR(60)  NULL,                    -- masked summary, e.g. "GCash 0917***4567" / "Visa ending 4242"
    shipping_option  VARCHAR(20)  NULL,                    -- standard / express (NULL on orders placed before this existed)
    shipping_fee     DECIMAL(10,2) NULL,                   -- already included in total_amount
    voucher_code     VARCHAR(30)   NULL,                   -- voucher used on this order (NULL = none)
    discount_amount  DECIMAL(10,2) NULL,                   -- peso discount from the voucher (already taken off total_amount)
    order_date       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_o_buyer FOREIGN KEY (buyer_id) REFERENCES users(user_id),
    CONSTRAINT chk_o_status CHECK (order_status IN ('PENDING','PACKED','SHIPPED','DELIVERED','CANCELLED')),
    CONSTRAINT chk_o_total  CHECK (total_amount >= 0),
    CONSTRAINT chk_o_fee    CHECK (shipping_fee IS NULL OR shipping_fee >= 0),
    CONSTRAINT chk_o_disc   CHECK (discount_amount IS NULL OR discount_amount >= 0),
    INDEX idx_o_buyer_date (buyer_id, order_date),   -- "my orders" list; also serves the buyer_id foreign key
    INDEX idx_o_status (order_status),
    INDEX idx_o_date (order_date)                    -- analytics / newest-first lists
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Line items of an order (price is frozen at purchase time)
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id     INT AUTO_INCREMENT PRIMARY KEY,
    order_id          INT NOT NULL,
    product_id        INT NOT NULL,
    quantity          INT NOT NULL,
    price_at_purchase DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_oi_order   FOREIGN KEY (order_id)   REFERENCES orders(order_id) ON DELETE CASCADE,
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) REFERENCES products(product_id),
    CONSTRAINT chk_oi_qty CHECK (quantity > 0),
    CONSTRAINT chk_oi_price CHECK (price_at_purchase >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Delivery tracking, exactly one per order
CREATE TABLE IF NOT EXISTS shipments (
    shipment_id             INT AUTO_INCREMENT PRIMARY KEY,
    order_id                INT NOT NULL,
    status                  VARCHAR(20) NOT NULL DEFAULT 'PENDING',
    tracking_number         VARCHAR(40) NULL,
    courier_company         VARCHAR(60) NULL,
    estimated_delivery_date DATE NULL,
    shipped_date            DATETIME NULL,
    delivered_date          DATETIME NULL,
    CONSTRAINT fk_s_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    CONSTRAINT chk_s_status CHECK (status IN ('PENDING','PACKED','SHIPPED','DELIVERED','CANCELLED')),
    UNIQUE KEY uq_shipment_order (order_id),
    UNIQUE KEY uq_shipment_tracking (tracking_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Product reviews written by customers who received the item (verified purchase).
--   status: PUBLISHED = visible to everyone
--           PENDING   = held back automatically (bad words / links) until an admin approves it
--           HIDDEN    = removed by an admin (kept in the database, shown only to the author and admins)
--   A customer may edit their own review for 7 days after posting it (checked on the server); edited_at records it.
CREATE TABLE IF NOT EXISTS reviews (
    review_id         INT AUTO_INCREMENT PRIMARY KEY,
    product_id        INT NOT NULL,
    user_id           INT NOT NULL,
    order_id          INT NULL,
    rating            TINYINT NOT NULL,
    comment           TEXT NULL,
    show_username     TINYINT(1) NOT NULL DEFAULT 0,              -- 1 = reviewer chose to show their username publicly, 0 = masked (e.g. m*****a)
    status            VARCHAR(12) NOT NULL DEFAULT 'PUBLISHED',   -- PUBLISHED / PENDING / HIDDEN
    moderation_reason VARCHAR(255) NULL,                          -- why it was hidden / held (shown to the author)
    moderated_by      INT NULL,
    moderated_at      DATETIME NULL,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    edited_at         DATETIME NULL,
    CONSTRAINT fk_r_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    CONSTRAINT fk_r_user    FOREIGN KEY (user_id)    REFERENCES users(user_id)       ON DELETE CASCADE,
    CONSTRAINT fk_r_order   FOREIGN KEY (order_id)   REFERENCES orders(order_id)     ON DELETE SET NULL,
    CONSTRAINT fk_r_mod     FOREIGN KEY (moderated_by) REFERENCES users(user_id)     ON DELETE SET NULL,
    CONSTRAINT chk_r_status CHECK (status IN ('PUBLISHED','PENDING','HIDDEN')),
    CONSTRAINT chk_r_rating CHECK (rating BETWEEN 1 AND 5),
    UNIQUE KEY uq_review_user_product (user_id, product_id),
    INDEX idx_r_product_status (product_id, status),
    INDEX idx_r_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- "Report this review" from other customers. One report per customer per review.
-- resolved = 1 once an admin has looked at it (kept, or the review was hidden).
CREATE TABLE IF NOT EXISTS review_reports (
    report_id  INT AUTO_INCREMENT PRIMARY KEY,
    review_id  INT NOT NULL,
    user_id    INT NOT NULL,
    reason     VARCHAR(30)  NOT NULL,   -- OFFENSIVE / SPAM / OFF_TOPIC / PERSONAL_INFO / FAKE / OTHER
    details    VARCHAR(255) NULL,
    resolved   TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rr_review FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE,
    CONSTRAINT fk_rr_user   FOREIGN KEY (user_id)   REFERENCES users(user_id)     ON DELETE CASCADE,
    CONSTRAINT chk_rr_reason CHECK (reason IN ('OFFENSIVE','SPAM','OFF_TOPIC','PERSONAL_INFO','FAKE','OTHER')),
    UNIQUE KEY uq_report_user_review (user_id, review_id),
    INDEX idx_rr_review (review_id, resolved)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Messaging and logs
-- ---------------------------------------------------------------------

-- In-app notifications
CREATE TABLE IF NOT EXISTS notifications (
    notification_id  INT AUTO_INCREMENT PRIMARY KEY,
    user_id          INT NOT NULL,
    title            VARCHAR(150) NOT NULL,
    message          VARCHAR(500) NULL,
    related_order_id INT NULL,
    is_read          TINYINT(1) NOT NULL DEFAULT 0,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_n_user  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_n_order FOREIGN KEY (related_order_id) REFERENCES orders(order_id) ON DELETE SET NULL,
    INDEX idx_n_user (user_id, is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact form messages (guests and customers write, admins read and reply)
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NULL,                                  -- NULL = guest
    sender_name  VARCHAR(150) NOT NULL,
    sender_email VARCHAR(150) NOT NULL,
    topic        VARCHAR(30)  NOT NULL DEFAULT 'General',   -- General / Order / Product / Account / Feedback / Other
    subject      VARCHAR(150) NOT NULL,
    message      TEXT NOT NULL,
    status       VARCHAR(20)  NOT NULL DEFAULT 'NEW',       -- NEW / READ / REPLIED / ARCHIVED
    admin_reply  TEXT NULL,
    replied_by   INT NULL,
    replied_at   DATETIME NULL,
    ip_address   VARCHAR(45) NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cm_user  FOREIGN KEY (user_id)    REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_cm_admin FOREIGN KEY (replied_by) REFERENCES users(user_id) ON DELETE SET NULL,
    CONSTRAINT chk_cm_status CHECK (status IN ('NEW','READ','REPLIED','ARCHIVED')),
    CONSTRAINT chk_cm_topic  CHECK (topic IN ('General','Order','Product','Account','Feedback','Other')),
    INDEX idx_cm_status (status, created_at),
    INDEX idx_cm_user (user_id),
    INDEX idx_cm_ip (ip_address, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Record of admin AND customer actions (user_id is whoever did it; users.role says which)
CREATE TABLE IF NOT EXISTS audit_logs (
    log_id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    action         VARCHAR(120) NOT NULL,
    table_affected VARCHAR(60)  NOT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT,   -- the audit trail must outlive any user row
    INDEX idx_al_user (user_id),
    INDEX idx_al_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Vouchers (created by admins on the Vouchers page, typed in by customers at checkout)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS vouchers (
    voucher_id      INT AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(30)  NOT NULL UNIQUE,          -- stored in UPPERCASE
    description     VARCHAR(150) NULL,
    discount_type   ENUM('PERCENT','FIXED') NOT NULL,      -- PERCENT = % off the items, FIXED = peso amount off the items
    discount_value  DECIMAL(10,2) NOT NULL,
    min_spend       DECIMAL(10,2) NOT NULL DEFAULT 0,      -- items subtotal needed to use it
    max_discount    DECIMAL(10,2) NULL,                    -- cap for PERCENT vouchers (NULL = no cap)
    usage_limit     INT NULL,                              -- total uses allowed (NULL = unlimited)
    per_user_limit  INT NOT NULL DEFAULT 1,                -- uses allowed per customer
    used_count      INT NOT NULL DEFAULT 0,
    starts_at       DATETIME NULL,
    expires_at      DATETIME NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_v_value CHECK (discount_value > 0),
    CONSTRAINT chk_v_pct   CHECK (discount_type <> 'PERCENT' OR discount_value <= 100),
    CONSTRAINT chk_v_min   CHECK (min_spend >= 0),
    CONSTRAINT chk_v_max   CHECK (max_discount IS NULL OR max_discount > 0),
    CONSTRAINT chk_v_limit CHECK (usage_limit IS NULL OR usage_limit >= 1),
    CONSTRAINT chk_v_per   CHECK (per_user_limit >= 1),
    CONSTRAINT chk_v_used  CHECK (used_count >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One row per order that used a voucher (removed again if the order is cancelled)
CREATE TABLE IF NOT EXISTS voucher_redemptions (
    redemption_id   INT AUTO_INCREMENT PRIMARY KEY,
    voucher_id      INT NOT NULL,
    user_id         INT NOT NULL,
    order_id        INT NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL,
    redeemed_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_vr_voucher FOREIGN KEY (voucher_id) REFERENCES vouchers(voucher_id),
    CONSTRAINT fk_vr_user    FOREIGN KEY (user_id)    REFERENCES users(user_id),
    CONSTRAINT fk_vr_order   FOREIGN KEY (order_id)   REFERENCES orders(order_id),
    CONSTRAINT chk_vr_disc CHECK (discount_amount >= 0),
    UNIQUE KEY uq_vr_order (order_id),               -- an order can use at most one voucher (orders.voucher_code holds one)
    INDEX idx_vr_voucher_user (voucher_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- DEMO DATA + DEMO ACCOUNTS (optional)
-- Delete everything from this banner down to the end of the file if you do NOT want sample data.
--   admin   / admin@ukayukay.test  / Admin@12345
--   buyer   / buyer@ukayukay.test  / Buyer@12345   (username: demobuyer)
-- =====================================================================

-- ---------------------------------------------------------------------
-- Accounts
-- ---------------------------------------------------------------------
-- Demo accounts: only when there are no users at all (never re-creates a deleted demo admin)
INSERT INTO users (full_name, username, email, password_hash, role, contact_no)
SELECT d.* FROM (
    SELECT 'Admin User' AS full_name, 'admin' AS username, 'admin@ukayukay.test' AS email, '$2y$10$qyBs6E3kQvD1Ox4uruQXouou0LBV1MzfqYqANjllXZdOpFa6S6NIG' AS password_hash, 'admin' AS role, '09170000000' AS contact_no UNION ALL
    SELECT 'Demo Buyer', 'demobuyer', 'buyer@ukayukay.test', '$2y$10$p9AKZT7GBlZqpb.eElSBQeddWuCufPjUSWwXSZVmqJsGSwBgXCy7K', 'buyer', '09170000000'
) d
WHERE NOT EXISTS (SELECT 1 FROM users);

-- ---------------------------------------------------------------------
-- Products (names and descriptions match the photos in public/images;
-- every category used here is created by schema.sql)
--
-- New arrivals = products added in the last 7 days (date_added).
--   * The first 8 are dated NOW(), so they show as new arrivals.
--   * Every other sample (including the Bags, Accessories and Bottoms ones) is dated
--     30 days back, so it does NOT show as a new arrival.
-- A product can be in more than one category: products.category is the main one,
-- extra ones go in product_extra_categories (set them on Edit Product).
-- ---------------------------------------------------------------------
-- (Hosting version: no temporary table - InfinityFree does not allow CREATE TEMPORARY TABLE.
--  The WHERE NOT EXISTS at the end makes the products go in ONLY when the catalog is empty,
--  so importing this file again - or importing it after demo-products-hosting.sql - never duplicates them.)
INSERT INTO products
(item_name, category, price, stock_quantity, size, item_condition, color, style, description, image_path, status, date_added)
SELECT d.* FROM (
    SELECT 'Rust Plaid Button-Up Shirt' AS item_name,
           'Shirts' AS category,
           120 AS price,
           1 AS stock_quantity,
           'M' AS size,
           'Good' AS item_condition,
           NULL AS color,
           NULL AS style,
           'Rust-colored plaid short-sleeve shirt with a classic button-up design.' AS description,
           '/images/item1.jpg' AS image_path,
           'AVAILABLE' AS status,
           NOW() AS date_added
    UNION ALL
    SELECT 'Fitted Plaid Blouse',
           'Tops',
           80,
           1,
           'S',
           'Like New',
           NULL,
           NULL,
           'Fitted short-sleeve plaid blouse with a shaped waist and button-front design.',
           '/images/item2.jpg',
           'AVAILABLE',
           NOW()
    UNION ALL
    SELECT 'Olive Plaid Overshirt',
           'Outerwear',
           150,
           1,
           'L',
           'Good',
           NULL,
           NULL,
           'Olive plaid overshirt suitable for casual layered outfits.',
           '/images/item3.jpg',
           'AVAILABLE',
           NOW()
    UNION ALL
    SELECT 'Beige Mandarin Collar Shirt',
           'Shirts',
           180,
           1,
           'M',
           'Like New',
           NULL,
           NULL,
           'Beige short-sleeve shirt featuring a mandarin collar and decorative front closures.',
           '/images/item4.jpg',
           'AVAILABLE',
           NOW()
    UNION ALL
    SELECT 'Brown Plaid Short-Sleeve Shirt',
           'Shirts',
           60,
           1,
           'XL',
           'Fair',
           NULL,
           NULL,
           'Brown plaid button-up shirt with a relaxed short-sleeve design.',
           '/images/item5.jpg',
           'AVAILABLE',
           NOW()
    UNION ALL
    SELECT 'Black Ruffled Mini Dress',
           'Tops',
           130,
           1,
           'M',
           'Like New',
           NULL,
           NULL,
           'Black mini dress featuring short sleeves, a fitted waist and a ruffled hem.',
           '/images/item6.jpg',
           'AVAILABLE',
           NOW()
    UNION ALL
    SELECT 'Green Striped Rugby Shirt',
           'Shirts',
           100,
           1,
           'S',
           'Good',
           NULL,
           NULL,
           'Green and white striped long-sleeve rugby shirt with a contrasting collar.',
           '/images/item7.jpg',
           'AVAILABLE',
           NOW()
    UNION ALL
    SELECT 'Dark Brown Wide-Leg Trousers',
           'Bottoms',
           90,
           1,
           'M',
           'Good',
           NULL,
           NULL,
           'Dark brown wide-leg trousers suitable for casual and everyday styling.',
           '/images/item8.jpg',
           'AVAILABLE',
           NOW()
    UNION ALL
    SELECT 'Vintage Layered Ruffle Top',
           'Tops',
           145,
           1,
           'M',
           'Good',
           NULL,
           NULL,
           'Gray fitted top with a black lace-trimmed neckline, paired with a layered black skirt. Pre-loved and suitable for casual or dressed-up styling.',
           '/images/item9.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Blue Wide-Leg Denim Jeans',
           'Bottoms',
           160,
           1,
           'M',
           'Good',
           NULL,
           NULL,
           'Pre-loved blue wide-leg denim jeans with a relaxed fit and gently worn finish. The listing photo shows the jeans only.',
           '/images/jeans-only.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Vintage Dark Toggle Jacket',
           'Outerwear',
           220,
           1,
           'M',
           'Good',
           NULL,
           NULL,
           'Dark charcoal vintage-style jacket with a stand collar and traditional toggle closures. A versatile layering piece.',
           '/images/item11.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'White Casual Button Shirt',
           'Shirts',
           110,
           1,
           'L',
           'Good',
           NULL,
           NULL,
           'Light-colored short-sleeve button shirt with a relaxed fit and subtle chest pocket detail.',
           '/images/item12.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Beige Everyday Overshirt',
           'Outerwear',
           190,
           1,
           'L',
           'Like New',
           NULL,
           NULL,
           'Beige long-sleeve overshirt with a contrasting collar and simple button closure. Easy to layer over everyday outfits.',
           '/images/outerwear.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
    UNION ALL
    SELECT 'Washed Gray Graphic Wide-Leg Jeans',
           'Bottoms',
           185,
           1,
           'M',
           'Good',
           'Gray',
           'Streetwear, wide-leg',
           'Faded gray wide-leg jeans with a dark graphic print down the front of the leg, knee seam details and a relaxed, baggy fit.',
           '/images/gray-graphic-wide-leg-jeans.jpg',
           'AVAILABLE',
           DATE_SUB(NOW(), INTERVAL 30 DAY)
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
WHERE NOT EXISTS (SELECT 1 FROM products);