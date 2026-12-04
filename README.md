# Uky Uky
### Online Thrift Store and E-commerce Management System

Uky Uky is a web-based online marketplace for buying and selling pre-loved clothing and fashion items. Customers can discover available products, manage their shopping cart, place orders, use available vouchers, and track their purchases. Administrators manage the store through a separate admin portal, including products, categories, orders, customers, vouchers, reviews, messages, and sales information.

## Main Features

### Customer Features
- Browse the homepage and discover products by category or search.
- View product details, images, availability, and customer reviews.
- Create an account (validated email, username and strong password), log in, and reset a forgotten password with a 6-digit code sent by email.
- Add products to the shopping cart and proceed to checkout.
- Apply available vouchers during checkout.
- Select Standard or Express shipping during checkout.
- View purchases and order status, and cancel eligible orders.
- Submit product reviews for eligible delivered purchases, edit reviews within the allowed period, and report other reviews.
- Send messages through the Contact Us page and view administrator replies.
- Receive account, order, and message notifications.

### Administrator Features
- View dashboard summaries and sales analytics.
- Add, edit, hide, restore, and manage product listings.
- Manage product categories and user records.
- View and update order statuses and process eligible cancellations.
- Create and manage vouchers.
- Review, moderate, restore, or delete customer reviews.
- Read and reply to customer contact messages.
- Review audit logs of administrative actions.

## Technology Stack

| Layer | Technologies |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP 8+ |
| Database | MySQL (or compatible MariaDB) |
| Database access | PHP PDO with the MySQL driver (`pdo_mysql`) |
| API | PHP REST-style endpoints under `/api/` |
| Authentication | Password hashing with PHP `password_hash()` / `password_verify()`, JWT (HS256) |
| Local development | XAMPP or PHP built-in development server |
| Email | SMTP (for example Gmail with an App Password), no extra libraries |
| External frontend libraries | Font Awesome and Google Fonts (loaded from their CDNs) |

## Project File Structure

```text
webdev/
├── database/
│   └── schema.sql                 # Database creation, tables, categories, and optional demo data
│
├── includes/                      # Server-side files; keep outside the public web root
│   ├── config.php                 # Application and database configuration
│   ├── config.local.php.example   # Example local/hosting configuration
│   ├── db.php                     # PDO database connection
│   ├── helpers.php                # Shared backend and utility functions
│   ├── mailer.php                 # Sends email (SMTP or PHP mail) for password resets
│   ├── admin_layout.php           # Shared administrator navigation and layout
│   ├── .htaccess                  # Blocks direct web access to this folder
│   └── routes/
│       ├── auth.php               # Registration, login, profile, and authentication
│       ├── catalog.php            # Products, categories, and reviews
│       ├── shop.php               # Cart, checkout, orders, and shipping
│       ├── vouchers.php            # Voucher operations
│       ├── contact.php            # Contact messages and replies
│       └── admin.php              # Administrator operations
│
├── public/                        # Web document root
│   ├── index.php                  # Customer homepage
│   ├── discoverypage.php          # Product discovery and browsing
│   ├── ItemDescription.php        # Product details
│   ├── REGISTRATION.php           # Customer registration
│   ├── login.php                  # Login
│   ├── forgotpassword.php         # Password reset request
│   ├── resetpassword.php          # Set a new password
│   ├── shoppingcart.php           # Shopping cart
│   ├── checkout.php               # Checkout
│   ├── ordermanagement.php        # Customer purchases and order history
│   ├── productreview.php          # Customer product review form
│   ├── contact.php                # Customer contact page
│   ├── faqs.php                   # Frequently asked questions
│   ├── admin.php                  # Administrator dashboard
│   ├── adminproducts.php          # Product management
│   ├── addproduct.php             # Add a product
│   ├── editproduct.php            # Edit a product
│   ├── admincategories.php        # Category management
│   ├── adminorders.php            # Order management
│   ├── admincustomers.php         # User records
│   ├── adminvouchers.php          # Voucher management
│   ├── adminreviews.php           # Review moderation
│   ├── adminmessages.php          # Customer message inbox
│   ├── adminauditlogs.php         # Administrative audit logs
│   ├── revenue.php                # Analytics and revenue
│   ├── api/
│   │   └── index.php              # API entry point
│   ├── css/                       # Page stylesheets and shared styles
│   ├── js/                        # Frontend scripts and shared behavior
│   ├── images/                    # Logo and product/site images
│   ├── uploads/                   # Uploaded files; PHP execution is blocked
│   ├── .htaccess                  # Apache rewrite and access rules
│   └── router.php                 # Router for PHP's built-in development server
│
└── README.md
```

## Requirements

- PHP 8.0 or later (XAMPP includes it).
- MySQL 5.7 or later, or MariaDB 10.3 or later.
- PHP extensions `pdo` and `pdo_mysql` enabled.
- A modern web browser.
- Internet access (for the Font Awesome / Google Fonts CDNs and for sending email).

## Running the System Locally (step by step)

1. **Start MySQL.** Open the XAMPP Control Panel and start **MySQL** (and **Apache** if you want phpMyAdmin).
2. **Import the database.** Open `http://localhost/phpmyadmin`. With **no database selected**, click **Import**, choose `database/schema.sql` and click **Import**. The script creates the `g5_ukyuky` database, all 17 tables, the default categories and the demo accounts and products.
3. **Create your local configuration.** In the `includes/` folder, create a file named `config.local.php` (it is git-ignored, so it is never committed):

   ```php
   <?php
   define('DB_HOST', '127.0.0.1');
   define('DB_PORT', '3306');
   define('DB_NAME', 'g5_ukyuky');
   define('DB_USER', 'root');
   define('DB_PASS', '');                    // XAMPP's default root password is empty
   define('JWT_SECRET', 'any-long-random-string');
   ```

   `includes/config.local.php.example` shows every available setting.
4. **Start the website.** Open a terminal in the project folder (the one that contains `public/`, `includes/` and `database/`) and run:

   ```bash
   C:\xampp\php\php.exe -S localhost:8000 -t public public/router.php
   ```

   (If `php` is on your PATH you can use `php -S localhost:8000 -t public public/router.php`.) Keep this terminal open while you use the site.
5. **Open the system.** Visit `http://localhost:8000`.

Stop the server with `Ctrl + C`. If MySQL does not start, or you see database errors, check that MySQL is running in XAMPP.

## Default Demo Accounts

| Role | Email | Username | Password |
|---|---|---|---|
| Administrator | `admin@ukayukay.test` | `admin` | `Admin@12345` |
| Customer | `buyer@ukayukay.test` | `demobuyer` | `Buyer@12345` |

Either the email or the username can be used to log in. The customer account cannot open the administrator pages. These are demonstration accounts only: change or remove them on a real site.

## Account Rules

- **Email:** must be a real-looking address; throwaway/disposable email providers are rejected.
- **Username:** 4-20 characters; lowercase letters, numbers, `.` and `_`; starts with a letter and ends with a letter or number; no two `.`/`_` in a row.
- **Password:** 8-72 characters with uppercase, lowercase, a number and a symbol; no spaces; not a common password; cannot contain the username or the email name.
- Passwords are stored only as hashes (`password_hash`). All database queries use prepared statements.

## Forgot Password (email setup)

The reset works with a 6-digit code that expires in 5 minutes. A wrong code is locked after 5 attempts, and only a hash of the code is stored in the database.

1. The customer enters their email or username on **Forgot password**.
2. The system emails a 6-digit code.
3. The customer types the code on the same page, then chooses a new password.

To send real email, create a dedicated Gmail account for the shop (do not use a personal account), turn on 2-Step Verification, and create an **App Password** at `myaccount.google.com/apppasswords`. Then add this to `includes/config.local.php`:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', '587');
define('SMTP_SECURE', 'tls');
define('SMTP_USER', 'your-shop-gmail@gmail.com');
define('SMTP_PASS', 'your-16-letter-app-password');
define('MAIL_FROM', 'your-shop-gmail@gmail.com');   // must match SMTP_USER for Gmail
define('APP_URL', 'https://your-site-address');     // on the hosted site; the logo in the email loads from here
```

Restart the server after changing the file. If an email is not sent, the reason is written to the server's error log on a line starting with `[ukay-mail]`. For a demo without email, `define('RESET_SHOW_LINK', true);` shows the code on the page (testing only).

Free hosts such as InfinityFree block PHP `mail()` and most SMTP ports; they allow SMTP on port 587, which is why the settings above use it.

## Payments

Payment is simulated for this school project. Cash on Delivery places the order directly. GCash and card details are validated, and only a masked summary (for example `Visa ending 4242`) is saved; the full card number and CVV are never sent to the server. No real money is charged.

## Database Tables (17)

| Table | Purpose |
|---|---|
| `users` | Customer and administrator accounts (hashed passwords, role, active/suspended) |
| `password_resets` | Hashed 6-digit reset codes with expiry and attempt count |
| `addresses` | Saved shipping addresses of customers |
| `categories` | Product categories managed by the admin |
| `products` | Items for sale (price, stock, size, condition, status, image) |
| `product_extra_categories` | Additional categories for a product |
| `cart_items` | Items in each customer's shopping cart |
| `orders` | Orders placed by customers (status, total, shipping, payment summary, voucher) |
| `order_items` | Line items of each order with the price at purchase time |
| `shipments` | Delivery tracking, one per order |
| `reviews` | Product reviews from verified buyers, with moderation status |
| `review_reports` | Reports of inappropriate reviews |
| `vouchers` | Discount codes created by the admin |
| `voucher_redemptions` | Which order used which voucher |
| `notifications` | In-app notifications for customers and admins |
| `contact_messages` | Messages from the Contact page and the admin's replies |
| `audit_logs` | Record of administrator and customer actions |

## Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ addresses : has
    users ||--o{ password_resets : requests
    users ||--o{ cart_items : has
    users ||--o{ orders : places
    users ||--o{ reviews : writes
    users ||--o{ review_reports : files
    users ||--o{ notifications : receives
    users ||--o{ audit_logs : performs
    users ||--o{ contact_messages : sends
    users ||--o{ voucher_redemptions : uses
    products ||--o{ cart_items : "is in"
    products ||--o{ order_items : "is sold as"
    products ||--o{ reviews : receives
    products ||--o{ product_extra_categories : "also in"
    orders ||--|{ order_items : contains
    orders ||--o| shipments : "is tracked by"
    orders ||--o{ voucher_redemptions : applies
    orders ||--o{ reviews : "verifies"
    vouchers ||--o{ voucher_redemptions : "is redeemed in"
    reviews ||--o{ review_reports : "is reported by"
```

`products.category` stores the category name from `categories` (no foreign key), so renaming a category also renames it on its products.

## Configuration Notes

- Database settings can be set in `includes/config.local.php` or through environment variables: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
- Set a unique, strong `JWT_SECRET` before deployment. Do not use the development placeholder secret on a public server.
- `CONTACT_EMAIL` sets the public support email address.
- **Never commit `config.local.php`** (database password, JWT secret, email App Password). Keep `config.local.php.example` free of real values.

## Important Database Warning

`database/schema.sql` is the project's complete database setup file. It drops and recreates the application's tables before rebuilding them. **Importing it again will erase existing application data.** Export or back up the database before importing the file into a database that already contains records.
