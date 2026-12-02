-- Run this ONLY if your database already exists and was created before vouchers were added
-- (schema.sql drops and recreates every table, so a fresh install does NOT need this file).
-- It adds the voucher tables and two columns on orders without touching existing data.
USE g5_ukyuky;  -- remove this line on hosts that don't allow USE

ALTER TABLE orders
    ADD COLUMN voucher_code    VARCHAR(30)   NULL AFTER shipping_fee,
    ADD COLUMN discount_amount DECIMAL(10,2) NULL AFTER voucher_code;

CREATE TABLE IF NOT EXISTS vouchers (
    voucher_id      INT AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(30)  NOT NULL UNIQUE,
    description     VARCHAR(150) NULL,
    discount_type   ENUM('PERCENT','FIXED') NOT NULL,
    discount_value  DECIMAL(10,2) NOT NULL,
    min_spend       DECIMAL(10,2) NOT NULL DEFAULT 0,
    max_discount    DECIMAL(10,2) NULL,
    usage_limit     INT NULL,
    per_user_limit  INT NOT NULL DEFAULT 1,
    used_count      INT NOT NULL DEFAULT 0,
    starts_at       DATETIME NULL,
    expires_at      DATETIME NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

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
    INDEX idx_vr_voucher_user (voucher_id, user_id),
    INDEX idx_vr_order (order_id)
) ENGINE=InnoDB;
