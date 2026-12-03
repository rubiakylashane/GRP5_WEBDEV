-- One-time update for databases created BEFORE reviewers could choose to show or hide their username.
-- Run in phpMyAdmin (SQL tab) ONCE (a second run says "duplicate column").
-- Existing reviews become "hidden" (masked username), which is the privacy-safe default.
-- (A fresh install already has this column: database/schema.sql creates it.)

ALTER TABLE reviews
    ADD COLUMN show_username TINYINT(1) NOT NULL DEFAULT 0 AFTER comment;
