

# Uky Uky
### Online Thrift Store and E-commerce Management System

Uky Uky is a web-based online marketplace for buying and selling pre-loved clothing and fashion items. Customers can discover available products, manage their shopping cart, place orders, use available vouchers, and track their purchases. Administrators manage the store through a separate admin portal, including products, categories, orders, customers, vouchers, reviews, messages, and sales information.

## Main Features

### Customer Features
- Browse the homepage and discover products by category or search.
- View product details, images, availability, and customer reviews.
- Create an account, log in, and reset a forgotten password using a 6-digit code sent by email.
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
| Database Access | PHP PDO with the MySQL driver (`pdo_mysql`) |
| API | PHP REST-style endpoints under `/api/` |
| Authentication | PHP password hashing (`password_hash()` / `password_verify()`), JWT (HS256) |
| Local Development | XAMPP or PHP built-in development server |
| Email | Gmail API (preferred), SMTP, and PHP `mail()` fallback |
| External Frontend Libraries | Font Awesome and Google Fonts (loaded from their CDNs) |

## Project File Structure

```text
Uky Uky/
├── database/
│   ├── schema.sql                 # Database creation, tables, categories, and optional demo data
│   ├── schema-hosting.sql         # Hosting version of the database schema
│   ├── demo-products-hosting.sql  # Demo product data for hosting
│   └── fix-live-products.sql      # Product cleanup for the live website
│
├── includes/                      # Server-side files
│   ├── config.php                 # Application and database configuration
│   ├── config.local.php.example   # Example local/hosting configuration
│   ├── db.php                     # PDO database connection
│   ├── helpers.php                # Shared backend and utility functions
│   ├── mailer.php                 # Gmail API, SMTP, and PHP mail() email handling
│   ├── admin_layout.php           # Shared administrator navigation and layout
│   ├── .htaccess                  # Blocks direct web access to this folder
│   └── routes/
│       ├── auth.php               # Registration, login, profile, and authentication
│       ├── catalog.php            # Products, categories, and reviews
│       ├── shop.php               # Cart, checkout, orders, and shipping
│       ├── vouchers.php           # Voucher operations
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
│   ├── inventorymanagement.php    # Category management redirect
│   ├── adminorders.php            # Order management
│   ├── admincustomers.php         # Customer management
│   ├── adminvouchers.php          # Voucher management
│   ├── adminreviews.php           # Review moderation
│   ├── adminuser.php              # Administrator redirect page
│   ├── adminmessages.php           # Customer message inbox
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

- PHP 8.0 or later.
- MySQL 5.7 or later, or MariaDB 10.3 or later.
- PHP extensions `pdo` and `pdo_mysql` enabled.
- A modern web browser.
- Internet access for Font Awesome, Google Fonts, and email services.

## Running the System Locally (Step by Step)

The setup is the same in both options: (1) start the database, (2) import `database/schema.sql`, (3) check the configuration, and (4) start the website.

### Step 1: Import the Database

Open `http://localhost/phpmyadmin` or any MySQL client. Choose **Import**, select `database/schema.sql`, and run it.

The script creates the `g5_ukyuky` database, all 17 tables, the default categories, and optional demo data.

The import is safe to run more than once. It does not drop or empty existing tables. Tables are created only if they do not exist, and the default categories, demo accounts, and demo products are added only when their corresponding tables are empty.

To start completely fresh, drop the `g5_ukyuky` database yourself and import the schema again.

### Step 2: Choose How to Run the Website

#### Option A: XAMPP

1. **Install and start XAMPP.** Open the XAMPP Control Panel and start **Apache** and **MySQL**.
2. **Place the project files.** Copy the contents of the project's `public/` folder into:

   ```text
   C:\xampp\htdocs\
   ```

   Copy the project's `includes/` folder to:

   ```text
   C:\xampp\includes\
   ```

   The `includes` folder must be beside `htdocs`, not inside the public web root, because the PHP pages load it using `../includes/`.
3. **Import the database.** Follow Step 1 above and import `database/schema.sql`.
4. **Check the configuration.** See the Configuration section below. The default settings work for a standard XAMPP installation. You only need `config.local.php` if your database settings differ.
5. **Open the system.** Visit:

   ```text
   http://localhost/
   ```

#### Option B: PHP Built-in Development Server

This option runs the project from its existing folder structure without copying files into `htdocs`.

1. Install PHP 8+ and MySQL or MariaDB.
2. Ensure that PHP has the `pdo` and `pdo_mysql` extensions enabled.
3. Start the MySQL or MariaDB service.
4. Import `database/schema.sql` using phpMyAdmin or another MySQL client.
5. Check the database configuration as explained in the Configuration section.
6. Open a terminal in the project folder, where the `public/`, `includes/`, and `database/` folders are located.
7. Start the development server using:

   ```bash
   php -S 127.0.0.1:8000 -t public public/router.php
   ```

8. Open your browser and visit:

   ```text
   http://127.0.0.1:8000
   ```

To stop the server, press `Ctrl + C` in the terminal.

## Configuration

Default settings are in `includes/config.php`. They use:

| Setting | Default Value |
|---|---|
| Host | `127.0.0.1` |
| Port | `3306` |
| Database | `g5_ukyuky` |
| Username | `root` |
| Password | Empty |

To change the settings, copy `includes/config.local.php.example` to `includes/config.local.php` and edit the required values.

This file is read on every request, so no restart is needed. It is excluded from Git, so do not commit it or any production credentials. Each setting can also be provided as an environment variable.

| Setting | Purpose |
|---|---|
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | Database connection settings. |
| `JWT_SECRET` | Secret used to sign login tokens. Set a unique, strong value before deployment. Never use the development placeholder on a public server. |
| `APP_URL` | Public website address, recommended for hosting and email links. |
| `CONTACT_EMAIL` | Public support email address shown on the Contact page. |
| `MAIL_FROM` | Sender email address used for outgoing emails. |
| `GMAIL_CLIENT_ID`, `GMAIL_CLIENT_SECRET`, `GMAIL_REFRESH_TOKEN` | Gmail API credentials for sending emails. |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_SECURE`, `SMTP_USER`, `SMTP_PASS` | SMTP settings used when Gmail API is not configured or available. |
| `RESET_SHOW_LINK` | Allows the reset code to be displayed on the page for local testing. Keep disabled on a live website. |
| `EMAIL_DNS_CHECK` | Enables email-domain checking during registration. |

## Forgot Password (Email Setup)

The password reset feature uses a 6-digit code sent to the customer's registered email address.

- The reset code expires after **5 minutes**.
- The customer has up to **5 incorrect attempts** for a code.
- After the code is accepted, the customer has **10 minutes** to enter a new password.
- Each account can request up to **5 reset codes per hour**.
- Only a hash of the reset code is stored in the database.
- Customers must enter their registered email address; usernames are not accepted for password recovery.

To send real emails, configure the Gmail API or SMTP settings in `includes/config.local.php`. Gmail API is preferred, especially on hosting services that restrict outgoing SMTP connections.

### Gmail API Setup

Add the following settings to `includes/config.local.php` using your Gmail API credentials:

```php
define('GMAIL_CLIENT_ID', 'your-client-id');
define('GMAIL_CLIENT_SECRET', 'your-client-secret');
define('GMAIL_REFRESH_TOKEN', 'your-refresh-token');
define('MAIL_FROM', 'your-shop-gmail@gmail.com');
define('APP_URL', 'https://your-site-address');
```

The Gmail API requires a Google Cloud OAuth client and a refresh token with the `gmail.send` permission. PHP cURL support is also required.

### SMTP Setup (Alternative)

You can also use Gmail SMTP with an App Password. Enable 2-Step Verification on the dedicated Gmail account and create an App Password.

Add the following settings to `includes/config.local.php`:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', '587');
define('SMTP_SECURE', 'tls');
define('SMTP_USER', 'your-shop-gmail@gmail.com');
define('SMTP_PASS', 'your-16-letter-app-password');
define('MAIL_FROM', 'your-shop-gmail@gmail.com');
define('APP_URL', 'https://your-site-address');
```

The system attempts email delivery in this order:

1. Gmail API, when the required Gmail API credentials are configured.
2. SMTP, when SMTP credentials are configured.
3. PHP `mail()` as a fallback.

For local demonstrations where email cannot be sent, you can temporarily add:

```php
define('RESET_SHOW_LINK', true);
```

This displays the reset code on the page for testing. Keep this setting disabled on a real website.

## Demo Accounts and First Login

The demo accounts are included in `database/schema.sql` and are created only when the `users` table is empty and the optional demo-data section has not been removed.

| Account Type | Username | Email | Password |
|---|---|---|---|
| Administrator | `admin` | `admin@ukayukay.test` | `Admin@12345` |
| Customer | `demobuyer` | `buyer@ukayukay.test` | `Buyer@12345` |

Either the email address or username can be used to log in.

The administrator account opens the admin portal, while the customer account cannot access administrator pages. These accounts are for demonstration and testing purposes only. Change or remove them before using the system for real transactions.

## System Deployment

The system is deployed using InfinityFree, a hosting service that supports PHP and MySQL. The deployed website can be accessed through a public URL without requiring users to run the project locally.

### Deployment Information

| Deployment Details | Information |
|---|---|
| Hosting Provider | InfinityFree |
| Website Name | Uky Uky |
| Website URL | https://ukyuky.site.je/ |
| Database Name | `if0_43629156_ukyuky` |
| Deployment Date | December 06, 2026 |

The hosting version uses `database/schema-hosting.sql`, which is prepared for the hosting environment. The `includes` folder is placed inside `htdocs` and protected by an `.htaccess` file that blocks direct web access.

The production database credentials and JWT secret must be configured separately in `includes/config.local.php`. This file must not be committed to the repository.

**Deployed Website:** https://ukyuky.site.je/

