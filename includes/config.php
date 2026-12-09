<?php
// Shared config. Naka-require sa taas ng bawat page at ng API.
// Sa hosting: gumawa ng includes/config.local.php (naka-gitignore) at doon ilagay ang DB credentials
// at JWT secret. Huwag i-commit ang credentials.

if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

if (!function_exists('env_or')) {
    function env_or(string $key, $default)
    {
        $v = getenv($key);
        return ($v === false || $v === '') ? $default : $v;
    }
}

$__cfg = [
    'SITE_NAME'  => 'Uky Uky',
    'CONTACT_EMAIL' => env_or('CONTACT_EMAIL', 'support@ukyuky.test'),   // shown on the Contact page
    'PUBLIC_DIR' => dirname(__DIR__) . '/public',
    'DB_HOST'    => env_or('DB_HOST', '127.0.0.1'),
    'DB_PORT'    => env_or('DB_PORT', '3306'),
    'DB_NAME'    => env_or('DB_NAME', 'g5_ukyuky'),
    'DB_USER'    => env_or('DB_USER', 'root'),
    'DB_PASS'    => env_or('DB_PASS', ''),
    'DB_DSN'     => env_or('DB_DSN', ''),   // optional override (hal. sqlite para sa testing)
    // PALITAN ito sa hosting (hal. 64 random characters)
    'JWT_SECRET' => env_or('JWT_SECRET', 'CHANGE-ME-dev-only-secret-change-before-deploying'),
    'JWT_TTL'    => 8 * 3600,
    // New arrivals = AVAILABLE products added within this many days (see is_new_arrival() in helpers.php).
    'NEW_ARRIVAL_DAYS' => 7,
    'APP_DEBUG'  => env_or('APP_DEBUG', '0') === '1',
    // Forgot password. APP_URL = the site's public address used in reset links (e.g. https://yourshop.example), recommended on hosting.
    'APP_URL'    => env_or('APP_URL', ''),
    'MAIL_FROM'  => env_or('MAIL_FROM', 'no-reply@ukyuky.test'),
    // 1 = also show the reset link on screen. For demos / local testing where the server cannot send email. Keep 0 on a real site.
    'RESET_SHOW_LINK' => env_or('RESET_SHOW_LINK', '0') === '1',
    // Real email sending (forgot password). Leave SMTP_HOST empty to use PHP mail() instead.
    // Gmail: SMTP_HOST smtp.gmail.com, SMTP_PORT 587, SMTP_SECURE 'tls', SMTP_USER = your gmail, SMTP_PASS = a Google "App Password".
    // Gmail API (sends over HTTPS, preferred when set). See README > Forgot Password.
    'GMAIL_CLIENT_ID'     => env_or('GMAIL_CLIENT_ID', ''),
    'GMAIL_CLIENT_SECRET' => env_or('GMAIL_CLIENT_SECRET', ''),
    'GMAIL_REFRESH_TOKEN' => env_or('GMAIL_REFRESH_TOKEN', ''),
    'SMTP_HOST'   => env_or('SMTP_HOST', ''),
    'SMTP_PORT'   => env_or('SMTP_PORT', '587'),
    'SMTP_SECURE' => env_or('SMTP_SECURE', 'tls'),
    'SMTP_USER'   => env_or('SMTP_USER', ''),
    'SMTP_PASS'   => env_or('SMTP_PASS', ''),
    // true = signup also checks that the email's domain really exists (needs internet).
    'EMAIL_DNS_CHECK' => env_or('EMAIL_DNS_CHECK', '0') === '1',
];
foreach ($__cfg as $k => $v) {
    if (!defined($k)) {
        define($k, $v);
    }
}
unset($__cfg, $k, $v);