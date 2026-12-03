# Ukay Ukay
### Online Thrift Store and E-commerce Management System

Ukay Ukay is a web-based online marketplace for buying and selling pre-loved clothing and fashion items. Customers can discover available products, manage their shopping cart, place orders, use available vouchers, and track their purchases. Administrators manage the store through a separate admin portal, including products, categories, orders, customers, vouchers, reviews, messages, and sales information.

## Main Features

### Customer Features
- Browse the homepage and discover products by category or search.
- View product details, images, availability, and customer reviews.
- Create an account, log in, and reset a forgotten password.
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

- PHP 8.0 or later.
- MySQL 5.7 or later, or MariaDB 10.3 or later.
- PHP extensions `pdo` and `pdo_mysql` enabled.
- A web server such as Apache (XAMPP) or PHP's built-in development server.
- A modern web browser.

## Installation and Running the System

### Option A: Run with XAMPP

1. **Install and start XAMPP.** Install XAMPP, then open the XAMPP Control Panel and start **Apache** and **MySQL**.
2. **Place the project files.** Copy the contents of the project's `public/` folder into `C:\xampp\htdocs\`. Copy the project's `includes/` folder to `C:\xampp\includes\`. The `includes` folder must be beside `htdocs`, not inside the public web root, because the PHP pages load it using `../includes/`.
3. **Create the database.** Open `http://localhost/phpmyadmin`, select **Import**, choose `database/schema.sql` from the project, and run the import. The script creates and selects the `g5_ukyuky` database and creates the required tables.
4. **Check database settings.** Open `C:\xampp\includes\config.php`. The default local settings use host `127.0.0.1`, port `3306`, database `g5_ukyuky`, username `root`, and an empty password. If your MySQL settings are different, create `config.local.php` using `config.local.php.example` as a guide and enter your own credentials.
5. **Open the system.** Visit `http://localhost/` in your browser. The browser tab should display the page name followed by **Ukay Ukay**, rather than using the local address as the page title.

### Option B: Run with PHP's Built-in Development Server

This option lets you run the project from its existing folder structure without copying files into XAMPP's `htdocs`.

1. **Install the requirements.** Make sure PHP 8+ and MySQL are installed, and confirm that PHP has the `pdo_mysql` extension enabled.
2. **Start MySQL.** Start your MySQL or MariaDB service.
3. **Import the database.** Open phpMyAdmin or a MySQL client and import `database/schema.sql`. The database name used by the project is `g5_ukyuky`.
4. **Check the configuration.** The default local database settings are in `includes/config.php`. If your database username or password is different, create `includes/config.local.php` based on `includes/config.local.php.example` and update the values.
5. **Open a terminal in the project folder.** The terminal's current directory must be the folder that contains `public/`, `includes/`, and `database/`.
6. **Start the server.** Run:

   ```bash
   php -S 127.0.0.1:8000 -t public public/router.php
   ```

7. **Open the system.** Visit `http://127.0.0.1:8000` in your browser.

Stop the development server by pressing `Ctrl + C` in the terminal.

## Default Demo Accounts

The SQL file includes sample accounts for testing, provided the demo-data section has not been removed.

| Account | Email | Password |
|---|---|---|
| Administrator | `admin@ukayukay.test` | `Admin@12345` |
| Customer | `buyer@ukayukay.test` | `Buyer@12345` |

The customer account cannot access the administrator portal. Change or remove demo credentials before using the system outside a local demonstration environment.

## Configuration Notes

- Database settings can be overridden in `includes/config.local.php` or through environment variables: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
- Set a unique, strong `JWT_SECRET` before deployment. Do not use the development placeholder secret on a public server.
- Set `APP_URL` to the deployed website URL when password-reset links need to point to the hosted system.
- Configure `MAIL_FROM` and the hosting mail service if password-reset emails must be sent. For local demonstrations where email is unavailable, `RESET_SHOW_LINK=1` can display the reset link on the page; use this only for testing.
- `CONTACT_EMAIL` sets the public support email address.
- Do not commit `config.local.php` or production credentials to a public repository.

## Important Database Warning

`database/schema.sql` is the project's complete database setup file. It drops and recreates the application's tables before rebuilding them. **Importing it again will erase existing application data.** Export or back up the database before importing the file into a database that already contains records.
