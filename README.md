# Ukay Ukay - PHP + MySQL

E-commerce (customers and admin) for the PHP Web Development group project.
The old Spring Boot backend has been replaced by a PHP REST API + MySQL. The HTML/CSS/JS frontend is unchanged
(it still calls `/api/...`), so every page works the same way.

## Folder layout
```
public/                 <- web root (pages, css, js, images)
  api/index.php         <- API entry point (all /api/* requests)
  router.php            <- only for `php -S` (local dev)
  .htaccess             <- Apache rewrite rules
  uploads/, images/uploaded/   <- user uploads (PHP execution blocked)
includes/               <- NOT public: config, DB, auth helpers
  routes/               <- auth.php, catalog.php, shop.php, admin.php
database/
  schema.sql            <- tables (import first)
  contact_messages.sql  <- ONLY for databases that already exist: adds the Contact page table without dropping data
  seed.sql              <- demo data + demo accounts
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
| Customer | buyer@ukayukay.test  | Buyer@12345   |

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
- Existing database? Import `database/contact_messages.sql` (importing `schema.sql` again would wipe your data).

## Notifications
- A bell icon with an unread badge sits in every customer and admin header (`public/js/notifications.js`). It refreshes every 30 s, shows a toast when something new arrives, and clicking an item marks it read and opens the related page. Guests don't see it.
- Customers are notified when: they register (welcome), an order is placed / changes status / is cancelled, an admin replies to their contact message, their PWD/Senior discount ID is approved or rejected.
- Admins are notified when: a new order arrives, a customer cancels an order, a new contact message arrives, a customer submits a discount ID to review.
- Server helpers: `notify($userId, $title, $message, $orderId)` and `notify_admins($title, $message, $orderId)` in `includes/helpers.php`. No database change is needed (uses the existing `notifications` table).

## API summary
| Area | Endpoints |
|------|-----------|
| Auth / profile | `POST /api/auth/register`, `POST /api/auth/login`, `GET/PUT /api/profile/{id}`, `POST /api/profile/{id}/discount` |
| Addresses / notifications | `GET/POST /api/addresses/user/{id}`, `PUT/DELETE /api/addresses/{id}`, `GET /api/notifications/user/{id}`, `PUT /api/notifications/{id}/read` |
| Products | `GET /api/products?category=&q=`, `GET /api/products/{id}`, `GET /api/products/admin` (admin), `POST /api/admin/products` (admin), `PUT/DELETE /api/products/{id}` (admin), `PUT /api/products/{id}/image` (admin) |
| Cart / orders | `GET /api/cart/user/{id}`, `POST /api/cart/add`, `DELETE /api/cart/{id}`, `POST /api/orders/checkout/{id}`, `GET /api/orders/customer/{id}`, `GET /api/orders/{id}/items`, `PUT /api/orders/{id}/cancel` (customer), `PUT /api/orders/{id}/status` (admin), `GET /api/shipments/order/{id}` |
| Reviews | `POST /api/reviews`, `GET /api/reviews/product/{id}` |
| Notifications | `GET /api/notifications/user/{id}`, `GET /api/notifications/unread-count`, `PUT /api/notifications/{id}/read`, `PUT /api/notifications/read-all`, `DELETE /api/notifications/{id}`, `DELETE /api/notifications` (clear all) |
| Contact | `POST /api/contact` (guest or logged in), `GET /api/contact/user/{id}` (own messages + replies) |
| Admin (admin only) | `GET /api/admin/stats`, `users`, `PUT users/{id}/status \| discount-status`, `POST products`, `PUT products/{id}/moderate`, `GET orders`, `GET audit-logs`, `GET messages`, `PUT messages/{id}/status`, `POST messages/{id}/reply`, `DELETE messages/{id}` |

## Database tables
`users`, `products`, `cart_items`, `addresses`, `orders`, `order_items`,
`shipments`, `reviews`, `notifications`, `audit_logs`, `contact_messages` - see comments in `database/schema.sql`.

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
```