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
    'CONTACT_EMAIL' => env_or('CONTACT_EMAIL', 'support@ukayukay.test'),   // shown on the Contact page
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
    'APP_DEBUG'  => env_or('APP_DEBUG', '0') === '1',
];
foreach ($__cfg as $k => $v) {
    if (!defined($k)) {
        define($k, $v);
    }
}
unset($__cfg, $k, $v);
