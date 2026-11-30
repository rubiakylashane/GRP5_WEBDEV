-- Ukay Ukay - MySQL schema (database: g5_ukyuky)
-- Import this first, then database/seed.sql (demo data).
-- Works on MySQL 5.7+/8 and MariaDB 10.3+.

CREATE DATABASE IF NOT EXISTS g5_ukyuky CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE g5_ukyuky;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS audit_logs, notifications, reviews, shipments, order_items, orders,
    cart_items, addresses, products, seller_documents, seller_requests, users;
SET FOREIGN_KEY_CHECKS = 1;

-- Accounts of buyers, sellers and admins
CREATE TABLE users (
    user_id               INT AUTO_INCREMENT PRIMARY KEY,
    full_name             VARCHAR(150) NOT NULL,
    email                 VARCHAR(150) NOT NULL UNIQUE,
    password_hash         VARCHAR(255) NOT NULL,
    contact_no            VARCHAR(30)  NULL,
    address               VARCHAR(255) NULL,
    role                  ENUM('buyer','seller','admin') NOT NULL DEFAULT 'buyer',
    is_active             TINYINT(1) NOT NULL DEFAULT 1,      -- 0 = suspended
    is_shadow_banned      TINYINT(1) NOT NULL DEFAULT 0,      -- 1 = listings hidden from public
    seller_approved       TINYINT(1) NOT NULL DEFAULT 0,
    verification_status   VARCHAR(20) NOT NULL DEFAULT 'NONE', -- NONE / PENDING / APPROVED / REJECTED
    business_name         VARCHAR(150) NULL,
    business_description  TEXT NULL,
    business_permit_url   VARCHAR(255) NULL,
    discount_type         VARCHAR(20) NOT NULL DEFAULT 'NONE', -- NONE / PWD / SENIOR
    discount_id_image_url VARCHAR(255) NULL,
    discount_status       VARCHAR(20) NULL,                    -- PENDING / APPROVED / REJECTED
    created_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

-- Buyer applications to become a seller (reviewed by admin)
CREATE TABLE seller_requests (
    request_id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id              INT NOT NULL,
    business_name        VARCHAR(150) NOT NULL,
    business_description TEXT NULL,
    business_permit      VARCHAR(255) NULL,
    notes                TEXT NULL,
    status               VARCHAR(20) NOT NULL DEFAULT 'PENDING', -- PENDING / APPROVED / REJECTED
    decided_by           INT NULL,
    created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sr_user  FOREIGN KEY (user_id)    REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_sr_admin FOREIGN KEY (decided_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_sr_status (status)
) ENGINE=InnoDB;

-- Verification files uploaded with a seller request (permit, BIR, government ID, profile image)
CREATE TABLE seller_documents (
    document_id        INT AUTO_INCREMENT PRIMARY KEY,
    user_id            INT NOT NULL,
    request_id         INT NULL,
    document_type      VARCHAR(40) NOT NULL,
    file_path          VARCHAR(255) NOT NULL,
    original_file_name VARCHAR(150) NULL,
    content_type       VARCHAR(80) NULL,
    uploaded_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sd_user FOREIGN KEY (user_id)    REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_sd_req  FOREIGN KEY (request_id) REFERENCES seller_requests(request_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Items for sale
CREATE TABLE products (
    product_id     INT AUTO_INCREMENT PRIMARY KEY,
    seller_id      INT NOT NULL,
    item_name      VARCHAR(150) NOT NULL,
    category       VARCHAR(50)  NOT NULL DEFAULT 'Tops',
    price          DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 1,
    size           VARCHAR(20) NULL,
    item_condition VARCHAR(30) NULL,
    color          VARCHAR(40) NULL,
    style          VARCHAR(100) NULL,
    description    TEXT NULL,
    image_path     VARCHAR(255) NOT NULL DEFAULT '/images/default-product.png',
    status         VARCHAR(20) NOT NULL DEFAULT 'AVAILABLE', -- AVAILABLE / DRAFT / ARCHIVED / SOLD / REMOVED
    date_added     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_p_seller FOREIGN KEY (seller_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_p_status_cat (status, category),
    INDEX idx_p_seller (seller_id)
) ENGINE=InnoDB;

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

-- Orders placed by buyers
CREATE TABLE orders (
    order_id         INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id         INT NOT NULL,
    order_status     VARCHAR(20) NOT NULL DEFAULT 'PENDING', -- PENDING / PACKED / SHIPPED / DELIVERED / CANCELLED
    total_amount     DECIMAL(10,2) NOT NULL,
    shipping_address VARCHAR(500) NOT NULL,
    payment_method   VARCHAR(30)  NOT NULL,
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
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) REFERENCES products(product_id)
) ENGINE=InnoDB;

-- Delivery tracking, one per order
CREATE TABLE shipments (
    shipment_id             INT AUTO_INCREMENT PRIMARY KEY,
    order_id                INT NOT NULL,
    status                  VARCHAR(20) NOT NULL DEFAULT 'PENDING',
    tracking_number         VARCHAR(40) NULL,
    courier_company         VARCHAR(60) NULL,
    estimated_delivery_date DATE NULL,
    shipped_date            DATETIME NULL,
    delivered_date          DATETIME NULL,
    CONSTRAINT fk_s_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Product reviews written by buyers who purchased the item
CREATE TABLE reviews (
    review_id  INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id    INT NOT NULL,
    order_id   INT NULL,
    rating     TINYINT NOT NULL,
    comment    TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_r_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    CONSTRAINT fk_r_user    FOREIGN KEY (user_id)    REFERENCES users(user_id)       ON DELETE CASCADE,
    UNIQUE KEY uq_review_user_product (user_id, product_id)
) ENGINE=InnoDB;

-- In-app notifications
CREATE TABLE notifications (
    notification_id  INT AUTO_INCREMENT PRIMARY KEY,
    user_id          INT NOT NULL,
    title            VARCHAR(150) NOT NULL,
    message          VARCHAR(500) NULL,
    related_order_id INT NULL,
    is_read          TINYINT(1) NOT NULL DEFAULT 0,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_n_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_n_user (user_id, is_read)
) ENGINE=InnoDB;

-- Record of admin actions
CREATE TABLE audit_logs (
    log_id         INT AUTO_INCREMENT PRIMARY KEY,
    admin_id       INT NOT NULL,
    action         VARCHAR(120) NOT NULL,
    table_affected VARCHAR(60)  NOT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_al_admin FOREIGN KEY (admin_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;
