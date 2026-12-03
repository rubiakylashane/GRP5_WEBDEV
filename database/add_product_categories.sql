-- One-time update for databases created BEFORE products could be in more than one category.
-- Run this in phpMyAdmin (SQL tab) on your existing database. It is safe to run twice and it does NOT touch your data.
-- (A fresh install already has this table: database/schema.sql creates it.)
-- products.category stays the MAIN category; this table holds the ADDITIONAL ones.

CREATE TABLE IF NOT EXISTS product_extra_categories (
    product_id INT         NOT NULL,
    category   VARCHAR(50) NOT NULL,
    PRIMARY KEY (product_id, category),
    INDEX idx_pec_category (category),
    CONSTRAINT fk_pec_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB;
