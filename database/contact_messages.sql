-- Run this ONLY if your database already exists (schema.sql drops and recreates every table).
-- It adds the contact page table without touching existing data.
USE g5_ukyuky;  -- remove this line on hosts that don't allow USE

CREATE TABLE IF NOT EXISTS contact_messages (
    message_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NULL,
    sender_name  VARCHAR(150) NOT NULL,
    sender_email VARCHAR(150) NOT NULL,
    topic        VARCHAR(30)  NOT NULL DEFAULT 'General',
    subject      VARCHAR(150) NOT NULL,
    message      TEXT NOT NULL,
    status       VARCHAR(20)  NOT NULL DEFAULT 'NEW',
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
