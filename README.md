# Ukay Ukay - PHP + MySQL

E-commerce (buyers, sellers, admin) for the PHP Web Development group project.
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
  routes/               <- auth.php, catalog.php, shop.php, seller.php, admin.php
database/
  schema.sql            <- tables (import first)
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
| Role   | Email                  | Password      |
|--------|------------------------|---------------|
| Admin  | admin@ukayukay.test    | Admin@12345   |
| Buyer  | buyer@ukayukay.test    | Buyer@12345   |
| Seller | seller@ukayukay.test   | Seller@12345  |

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
- New registrations are always `buyer`. A buyer becomes `seller` only after an admin approves their seller request.

## API summary
| Area | Endpoints |
|------|-----------|
| Auth / profile | `POST /api/auth/register`, `POST /api/auth/login`, `GET/PUT /api/profile/{id}`, `POST /api/profile/{id}/discount` |
| Addresses / notifications | `GET/POST /api/addresses/user/{id}`, `PUT/DELETE /api/addresses/{id}`, `GET /api/notifications/user/{id}`, `PUT /api/notifications/{id}/read` |
| Products | `GET /api/products?category=&q=`, `GET /api/products/{id}`, `GET /api/products/seller/{id}`, `POST /api/products/seller/{id}`, `PUT/DELETE /api/products/{id}`, `PUT /api/products/{id}/image` |
| Cart / orders | `GET /api/cart/user/{id}`, `POST /api/cart/add`, `DELETE /api/cart/{id}`, `POST /api/orders/checkout/{id}`, `GET /api/orders/customer/{id}`, `GET /api/orders/{id}/items`, `PUT /api/orders/{id}/cancel`, `PUT /api/orders/{id}/status`, `GET /api/shipments/order/{id}` |
| Reviews / shops | `POST /api/reviews`, `GET /api/reviews/product/{id}`, `GET /api/shops/seller/{id}` |
| Seller verification | `POST /api/seller/documents`, `GET /api/seller/documents`, `POST /api/seller/request`, `GET /api/seller/requests` |
| Admin (admin only) | `GET /api/admin/stats`, `requests`, `PUT requests/{id}/decide`, `users`, `PUT users/{id}/status \| shadow-ban \| discount-status`, `PUT products/{id}/moderate`, `GET orders`, `GET audit-logs` |

## Database tables
`users`, `seller_requests`, `seller_documents`, `products`, `cart_items`, `addresses`, `orders`, `order_items`,
`shipments`, `reviews`, `notifications`, `audit_logs` - see comments in `database/schema.sql`.

```mermaid
erDiagram
    users ||--o{ seller_requests : submits
    users ||--o{ seller_documents : uploads
    seller_requests ||--o{ seller_documents : has
    users ||--o{ products : sells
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
```
