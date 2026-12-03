-- One-time update for databases created BEFORE review editing / moderation existed.
-- Run this in phpMyAdmin (SQL tab) on your existing database. Run it ONCE (a second run says "duplicate column").
-- It does NOT delete anything: existing reviews stay published.
-- (A fresh install already has all of this: database/schema.sql creates it.)

ALTER TABLE reviews
    ADD COLUMN status            VARCHAR(12)  NOT NULL DEFAULT 'PUBLISHED' AFTER comment,
    ADD COLUMN moderation_reason VARCHAR(255) NULL AFTER status,
    ADD COLUMN moderated_by      INT          NULL AFTER moderation_reason,
    ADD COLUMN moderated_at      DATETIME     NULL AFTER moderated_by,
    ADD COLUMN edited_at         DATETIME     NULL AFTER created_at,
    ADD INDEX idx_r_product_status (product_id, status),
    ADD INDEX idx_r_status (status);

CREATE TABLE IF NOT EXISTS review_reports (
    report_id  INT AUTO_INCREMENT PRIMARY KEY,
    review_id  INT NOT NULL,
    user_id    INT NOT NULL,
    reason     VARCHAR(30)  NOT NULL,
    details    VARCHAR(255) NULL,
    resolved   TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rr_review FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE,
    CONSTRAINT fk_rr_user   FOREIGN KEY (user_id)   REFERENCES users(user_id)     ON DELETE CASCADE,
    UNIQUE KEY uq_report_user_review (user_id, review_id),
    INDEX idx_rr_review (review_id, resolved)
) ENGINE=InnoDB;
