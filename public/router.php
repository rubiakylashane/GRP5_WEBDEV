<?php
// Router para sa PHP built-in server:  php -S localhost:8000 -t public public/router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// API -> PHP backend
if (preg_match('#^/api(/|$)#', $path)) {
    require __DIR__ . '/api/index.php';
    return true;
}

// Lumang .html links -> .php
if (preg_match('#^/(.+)\.html$#', $path, $m) && file_exists(__DIR__ . '/' . $m[1] . '.php')) {
    $qs = $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '';
    header('Location: /' . $m[1] . '.php' . $qs, true, 301);
    return true;
}

if ($path === '/' || $path === '') {
    require __DIR__ . '/index.php';
    return true;
}

// Huwag i-serve ang PHP files sa uploads folders
if (preg_match('#^/(uploads|images/uploaded)/.*\.(php|phtml|phar)$#i', $path)) {
    http_response_code(403);
    return true;
}

// Static files at .php pages -> hayaan ang built-in server
return false;
