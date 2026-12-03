# Ukay Ukay - PHP + MySQL

E-commerce (customers and admin) for the PHP Web Development group project.
The old Spring Boot backend has been replaced by a PHP REST API + MySQL. The HTML/CSS/JS frontend is unchanged
(it still calls `/api/...`), so every page works the same way.

## Folder layout
```
public/                 <- web root (pages, css, js, images)
  admin*.php, revenue.php, addproduct.php, editproduct.php  <- admin pages (adminproducts.php = everything about items, admincategories.php = manage categories;
                                                                  the old inventorymanagement.php just redirects to Categories)
  css/admin-shell.css, js/admin-shell.js   <- shared sidebar/top bar for every admin page
Login is shared: guests see the homepage (index.php); admins and customers use the same login popup. Admins land on admin.php; logging out (admin or customer) returns to the homepage.
  api/index.php         <- API entry point (all /api/* requests)
  router.php            <- only for `php -S` (local dev)
  .htaccess             <- Apache rewrite rules
  uploads/, images/uploaded/   <- user uploads (PHP execution blocked)
includes/               <- NOT public: config, DB, auth helpers
  admin_layout.php      <- shared admin top bar + sidebar (edit admin_nav_items() to change the menu)
  routes/               <- auth.php, catalog.php, shop.php, admin.php
database/
  schema.sql            <- the one complete schema: all tables + default categories (import first)
  seed.sql              <- demo data + demo accounts
  simplify_product_statuses.sql  <- only for databases that already have products (see "Updating a database")
  add_shipping_columns.sql  <- only for databases created before shipping options (see "Updating a database")
```

## Run locally

### Option A - XAMPP (recommended)
1. Install XAMPP, start **Apache** and **MySQL**.
2. Open http://localhost/phpmyadmin -> **Import** -> choose `database/schema.sql`, then `database/seed.sql`.
3. Copy the *contents* of `public/` into `C:\xampp\htdocs\` and the `includes/` folder into `C:\xampp\` so it sits one level above `htdocs`
   (pages load `../includes/config.php`). The site must be at the domain root: `http://localhost/` (paths like `/css/...` are absolute).
4. Open http://localhost/ (XAMPP's default MySQL user is `root` with an empty password, which matches the defaults in `includes/config.php`).

### Option B - PHP built-in server
Needs PHP 8+ with `pdo_mysql` enabled, and a running MySQL with the schema imported:
```
php -S localhost:8000 -t public public/router.php
```
Open http://localhost:8000. Override settings with env vars if needed:
`DB_HOST DB_PORT DB_NAME DB_USER DB_PASS JWT_SECRET APP_DEBUG=1`

## Demo accounts (from seed.sql)
| Role     | Email                  | Password      |
|----------|------------------------|---------------|
| Admin    | admin@ukayukay.test    | Admin@12345   |
| Customer | buyer@ukayukay.test  | Buyer@12345   | (cannot log in to the admin portal)

## Deploy (InfinityFree or similar)
1. Create the MySQL database in the host's control panel, then import `schema.sql` (remove the first two lines
   `CREATE DATABASE` / `USE` if the host doesn't allow them) and `seed.sql` (remove its `USE` line) via phpMyAdmin.
2. Upload the contents of `public/` into `htdocs/` and the `includes/` folder next to it (one level above `htdocs`).
   If your host only gives you `htdocs`, upload `includes/` inside it - `includes/.htaccess` blocks web access to it.
3. Copy `includes/config.local.php.example` -> `includes/config.local.php` and fill in the host's DB credentials and a
   **new random JWT_SECRET**.
4. Make sure `public/uploads/` and `public/images/uploaded/` are writable (chmod 755/775).

## How auth works
- Passwords are stored with `password_hash()` (bcrypt). Old Spring Boot bcrypt hashes also verify with `password_verify()`.
- `POST /api/auth/login` returns a signed JWT (HS256, 8 h). The frontend keeps it in `sessionStorage` and sends it as
  `Authorization: Bearer ...`; logout clears it.
- Every protected endpoint re-checks the user in the database on each request, so suspending an account takes effect immediately.
- There are only two roles: **customer** (stored as `buyer`) and **admin**. New registrations are always customers; admin accounts are created directly in the database.
- The store catalog is run by the admin: only admins can add, edit, hide or delete products and move orders through PACKED / SHIPPED / DELIVERED.

## Contact page
- `/contact.php` is open to everyone. **Guests** fill in name + email; **logged-in customers** have their name/email filled from their account and see their past messages with admin replies; **admins** see an inbox shortcut instead of the form.
- Admins read and reply at `/adminmessages.php` (also linked from the admin top bar and dashboard, with a "New Messages" counter). A reply to a registered customer also creates a notification; for guests use the "Also email" button (the site has no mail server).
- Set the public support email with the `CONTACT_EMAIL` env var or in `includes/config.local.php`.

## Notifications
- A bell icon with an unread badge sits in every customer and admin header (`public/js/notifications.js`). It refreshes every 30 s, shows a toast when something new arrives, and clicking an item marks it read and opens the related page. Guests don't see it.
- Customers are notified when: they register (welcome), an order is placed / changes status / is cancelled, an admin replies to their contact message, their PWD/Senior discount ID is approved or rejected.
- Admins are notified when: a new order arrives, a customer cancels an order, a new contact message arrives, a customer submits a discount ID to review.
- Server helpers: `notify($userId, $title, $message, $orderId)` and `notify_admins($title, $message, $orderId)` in `includes/helpers.php`. No database change is needed (uses the existing `notifications` table).

## Shipping options
- Checkout offers **Standard** (₱49) and **Express** (₱99). The fee is decided on the server (`SHIPPING_RATES` in `includes/routes/shop.php`), added to the order total, and saved on the order as `shipping_option` and `shipping_fee`. The checkout page only displays it.
- `POST /api/orders/checkout/{id}` now requires `shippingOption` (`standard` or `express`); anything else returns 400.
- `totalAmount` on an order already includes the shipping fee, so the revenue figures on the admin pages include shipping too.
- Orders placed before this feature have `NULL` shipping columns and keep their original total.

## Product statuses and deleting
- Statuses: **Available** (on sale), **Draft** (hidden from the shop), **Sold** and **Deleted**. The Products list only *shows* the status; it changes with the buttons below or on the Edit page.
- **Hide** takes an available item off the shop (Draft). **Restore** on a hidden item puts it back on sale.
- **Delete** moves an item to **Deleted** instead of erasing it. Pick *Deleted* in the status filter to see them; **Restore** there brings the item back as Available (or Sold if it has no stock left).
- **Sold lock:** a Sold item cannot be made Available or Draft (Hide, Edit page or API) while an order that is not cancelled still holds it. Cancelling that order puts the item back in stock and on sale automatically. A Sold item no order holds (marked Sold by hand) can still be changed.
- **Delete permanently** (only inside the Deleted list) erases the row for good. It is refused for products that appear in past orders, so order history never breaks.
- Deleted items do not count in the totals, category counts or analytics, and customers never see them.

## API summary
| Area | Endpoints |
|------|-----------|
| Auth / profile | `POST /api/auth/register`, `POST /api/auth/login`, `GET/PUT /api/profile/{id}`, `POST /api/profile/{id}/discount` |
| Addresses / notifications | `GET/POST /api/addresses/user/{id}`, `PUT/DELETE /api/addresses/{id}`, `GET /api/notifications/user/{id}`, `PUT /api/notifications/{id}/read` |
| Categories (admin) | `GET /api/admin/categories` (with item counts), `POST /api/admin/categories`, `PUT /api/admin/categories/{id}` (rename, also renames its products), `DELETE /api/admin/categories/{id}` (only when empty) |
| Products | `GET /api/products?category=&q=`, `GET /api/products/{id}`, `GET /api/products/admin` (admin), `POST /api/admin/products` (admin), `PUT/DELETE /api/products/{id}` (admin), `PUT /api/products/{id}/image` (admin) |
| Cart / orders | `GET /api/cart/user/{id}`, `POST /api/cart/add`, `DELETE /api/cart/{id}`, `POST /api/orders/checkout/{id}`, `GET /api/orders/customer/{id}`, `GET /api/orders/{id}/items`, `PUT /api/orders/{id}/cancel` (customer), `PUT /api/orders/{id}/status` (admin), `GET /api/shipments/order/{id}` |
| Reviews | `POST /api/reviews`, `GET /api/reviews/product/{id}` |
| Notifications | `GET /api/notifications/user/{id}`, `GET /api/notifications/unread-count`, `PUT /api/notifications/{id}/read`, `PUT /api/notifications/read-all`, `DELETE /api/notifications/{id}`, `DELETE /api/notifications` (clear all) |
| Contact | `POST /api/contact` (guest or logged in), `GET /api/contact/user/{id}` (own messages + replies) |
| Admin (admin only) | `GET /api/admin/stats`, `users`, `PUT users/{id}/status \| discount-status`, `POST products`, `PUT products/{id}/moderate`, `GET orders`, `GET audit-logs`, `GET messages`, `PUT messages/{id}/status`, `POST messages/{id}/reply`, `DELETE messages/{id}` |

## Database tables
`users`, `categories`, `products`, `cart_items`, `addresses`, `orders`, `order_items`,
`shipments`, `reviews`, `notifications`, `audit_logs`, `contact_messages` - see comments in `database/schema.sql`.
`products.category` stores the category name; the Add/Edit Product forms only accept names that exist in `categories`.

```mermaid
erDiagram
    users ||--o{ cart_items : has
    products ||--o{ cart_items : in
    users ||--o{ addresses : saves
    users ||--o{ orders : places
    orders ||--|{ order_items : contains
    products ||--o{ order_items : sold_as
    orders ||--o| shipments : tracked_by
    users ||--o{ reviews : writes
    products ||--o{ reviews : receives
    users ||--o{ notifications : receives
    users ||--o{ audit_logs : "admin actions"
    users |o--o{ contact_messages : sends
    categories ||--o{ products : "groups (by name)"
```

## Updating a database that already has data
`schema.sql` is for fresh installs only (it drops every table). **Usernames:** if your live database has no `users.username` column yet, run `database/add_username.sql` once BEFORE using this version of the code (registration, login and profile need the column). Existing users get a username from the start of their email (made unique automatically) and can change it in Edit Profile.

**Forgot password:** run `database/add_password_resets.sql` once. Reset links are sent with PHP `mail()` (From = `MAIL_FROM`) and expire after 1 hour. Set `APP_URL` on your hosting so the link points to your real site. If the server cannot send email (XAMPP, many free hosts), set `RESET_SHOW_LINK=1` (env var, or `define('RESET_SHOW_LINK', true);` in `includes/config.local.php`) and the reset link is shown on the Forgot Password page instead - for demos only. A failed email also writes the link to the PHP error log.

If your live database was created before the Categories page
existed, run just these statements in phpMyAdmin instead of re-importing, so nothing is lost:
```sql
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(50) NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_category_name (name)
) ENGINE=InnoDB;
INSERT IGNORE INTO categories (name) VALUES ('Tops'), ('Bottoms'), ('Outerwear'), ('Bags'), ('Accessories'), ('Shirts');
INSERT IGNORE INTO categories (name) SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category <> '';
```

If your live database was created before shipping options existed, run `database/add_shipping_columns.sql` (or just this statement):
```sql
ALTER TABLE orders
    ADD COLUMN shipping_option VARCHAR(20)   NULL AFTER payment_method,
    ADD COLUMN shipping_fee    DECIMAL(10,2) NULL AFTER shipping_option;
```
Without these columns, placing an order fails.

If your database already has data, run `database/simplify_product_statuses.sql` once (ARCHIVED becomes DRAFT, REMOVED becomes DELETED):
```sql
UPDATE products SET status = 'DRAFT'   WHERE status = 'ARCHIVED';
UPDATE products SET status = 'DELETED' WHERE status = 'REMOVED';
```
