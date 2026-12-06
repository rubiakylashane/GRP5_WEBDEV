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

The setup is the same in both options: (1) start the database, (2) import `database/schema.sql`, (3) check the configuration, (4) start the website.

### Step 1: Import the database

Both options use the same database file. Open `http://localhost/phpmyadmin` (or any MySQL client), choose **Import**, select `database/schema.sql`, and run it. The script creates the `g5_ukyuky` database, all 17 tables, the default categories, and optional demo data.

The import is safe to run more than once: it never drops or empties a table. Tables are created only if they do not exist, and the default categories, demo accounts, and demo products are added only while their tables are still empty, so existing data is kept. To start completely fresh, drop the `g5_ukyuky` database yourself and import again.

### Step 2: Choose how to run the website

#### Option A: XAMPP

1. **Install and start XAMPP.** Open the XAMPP Control Panel and start **Apache** and **MySQL**.
2. **Place the project files.** Copy the contents of the project's `public/` folder into `C:\xampp\htdocs\`. Copy the project's `includes/` folder to `C:\xampp\includes\`. The `includes` folder must be beside `htdocs`, not inside the public web root, because the PHP pages load it using `../includes/`.
3. **Import the database** (Step 1 above).
4. **Check the configuration** (see [Configuration](#configuration)). The defaults work for a standard XAMPP install, so you only need `config.local.php` if your MySQL settings differ.
5. **Open the system.** Visit `http://localhost/` in your browser.

#### Option B: PHP's built-in development server

This option runs the project from its existing folder structure without copying files into `htdocs`.

1. **Install the requirements.** Make sure PHP 8+ and MySQL/MariaDB are installed, and that PHP has the `pdo_mysql` extension enabled.
2. **Start MySQL.** Start your MySQL or MariaDB service.
3. **Import the database** (Step 1 above).
4. **Check the configuration** (see [Configuration](#configuration)).
5. **Open a terminal in the project folder.** The current directory must be the folder that contains `public/`, `includes/`, and `database/`.
6. **Start the server:**

   ```bash
   php -S 127.0.0.1:8000 -t public public/router.php
   ```

   `includes/config.local.php.example` shows every available setting.
4. **Start the website.** Open a terminal in the project folder (the one that contains `public/`, `includes/` and `database/`) and run:

Stop the server by pressing `Ctrl + C` in the terminal.

## Configuration

Default settings are in `includes/config.php`. They use host `127.0.0.1`, port `3306`, database `g5_ukyuky`, username `root`, and an empty password.

To change anything, copy `includes/config.local.php.example` to `includes/config.local.php` and edit it. This file is read on every request, so no restart is needed. It is excluded from Git, so do not commit it or any production credentials. Each setting can also be given as an environment variable.

| Setting | Purpose |
|---|---|
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | Database connection, if different from the defaults. |
| `JWT_SECRET` | Secret used to sign login tokens. **Set a unique, strong value (about 64 random characters) before deployment.** Never use the placeholder on a public server. |
| `APP_URL` | The public website address, for example `https://your-site-address`. Recommended on hosting. |
| `CONTACT_EMAIL` | Public support email address shown on the Contact page. |
| `SMTP_*`, `MAIL_FROM`, `RESET_SHOW_LINK` | Password-reset email. See [Forgot Password](#forgot-password-email-setup). |

## Forgot Password (email setup)

The reset works with a 6-digit code that expires in 5 minutes. A wrong code is counted, and after 5 wrong attempts the code is locked and the customer must request a new one. Only a hash of the code is stored in the database. Each account can request up to 5 codes per hour.

1. The customer enters the email they registered with on **Forgot password**. (Usernames are not accepted here, and an email that is not registered is rejected.)
2. The system emails a 6-digit code.
3. The customer types the code on the same page, then chooses a new password within 10 minutes.

To send real email, create a dedicated Gmail account for the shop (do not use a personal account), turn on 2-Step Verification, and create an App Password at `myaccount.google.com/apppasswords`. Then add this to `includes/config.local.php` (the examples are also in `includes/config.local.php.example`):

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', '587');
define('SMTP_SECURE', 'tls');
define('SMTP_USER', 'your-shop-gmail@gmail.com');
define('SMTP_PASS', 'your-16-letter-app-password');
define('MAIL_FROM', 'your-shop-gmail@gmail.com');   // must match SMTP_USER for Gmail
define('APP_URL', 'https://your-site-address');     // on the hosted site; the logo in the email loads from here
```

The file is read on every request, so no restart is needed. If an email is not sent, the SMTP error is written to the server's error log on a line starting with `[ukay-mail]`, followed by a `[ukay-reset]` line. For a demo without email, add `define('RESET_SHOW_LINK', true);` to the same file and the code is shown on the page (testing only; keep it off on a real site).

Free hosts such as InfinityFree heavily restrict PHP `mail()` and block most outgoing ports, but they allow SMTP on port 587, which is why the settings above use it (port 465 is blocked).

## Demo Accounts and First Login

The demo accounts are created by `schema.sql` only when the `users` table is empty (and only if the demo-data section at the bottom of the file has not been removed).

Either the email or the username can be used to log in. The customer account cannot open the administrator pages. These are demonstration accounts only: change or remove them on a real site.

Log in on the login page. The administrator account opens the admin portal; the customer account cannot access it.

## Before Going Live

- Change or delete the demo accounts and demo products.
- Set a unique `JWT_SECRET` and the real `APP_URL`.
- Configure SMTP so password-reset emails are delivered, and make sure `RESET_SHOW_LINK` is off.
- Keep `includes/` outside the public web root.
- Back up the database regularly.
