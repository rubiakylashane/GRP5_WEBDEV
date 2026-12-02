-- Run this ONCE on a database that already has data (a fresh import of schema.sql does NOT need it).
-- Product statuses are now: AVAILABLE, DRAFT, SOLD and DELETED (DELETED items can be restored).
--   ARCHIVED -> DRAFT    (still hidden from the shop, nothing is lost)
--   REMOVED  -> DELETED  (shows in the Deleted list, where it can be restored)
USE g5_ukyuky;  -- remove this line on hosts that don't allow USE

UPDATE products SET status = 'DRAFT'   WHERE status = 'ARCHIVED';
UPDATE products SET status = 'DELETED' WHERE status = 'REMOVED';
