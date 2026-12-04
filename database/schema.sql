-- =====================================================================
-- Uky Uky - complete MySQL schema (database: g5_ukyuky)
-- =====================================================================
-- ONE FILE = EVERYTHING. Import just this file (it has all tables, the default categories
-- and, at the very bottom, optional demo data + demo accounts). There are no other .sql files.
-- Works on MySQL 5.7+ / 8 and MariaDB 10.3+.
--
-- Tables (17):
--   Accounts   : users, password_resets, addresses
--   Catalog    : categories, products, product_extra_categories
--   Shopping   : cart_items, orders, order_items, shipments, reviews, review_reports
--   Vouchers   : vouchers, voucher_redemptions
--   Messaging  : notifications, contact_messages, audit_logs
--
-- WARNING: this file drops and recreates every table, so importing it
-- again erases all data. On hosts that do not allow CREATE DATABASE / USE,
-- remove those two lines below.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS g5_ukyuky CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE g5_ukyuky;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS product_extra_categories, password_resets, voucher_redemptions, vouchers, contact_messages, audit_logs, notifications, review_reports, reviews, shipments, order_items, orders,
    cart_items, addresses, products, categories, users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- Accounts
-- ---------------------------------------------------------------------

-- Customers (role 'buyer') and admins
CREATE TABLE users (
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
) ENGINE=InnoDB;

-- Forgot password: one row per 6-digit code that was emailed. Only a SHA-256 hash is stored (never the code itself).
CREATE TABLE password_resets (
    reset_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL,
    attempts   TINYINT NOT NULL DEFAULT 0,        -- wrong 6-digit code guesses (locked after 5)
    INDEX idx_pr_user (user_id),
    CONSTRAINT fk_pr_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Saved shipping addresses
CREATE TABLE addresses (
    address_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    recipient_name VARCHAR(150) NULL,
    phone          VARCHAR(30)  NULL,
    street_address VARCHAR(255) NOT NULL,
    zip_code       VARCHAR(10)  NULL,
    is_default     TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_a_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Catalog
-- ---------------------------------------------------------------------

-- Product categories, managed by admins on the Categories page.
-- products.category stores the category NAME, so the customer pages keep working unchanged.
-- Renaming a category also renames it on its products; a category that still has items cannot be deleted.
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(50) NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_category_name (name)
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES ('Tops'), ('Bottoms'), ('Outerwear'), ('Bags'), ('Accessories'), ('Shirts');

-- Items for sale (the store catalog, managed by admins)
CREATE TABLE products (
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
    INDEX idx_p_status_cat (status, category)
) ENGINE=InnoDB;

-- A product can be in more than one category: products.category is the MAIN one, these rows are the ADDITIONAL ones.
-- (New-arrival status only depends on products.date_added, never on categories.)
CREATE TABLE product_extra_categories (
    product_id INT         NOT NULL,
    category   VARCHAR(50) NOT NULL,
    PRIMARY KEY (product_id, category),
    INDEX idx_pec_category (category),
    CONSTRAINT fk_pec_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Shopping and orders
-- ---------------------------------------------------------------------

-- Shopping cart rows
CREATE TABLE cart_items (
    cart_id    INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    added_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_c_user    FOREIGN KEY (user_id)    REFERENCES users(user_id)       ON DELETE CASCADE,
    CONSTRAINT fk_c_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    UNIQUE KEY uq_cart_user_product (user_id, product_id)
) ENGINE=InnoDB;

-- Orders placed by customers
CREATE TABLE orders (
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
    INDEX idx_o_buyer (buyer_id),
    INDEX idx_o_status (order_status)
) ENGINE=InnoDB;

-- Line items of an order (price is frozen at purchase time)
CREATE TABLE order_items (
    order_item_id     INT AUTO_INCREMENT PRIMARY KEY,
    order_id          INT NOT NULL,
    product_id        INT NOT NULL,
    quantity          INT NOT NULL,
    price_at_purchase DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_oi_order   FOREIGN KEY (order_id)   REFERENCES orders(order_id) ON DELETE CASCADE,
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) REFERENCES products(product_id),
    CONSTRAINT chk_oi_qty CHECK (quantity > 0)
) ENGINE=InnoDB;

-- Delivery tracking, exactly one per order
CREATE TABLE shipments (
    shipment_id             INT AUTO_INCREMENT PRIMARY KEY,
    order_id                INT NOT NULL,
    status                  VARCHAR(20) NOT NULL DEFAULT 'PENDING',
    tracking_number         VARCHAR(40) NULL,
    courier_company         VARCHAR(60) NULL,
    estimated_delivery_date DATE NULL,
    shipped_date            DATETIME NULL,
    delivered_date          DATETIME NULL,
    CONSTRAINT fk_s_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    UNIQUE KEY uq_shipment_order (order_id),
    UNIQUE KEY uq_shipment_tracking (tracking_number)
) ENGINE=InnoDB;

-- Product reviews written by customers who received the item (verified purchase).
--   status: PUBLISHED = visible to everyone
--           PENDING   = held back automatically (bad words / links) until an admin approves it
--           HIDDEN    = removed by an admin (kept in the database, shown only to the author and admins)
--   A customer may edit their own review for 7 days after posting it (checked on the server); edited_at records it.
CREATE TABLE reviews (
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
    CONSTRAINT chk_r_rating CHECK (rating BETWEEN 1 AND 5),
    UNIQUE KEY uq_review_user_product (user_id, product_id),
    INDEX idx_r_product_status (product_id, status),
    INDEX idx_r_status (status)
) ENGINE=InnoDB;

-- "Report this review" from other customers. One report per customer per review.
-- resolved = 1 once an admin has looked at it (kept, or the review was hidden).
CREATE TABLE review_reports (
    report_id  INT AUTO_INCREMENT PRIMARY KEY,
    review_id  INT NOT NULL,
    user_id    INT NOT NULL,
    reason     VARCHAR(30)  NOT NULL,   -- OFFENSIVE / SPAM / OFF_TOPIC / PERSONAL_INFO / FAKE / OTHER
    details    VARCHAR(255) NULL,
    resolved   TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rr_review FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE,
    CONSTRAINT fk_rr_user   FOREIGN KEY (user_id)   REFERENCES users(user_id)     ON DELETE CASCADE,
    UNIQUE KEY uq_report_user_review (user_id, review_id),
    INDEX idx_rr_review (review_id, resolved)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Messaging and logs
-- ---------------------------------------------------------------------

-- In-app notifications
CREATE TABLE notifications (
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
) ENGINE=InnoDB;

-- Contact form messages (guests and customers write, admins read and reply)
CREATE TABLE contact_messages (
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
    INDEX idx_cm_status (status, created_at),
    INDEX idx_cm_user (user_id),
    INDEX idx_cm_ip (ip_address, created_at)
) ENGINE=InnoDB;

-- Record of admin AND customer actions (user_id is whoever did it; users.role says which)
CREATE TABLE audit_logs (
    log_id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    action         VARCHAR(120) NOT NULL,
    table_affected VARCHAR(60)  NOT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_al_user (user_id),
    INDEX idx_al_created (created_at)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Vouchers (created by admins on the Vouchers page, typed in by customers at checkout)
-- ---------------------------------------------------------------------
CREATE TABLE vouchers (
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
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- One row per order that used a voucher (removed again if the order is cancelled)
CREATE TABLE voucher_redemptions (
    redemption_id   INT AUTO_INCREMENT PRIMARY KEY,
    voucher_id      INT NOT NULL,
    user_id         INT NOT NULL,
    order_id        INT NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL,
    redeemed_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_vr_voucher FOREIGN KEY (voucher_id) REFERENCES vouchers(voucher_id),
    CONSTRAINT fk_vr_user    FOREIGN KEY (user_id)    REFERENCES users(user_id),
    CONSTRAINT fk_vr_order   FOREIGN KEY (order_id)   REFERENCES orders(order_id),
    INDEX idx_vr_voucher_user (voucher_id, user_id),
    INDEX idx_vr_order (order_id)
) ENGINE=InnoDB;


-- =====================================================================
-- DEMO DATA + DEMO ACCOUNTS (optional)
-- Delete everything from this banner down to the end of the file if you do NOT want sample data.
--   admin   / admin@ukayukay.test  / Admin@12345
--   buyer   / buyer@ukayukay.test  / Buyer@12345   (username: demobuyer)
-- =====================================================================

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
);