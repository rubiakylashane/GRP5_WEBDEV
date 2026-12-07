<?php
require_once __DIR__ . '/db.php';

date_default_timezone_set('Asia/Manila');

class ApiError extends Exception
{
    public int $status;
    public function __construct(string $message, int $status = 400)
    {
        parent::__construct($message);
        $this->status = $status;
    }
}

function fail(int $status, string $message)
{
    throw new ApiError($message, $status);
}

// ---------- Responses ----------
function respond($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
    exit;
}

// Plain-text errors: ang frontend ay gumagamit ng response.text() para sa error messages.
function respond_error(string $message, int $status): void
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=utf-8');
    echo $message;
    exit;
}

// ---------- Input ----------
function body_json(): array
{
    static $data = null;
    if ($data === null) {
        $raw = file_get_contents('php://input');
        $decoded = ($raw !== '' && $raw !== false) ? json_decode($raw, true) : null;
        $data = is_array($decoded) ? $decoded : [];
    }
    return $data;
}

// JSON body, o multipart na may field na "product" (JSON string) tulad ng addproduct.php
function body_any(string $multipartField = 'product'): array
{
    $ct = strtolower($_SERVER['CONTENT_TYPE'] ?? '');
    if (strpos($ct, 'multipart/form-data') !== false || strpos($ct, 'application/x-www-form-urlencoded') !== false) {
        if (isset($_POST[$multipartField])) {
            $d = json_decode((string)$_POST[$multipartField], true);
            return is_array($d) ? $d : [];
        }
        return $_POST;
    }
    return body_json();
}

function str_field(array $src, string $key, int $max, bool $required = false): ?string
{
    if (!array_key_exists($key, $src) || $src[$key] === null) {
        if ($required) {
            fail(400, "$key is required.");
        }
        return null;
    }
    if (!is_scalar($src[$key])) {
        fail(400, "$key is invalid.");
    }
    $v = trim((string)$src[$key]);
    if ($required && $v === '') {
        fail(400, "$key is required.");
    }
    if (mb_strlen($v) > $max) {
        fail(400, "$key must be at most $max characters.");
    }
    return $v;
}

function qs_int(string $key): ?int
{
    return (isset($_GET[$key]) && ctype_digit((string)$_GET[$key])) ? (int)$_GET[$key] : null;
}

// ?limit=&offset= for the admin list endpoints. With no limit given the old fixed cap ($default) applies,
// so a page that does not ask for more keeps working exactly as before.
function page_window(int $default, int $max): array
{
    $limit = max(1, min(qs_int('limit') ?? $default, $max));
    $offset = qs_int('offset') ?? 0;
    return [$limit, $offset];
}

function qs_bool(string $key): bool
{
    $v = strtolower((string)($_GET[$key] ?? ''));
    if (!in_array($v, ['true', 'false', '1', '0'], true)) {
        fail(400, "$key must be true or false.");
    }
    return $v === 'true' || $v === '1';
}

// ---------- JWT (HS256) ----------
function b64url_encode(string $d): string
{
    return rtrim(strtr(base64_encode($d), '+/', '-_'), '=');
}

function b64url_decode(string $d)
{
    return base64_decode(strtr($d, '-_', '+/') . str_repeat('=', (4 - strlen($d) % 4) % 4), true);
}

function jwt_encode(array $payload): string
{
    $h = b64url_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $p = b64url_encode(json_encode($payload));
    $s = b64url_encode(hash_hmac('sha256', "$h.$p", JWT_SECRET, true));
    return "$h.$p.$s";
}

function jwt_decode(string $token): ?array
{
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return null;
    }
    [$h, $p, $s] = $parts;
    $expected = b64url_encode(hash_hmac('sha256', "$h.$p", JWT_SECRET, true));
    if (!hash_equals($expected, $s)) {
        return null;
    }
    $json = b64url_decode($p);
    $payload = $json === false ? null : json_decode($json, true);
    if (!is_array($payload) || !isset($payload['exp']) || $payload['exp'] < time()) {
        return null;
    }
    return $payload;
}

function bearer_token(): ?string
{
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($h === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) {
            if (strcasecmp($k, 'Authorization') === 0) {
                $h = $v;
            }
        }
    }
    return preg_match('/^Bearer\s+(.+)$/i', trim($h), $m) ? $m[1] : null;
}

// Kinukuha ang user mula sa token AT sa database, kaya agad tumatalab ang suspend / role change.
function current_user(bool $required = true): ?array
{
    static $loaded = false, $user = null, $deactivated = false;
    if (!$loaded) {
        $loaded = true;
        $token = bearer_token();
        $payload = $token ? jwt_decode($token) : null;
        if ($payload && isset($payload['sub'])) {
            $row = q('SELECT * FROM users WHERE user_id = ?', [(int)$payload['sub']])->fetch();
            if ($row && (int)$row['is_active'] === 1) {
                $user = $row;
            } elseif ($row) {
                $deactivated = true;
            }
        }
    }
    // A logged-in person whose account was deactivated gets a clear message (shown inside the app), not a vague 401.
    if ($required && $user === null && $deactivated) {
        fail(403, 'This account has been deactivated. Please contact support.');
    }
    if ($required && $user === null) {
        fail(401, 'Authentication required.');
    }
    return $user;
}

function require_role(string ...$roles): array
{
    $u = current_user();
    if (!in_array($u['role'], $roles, true)) {
        fail(403, 'You do not have permission to do that.');
    }
    return $u;
}

// Dapat ang user mismo (o admin kung $adminOk)
function require_self(int $id, bool $adminOk = false): array
{
    $u = current_user();
    if ((int)$u['user_id'] !== $id && !($adminOk && $u['role'] === 'admin')) {
        fail(403, 'You can only access your own data.');
    }
    return $u;
}

// ---------- Audit / notifications ----------
function audit(int $userId, string $action, string $table): void
{
    q('INSERT INTO audit_logs (user_id, action, table_affected, created_at) VALUES (?, ?, ?, ?)',
        [$userId, mb_substr($action, 0, 120), $table, date('Y-m-d H:i:s')]);
}

// Customer-side activity (login, orders, messages...). Never lets a logging problem break the real action.
function audit_user(int $userId, string $action, string $table): void
{
    try {
        audit($userId, mb_substr($action, 0, 120), $table);
    } catch (Throwable $e) {
        // ignore
    }
}

function notify(int $userId, string $title, string $message, ?int $orderId = null): void
{
    q('INSERT INTO notifications (user_id, title, message, related_order_id) VALUES (?, ?, ?, ?)',
        [$userId, $title, $message, $orderId]);
}

// Notify every active admin (new order, new message...)
function notify_admins(string $title, string $message, ?int $orderId = null): void
{
    foreach (q("SELECT user_id FROM users WHERE role = 'admin' AND is_active = 1")->fetchAll() as $adm) {
        notify((int)$adm['user_id'], $title, $message, $orderId);
    }
}

// ---------- Multipart sa PUT/PATCH ----------
// Hindi pino-populate ng PHP ang $_FILES/$_POST para sa PUT, kaya manual nating pini-parse
// (ginagamit ng editproduct.php na nagse-send ng FormData via PUT).
function files_for_request(): array
{
    if (!empty($_FILES)) {
        return $_FILES;
    }
    static $parsed = null;
    if ($parsed === null) {
        $parsed = [];
        $ct = $_SERVER['CONTENT_TYPE'] ?? '';
        $len = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
        if (in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'PATCH'], true)
            && preg_match('/multipart\/form-data;\s*boundary=(?:"([^"]+)"|([^;\s]+))/i', $ct, $m)
            && $len > 0 && $len <= 12 * 1048576) {
            $boundary = $m[1] !== '' ? $m[1] : $m[2];
            $raw = file_get_contents('php://input');
            foreach (explode('--' . $boundary, $raw) as $part) {
                $part = ltrim($part, "\r\n");
                if ($part === '' || strpos($part, '--') === 0) {
                    continue;
                }
                $split = strpos($part, "\r\n\r\n");
                if ($split === false) {
                    continue;
                }
                $head = substr($part, 0, $split);
                $data = substr($part, $split + 4);
                if (substr($data, -2) === "\r\n") {
                    $data = substr($data, 0, -2);
                }
                if (preg_match('/name="([^"]+)";\s*filename="([^"]*)"/i', $head, $h) && $h[2] !== '') {
                    $tmp = tempnam(sys_get_temp_dir(), 'put');
                    file_put_contents($tmp, $data);
                    $parsed[$h[1]] = ['name' => $h[2], 'tmp_name' => $tmp, 'size' => strlen($data), 'error' => UPLOAD_ERR_OK, 'synthetic' => true];
                }
            }
        }
    }
    return $parsed;
}

// ---------- Uploads ----------
const IMAGE_MIMES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

function save_upload(array $file, array $allowedMimes, int $maxBytes, string $subdir): array
{
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        fail(413, 'File is too large.');
    }
    if ($err !== UPLOAD_ERR_OK) {
        fail(400, 'File upload failed.');
    }
    if ($file['size'] > $maxBytes) {
        fail(413, 'File exceeds the size limit of ' . round($maxBytes / 1048576) . 'MB.');
    }
    $synthetic = !empty($file['synthetic']); // galing sa parse_multipart_body() (PUT requests)
    if (!$synthetic && !is_uploaded_file($file['tmp_name'])) {
        fail(400, 'Invalid upload.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowedMimes[$mime])) {
        fail(415, 'Unsupported file type.');
    }
    $dir = PUBLIC_DIR . '/' . $subdir;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        fail(500, 'Could not create upload folder.');
    }
    $name = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
    $moved = $synthetic ? rename($file['tmp_name'], $dir . '/' . $name) : move_uploaded_file($file['tmp_name'], $dir . '/' . $name);
    if (!$moved) {
        fail(500, 'Could not save the uploaded file.');
    }
    $orig = preg_replace('/[^\w.\- ]+/u', '_', basename((string)($file['name'] ?? 'file')));
    return ['path' => '/' . $subdir . '/' . $name, 'mime' => $mime, 'original' => mb_substr($orig, 0, 150)];
}

// ---------- Mappers (snake_case DB -> camelCase JSON na inaasahan ng frontend) ----------
function iso(?string $d): ?string
{
    // All stored times are Manila time, so say so: the browser then shows the same moment anywhere.
    return $d ? str_replace(' ', 'T', $d) . '+08:00' : null;
}

function map_user(array $r, bool $full = true): array
{
    $u = [
        'userId'              => (int)$r['user_id'],
        'fullName'            => $r['full_name'],
        'username'            => $r['username'] ?? null,
        'email'               => $r['email'],
        'role'                => $r['role'],
    ];
    if ($full) {
        $u += [
            'contactNo'          => $r['contact_no'],
            'address'            => $r['address'],
            'isActive'           => (int)$r['is_active'] === 1,
            'createdAt'          => iso($r['created_at']),
        ];
    }
    return $u;
}

// ---------- New arrivals ----------
// A product is a "new arrival" when it is on sale (AVAILABLE) and its date_added is within the last
// NEW_ARRIVAL_DAYS days. It is automatic: it never depends on categories. This is the ONE place the rule lives;
// the shop pages and the admin pages all read the `isNew` flag that map_product() sends.
function new_arrival_days(): int
{
    return defined('NEW_ARRIVAL_DAYS') ? max(1, (int)NEW_ARRIVAL_DAYS) : 7;
}

// Oldest date_added that still counts as new (Manila time, same format as the database).
function new_arrival_cutoff(): string
{
    return date('Y-m-d H:i:s', time() - new_arrival_days() * 86400);
}

function is_new_arrival(array $r): bool
{
    return ($r['status'] ?? '') === 'AVAILABLE'
        && !empty($r['date_added'])
        && (string)$r['date_added'] >= new_arrival_cutoff();
}

function map_product(array $r): array
{
    $p = [
        'productId'     => (int)$r['product_id'],
        'itemName'      => $r['item_name'],
        'category'      => $r['category'],
        'price'         => (float)$r['price'],
        'stockQuantity' => (int)$r['stock_quantity'],
        'size'          => $r['size'],
        'itemCondition' => $r['item_condition'],
        'color'         => $r['color'],
        'style'         => $r['style'],
        'description'   => $r['description'],
        'imagePath'     => $r['image_path'],
        'status'        => $r['status'],
        'dateAdded'     => iso($r['date_added']),
        'isNew'         => is_new_arrival($r),   // new arrival (automatic, last NEW_ARRIVAL_DAYS days)
    ];
    return $p;
}

function map_address(array $r): array
{
    return [
        'addressId'     => (int)$r['address_id'],
        'userId'        => (int)$r['user_id'],
        'recipientName' => $r['recipient_name'],
        'phone'         => $r['phone'],
        'streetAddress' => $r['street_address'],
        'zipCode'       => $r['zip_code'],
        'isDefault'     => (int)$r['is_default'] === 1,
    ];
}

// The order number a CUSTOMER sees ("Order #3" = their 3rd order). It counts only that buyer's own orders,
// so it starts at 1 for every user. order_id stays the real database id (used by the API, admin pages and shipments).
function buyer_order_no(int $buyerId, int $orderId): int
{
    return (int)q('SELECT COUNT(*) FROM orders WHERE buyer_id = ? AND order_id <= ?', [$buyerId, $orderId])->fetchColumn();
}

// $orderNo: null = work it out, false = leave it out (admin lists show the real order_id), int = already known.
function map_order(array $r, int|false|null $orderNo = null): array
{
    if ($orderNo === null) {
        $orderNo = buyer_order_no((int)$r['buyer_id'], (int)$r['order_id']);
    }
    return [
        'orderId'         => (int)$r['order_id'],
        'orderNo'         => $orderNo === false ? null : $orderNo,   // customer-facing number (per user)
        'buyerId'         => (int)$r['buyer_id'],
        'orderStatus'     => $r['order_status'],
        'status'          => $r['order_status'],
        'totalAmount'     => (float)$r['total_amount'],
        'shippingAddress' => $r['shipping_address'],
        'paymentMethod'   => $r['payment_method'],
        'paymentDetails'  => $r['payment_details'] ?? null,
        'shippingOption'  => $r['shipping_option'] ?? null,
        'shippingFee'     => isset($r['shipping_fee']) ? (float)$r['shipping_fee'] : null,
        'voucherCode'     => $r['voucher_code'] ?? null,
        'discountAmount'  => isset($r['discount_amount']) ? (float)$r['discount_amount'] : null,
        'orderDate'       => iso($r['order_date']),
    ];
}

function map_shipment(array $r): array
{
    return [
        'shipmentId'            => (int)$r['shipment_id'],
        'orderId'               => (int)$r['order_id'],
        'status'                => $r['status'],
        'trackingNumber'        => $r['tracking_number'],
        'courierCompany'        => $r['courier_company'],
        'estimatedDeliveryDate' => $r['estimated_delivery_date'],
        'shippedDate'           => iso($r['shipped_date']),
        'deliveredDate'         => iso($r['delivered_date']),
    ];
}