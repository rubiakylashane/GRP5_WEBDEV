<?php
// Pinapasa ang /api/*, /images/uploaded/*, at /uploads/* papunta sa Java backend,
// para gumana pa rin ang app.js na gumagamit ng relative URLs (hal. fetch('/api/products')).
require_once __DIR__ . '/../includes/config.php';

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/proxy.php')), '/');
if ($base !== '' && strpos($uri, $base . '/') === 0) {
    $uri = substr($uri, strlen($base));
}
$target = JAVA_BACKEND_URL . $uri;

$method = $_SERVER['REQUEST_METHOD'];
$headers = [];
foreach (getallheaders() as $name => $value) {
    $lower = strtolower($name);
    if (in_array($lower, ['host', 'connection', 'content-length', 'accept-encoding', 'expect'], true)) {
        continue;
    }
    $headers[] = $name . ': ' . $value;
}

$ch = curl_init($target);
curl_setopt_array($ch, [
    CURLOPT_CUSTOMREQUEST  => $method,
    CURLOPT_HTTPHEADER     => $headers,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER         => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_TIMEOUT        => 60,
]);

if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    // Raw body ang ipinapasa, kaya gumagana rin ang JSON at multipart/form-data (file uploads).
    curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents('php://input'));
}

$response = curl_exec($ch);

if ($response === false) {
    http_response_code(502);
    header('Content-Type: application/json');
    echo json_encode([
        'error'   => 'Hindi maabot ang Java backend',
        'message' => 'Siguraduhing tumatakbo ang Spring Boot sa ' . JAVA_BACKEND_URL,
    ]);
    exit;
}

$status     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

$rawHeaders = substr($response, 0, $headerSize);
$body       = substr($response, $headerSize);

http_response_code($status);
foreach (explode("\r\n", $rawHeaders) as $line) {
    if (strpos($line, ':') === false) {
        continue;
    }
    [$name, $value] = explode(':', $line, 2);
    $lower = strtolower(trim($name));
    if (in_array($lower, ['transfer-encoding', 'content-length', 'connection', 'content-encoding'], true)) {
        continue;
    }
    header(trim($name) . ': ' . trim($value), false);
}
echo $body;
