-- Run this ONLY if your database already exists and was created before shipping options were added
-- (schema.sql drops and recreates every table, so a fresh install does NOT need this file).
-- It adds the two shipping columns to orders without touching existing data.
-- Old orders keep NULL in both columns; their total_amount is unchanged.
USE g5_ukyuky;  -- remove this line on hosts that don't allow USE

ALTER TABLE orders
    ADD COLUMN shipping_option VARCHAR(20)   NULL AFTER payment_method,
    ADD COLUMN shipping_fee    DECIMAL(10,2) NULL AFTER shipping_option;
