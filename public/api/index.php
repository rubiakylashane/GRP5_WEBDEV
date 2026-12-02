<?php
// Single entry point ng REST API. Lahat ng /api/* ay dumadaan dito (tingnan ang .htaccess / router.php).
require_once __DIR__ . '/../../includes/helpers.php';

$GLOBALS['__routes'] = [];
function route(string $method, string $pattern, callable $handler): void
{
    $GLOBALS['__routes'][] = [$method, '#^' . $pattern . '$#', $handler];
}

foreach (['auth', 'catalog', 'shop', 'admin', 'vouchers', 'contact'] as $f) {
    require __DIR__ . '/../../includes/routes/' . $f . '.php';
}

try {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = rtrim($path, '/') ?: '/';
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    $pathMatched = false;
    foreach ($GLOBALS['__routes'] as [$m, $pattern, $handler]) {
        if (preg_match($pattern, $path, $matches)) {
            $pathMatched = true;
            if ($m === $method) {
                array_shift($matches);
                $result = $handler(...array_map(fn($v) => ctype_digit($v) ? (int)$v : $v, $matches));
                respond($result);
            }
        }
    }
    respond_error($pathMatched ? 'Method not allowed.' : 'Not found.', $pathMatched ? 405 : 404);
} catch (ApiError $e) {
    respond_error($e->getMessage(), $e->status);
} catch (Throwable $e) {
    error_log('[ukay-api] ' . $e);
    respond_error(APP_DEBUG ? $e->getMessage() : 'Server error. Please try again later.', 500);
}
