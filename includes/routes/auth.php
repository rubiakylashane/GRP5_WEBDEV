<?php
// Auth, profile, addresses, notifications (customers and admins only)

function valid_email(string $e): bool
{
    return mb_strlen($e) <= 150 && filter_var($e, FILTER_VALIDATE_EMAIL) !== false;
}

function check_password(string $p): void
{
    if (strlen($p) < 8) {
        fail(400, 'Password must be at least 8 characters.');
    }
    if (strlen($p) > 72) {
        fail(400, 'Password must be at most 72 characters.');
    }
    if (!preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p)) {
        fail(400, 'Password must contain at least one letter and one number.');
    }
}

// Usernames are stored lowercase, so "Maria_01" and "maria_01" are the same account name.
// They can never contain "@", which is how login tells a username from an email.
const RESERVED_USERNAMES = ['admin', 'administrator', 'root', 'support', 'staff', 'moderator', 'ukayukay'];

// True once database/add_username.sql has been run (schema.sql already has the column).
function users_has_username(): bool
{
    static $has = null;
    if ($has === null) {
        $has = (bool)q("SELECT 1 FROM information_schema.COLUMNS
                        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'username'")->fetchColumn();
    }
    return $has;
}

function require_username_column(): void
{
    if (!users_has_username()) {
        fail(500, 'The database needs one update: run database/add_username.sql in phpMyAdmin (see README), then try again.');
    }
}

function normalize_username(string $u): string
{
    require_username_column();   // every place that saves or looks up a username passes through here first
    return strtolower(trim($u));
}

function check_username(string $u, bool $allowReserved = false): void
{
    if (!preg_match('/^[a-z0-9][a-z0-9._]{2,29}$/', $u)) {
        fail(400, 'Username must be 3-30 characters: lowercase letters, numbers, dots or underscores, starting with a letter or number.');
    }
    if (!$allowReserved && in_array($u, RESERVED_USERNAMES, true)) {
        fail(400, 'That username is not available.');
    }
}

function username_taken(string $u, int $exceptUserId = 0): bool
{
    return (bool)q('SELECT 1 FROM users WHERE username = ? AND user_id <> ?', [$u, $exceptUserId])->fetch();
}

// Two people saving the same email/username at the same moment: the UNIQUE keys decide, answer with a clean 409.
function rethrow_duplicate(PDOException $e): void
{
    if ($e->getCode() === '23000') {
        fail(409, stripos($e->getMessage(), 'username') !== false ? 'Username is already taken.' : 'Email is already registered.');
    }
    throw $e;
}

function clean_text(?string $s): ?string
{
    return $s === null ? null : trim(strip_tags($s));
}

// Keep the default checkout address (addresses table) in step with the profile's contact number + address.
function sync_default_address(int $userId, string $fullName, ?string $phone, ?string $street, ?string $zip = null): void
{
    if (!$street) {
        return;
    }
    $row = q('SELECT address_id FROM addresses WHERE user_id = ? ORDER BY is_default DESC, address_id DESC LIMIT 1', [$userId])->fetch();
    if ($row) {
        q('UPDATE addresses SET street_address = ?, phone = ? WHERE address_id = ?', [$street, $phone, $row['address_id']]);
        return;
    }
    q('INSERT INTO addresses (user_id, recipient_name, phone, street_address, zip_code, is_default) VALUES (?,?,?,?,?,1)',
        [$userId, $fullName, $phone, $street, $zip]);
}

route('POST', '/api/auth/register', function () {
    $b = body_json();
    $email = strtolower(str_field($b, 'email', 150, true));
    $username = normalize_username((string)str_field($b, 'username', 30, true));
    $password = (string)($b['password'] ?? '');
    $fullName = clean_text(str_field($b, 'fullName', 150));
    if (!$fullName) {
        $parts = array_filter([
            str_field($b, 'firstName', 50), str_field($b, 'middleName', 50),
            str_field($b, 'lastName', 50), str_field($b, 'suffix', 10),
        ]);
        $fullName = clean_text(implode(' ', $parts));
    }
    if (!$fullName) {
        fail(400, 'Full name is required.');
    }
    if (!valid_email($email)) {
        fail(400, 'Please enter a valid email address.');
    }
    check_username($username);
    check_password($password);
    if (isset($b['confirmPassword']) && $b['confirmPassword'] !== $password) {
        fail(400, 'Passwords do not match.');
    }
    // Page 2 of registration: contact number and address are required.
    $contact = clean_text(str_field($b, 'contactNo', 30));
    if (!$contact) {
        fail(400, 'Contact number is required.');
    }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $contact)) {
        fail(400, 'Please enter a valid contact number.');
    }
    $address = clean_text(str_field($b, 'address', 255));
    if (!$address) {
        fail(400, 'Address is required.');
    }
    // Shipping address needs a ZIP code too (street, barangay, city and province are combined into "address").
    $zip = clean_text(str_field($b, 'zipCode', 10));
    if (!$zip || !preg_match('/^\d{4}$/', $zip)) {
        fail(400, 'Please enter a valid 4-digit ZIP code.');
    }

    if (q('SELECT 1 FROM users WHERE email = ?', [$email])->fetch()) {
        fail(409, 'Email is already registered.');
    }
    if (username_taken($username)) {
        fail(409, 'Username is already taken.');
    }
    // Laging "buyer" (customer) ang bagong account. Hindi pwedeng mag-register bilang admin dito.
    try {
        q('INSERT INTO users (full_name, username, email, password_hash, contact_no, address, role, created_at)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$fullName, $username, $email, password_hash($password, PASSWORD_DEFAULT), $contact, $address, 'buyer', date('Y-m-d H:i:s')]);
    } catch (PDOException $e) {
        rethrow_duplicate($e);
    }
    $newId = insert_id();
    // The registration address becomes the default shipping address used at checkout.
    sync_default_address($newId, $fullName, $contact, $address, $zip);
    audit_user($newId, 'Registered a new account', 'users');
    notify($newId, 'Welcome to Ukay Ukay', 'Your account is ready. Happy thrifting! You will see order updates and replies here.');
    $row = q('SELECT * FROM users WHERE user_id = ?', [$newId])->fetch();
    return map_user($row);
});

route('POST', '/api/auth/login', function () {
    $b = body_json();
    // "login" is an email OR a username ("email" is still accepted for older clients).
    // A username can never contain "@", so there is no way to mix the two up.
    $login = strtolower((string)str_field($b, array_key_exists('login', $b) ? 'login' : 'email', 150, true));
    $password = (string)($b['password'] ?? '');
    if (strpos($login, '@') === false) {
        require_username_column();
    }
    $row = strpos($login, '@') !== false
        ? q('SELECT * FROM users WHERE email = ?', [$login])->fetch()
        : q('SELECT * FROM users WHERE username = ?', [$login])->fetch();
    // Parehong error message para hindi malaman kung existing ang email / username.
    if (!$row || !password_verify($password, $row['password_hash'])) {
        fail(401, 'Invalid email/username or password.');
    }
    if ((int)$row['is_active'] !== 1) {
        fail(403, 'This account has been deactivated. Please contact support.');
    }
    if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
        q('UPDATE users SET password_hash = ? WHERE user_id = ?', [password_hash($password, PASSWORD_DEFAULT), $row['user_id']]);
    }
    audit_user((int)$row['user_id'], 'Logged in', 'users');
    $token = jwt_encode(['sub' => (int)$row['user_id'], 'role' => $row['role'], 'iat' => time(), 'exp' => time() + JWT_TTL]);
    return [
        'token'    => $token,
        'userId'   => (int)$row['user_id'],
        'role'     => $row['role'],
        'email'    => $row['email'],
        'username' => $row['username'] ?? null,
        'fullName' => $row['full_name'],
    ];
});

// Logging out only ends the session in the browser (the token is stateless), but we record it so it shows in the audit logs.
// An expired token is fine: the person is leaving anyway, so this never fails.
route('POST', '/api/auth/logout', function () {
    $u = current_user(false);
    if ($u) {
        audit_user((int)$u['user_id'], 'Logged out', 'users');
    }
    return ['loggedOut' => true];
});

// ---------- Profile ----------
route('GET', '/api/profile/(\d+)', function (int $id) {
    $viewer = current_user(false);
    $row = q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch();
    if (!$row) {
        fail(404, 'User not found.');
    }
    $isSelf = $viewer && (int)$viewer['user_id'] === $id;
    $isAdmin = $viewer && $viewer['role'] === 'admin';
    if ($isSelf || $isAdmin) {
        return map_user($row);
    }
    // Profiles are private: only the owner or an admin can view them.
    fail(404, 'User not found.');
});

route('PUT', '/api/profile/(\d+)', function (int $id) {
    $self = require_self($id);
    $b = body_json();
    $sets = [];
    $params = [];
    if (array_key_exists('fullName', $b)) {
        $v = clean_text(str_field($b, 'fullName', 150, true));
        $sets[] = 'full_name = ?';
        $params[] = $v;
    }
    if (array_key_exists('contactNo', $b)) {
        $v = clean_text(str_field($b, 'contactNo', 30));
        if ($v && !preg_match('/^[0-9+\-\s()]{7,20}$/', $v)) {
            fail(400, 'Please enter a valid contact number.');
        }
        $sets[] = 'contact_no = ?';
        $params[] = $v ?: null;
    }
    if (array_key_exists('address', $b)) {
        $sets[] = 'address = ?';
        $params[] = clean_text(str_field($b, 'address', 255)) ?: null;
    }
    if (array_key_exists('email', $b)) {
        $email = strtolower(str_field($b, 'email', 150, true));
        if (!valid_email($email)) {
            fail(400, 'Please enter a valid email address.');
        }
        if (q('SELECT 1 FROM users WHERE email = ? AND user_id <> ?', [$email, $id])->fetch()) {
            fail(409, 'Email is already registered.');
        }
        $sets[] = 'email = ?';
        $params[] = $email;
    }
    if (array_key_exists('username', $b)) {
        $username = normalize_username((string)str_field($b, 'username', 30, true));
        $current = q('SELECT username FROM users WHERE user_id = ?', [$id])->fetchColumn();
        if ($username !== $current) {   // saving the same username again is not an error
            check_username($username, $self['role'] === 'admin');   // admins may keep names like "admin"
            if (username_taken($username, $id)) {
                fail(409, 'Username is already taken.');
            }
            $sets[] = 'username = ?';
            $params[] = $username;
        }
    }
    if (!empty($b['password'])) {
        check_password((string)$b['password']);
        $sets[] = 'password_hash = ?';
        $params[] = password_hash((string)$b['password'], PASSWORD_DEFAULT);
    }
    if (!$sets) {
        fail(400, 'Nothing to update.');
    }
    $params[] = $id;
    try {
        q('UPDATE users SET ' . implode(', ', $sets) . ' WHERE user_id = ?', $params);
    } catch (PDOException $e) {
        rethrow_duplicate($e);
    }
    $fresh = q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch();
    audit_user($id, 'Updated profile', 'users');
    if (array_key_exists('address', $b) || array_key_exists('contactNo', $b)) {
        // Profile edits flow through to the default checkout address too.
        sync_default_address($id, $fresh['full_name'], $fresh['contact_no'], $fresh['address']);
    }
    return map_user($fresh);
});

// PWD / Senior discount ID (admin nagre-review sa admincustomers.php)
route('POST', '/api/profile/(\d+)/discount', function (int $id) {
    require_self($id);
    $type = strtoupper((string)($_POST['discountType'] ?? ''));
    if (!in_array($type, ['PWD', 'SENIOR'], true)) {
        fail(400, 'discountType must be PWD or SENIOR.');
    }
    if (empty($_FILES['file'])) {
        fail(400, 'ID image is required.');
    }
    $f = save_upload($_FILES['file'], IMAGE_MIMES, 5 * 1048576, 'uploads/discount-ids');
    q('UPDATE users SET discount_type = ?, discount_id_image_url = ?, discount_status = ? WHERE user_id = ?',
        [$type, $f['path'], 'PENDING', $id]);
    $who = q('SELECT full_name FROM users WHERE user_id = ?', [$id])->fetchColumn();
    audit_user($id, "Submitted a $type discount ID", 'users');
    notify_admins('Discount ID to review', "$who submitted a $type discount ID for review.");
    return map_user(q('SELECT * FROM users WHERE user_id = ?', [$id])->fetch());
});

// ---------- Addresses ----------
route('GET', '/api/addresses/user/(\d+)', function (int $uid) {
    require_self($uid);
    $rows = q('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, address_id DESC', [$uid])->fetchAll();
    return array_map('map_address', $rows);
});

function address_payload(array $b): array
{
    $street = clean_text(str_field($b, 'streetAddress', 255, true));
    $name = clean_text(str_field($b, 'recipientName', 150));
    $phone = clean_text(str_field($b, 'phone', 30));
    if ($phone && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        fail(400, 'Please enter a valid phone number.');
    }
    $zip = clean_text(str_field($b, 'zipCode', 10));
    if ($zip && !preg_match('/^[0-9A-Za-z\- ]{3,10}$/', $zip)) {
        fail(400, 'Please enter a valid zip code.');
    }
    return [$name ?: null, $phone ?: null, $street, $zip ?: null];
}

route('POST', '/api/addresses/user/(\d+)', function (int $uid) {
    require_self($uid);
    [$name, $phone, $street, $zip] = address_payload(body_json());
    $isFirst = !q('SELECT 1 FROM addresses WHERE user_id = ?', [$uid])->fetch();
    $default = $isFirst || !empty(body_json()['isDefault']);
    if ($default) {
        q('UPDATE addresses SET is_default = 0 WHERE user_id = ?', [$uid]);
    }
    q('INSERT INTO addresses (user_id, recipient_name, phone, street_address, zip_code, is_default) VALUES (?,?,?,?,?,?)',
        [$uid, $name, $phone, $street, $zip, $default ? 1 : 0]);
    return map_address(q('SELECT * FROM addresses WHERE address_id = ?', [insert_id()])->fetch());
});

route('PUT', '/api/addresses/(\d+)', function (int $id) {
    $u = current_user();
    $row = q('SELECT * FROM addresses WHERE address_id = ? AND user_id = ?', [$id, $u['user_id']])->fetch();
    if (!$row) {
        fail(404, 'Address not found.');
    }
    [$name, $phone, $street, $zip] = address_payload(body_json());
    q('UPDATE addresses SET recipient_name=?, phone=?, street_address=?, zip_code=? WHERE address_id=?',
        [$name, $phone, $street, $zip, $id]);
    return map_address(q('SELECT * FROM addresses WHERE address_id = ?', [$id])->fetch());
});

route('DELETE', '/api/addresses/(\d+)', function (int $id) {
    $u = current_user();
    $n = q('DELETE FROM addresses WHERE address_id = ? AND user_id = ?', [$id, $u['user_id']])->rowCount();
    if (!$n) {
        fail(404, 'Address not found.');
    }
    return ['deleted' => true];
});

// ---------- Notifications ----------
// Where clicking a notification should take the person (depends on their role).
function notification_link(array $r, string $role): ?string
{
    $admin = $role === 'admin';
    if ($r['related_order_id'] !== null) {
        return $admin ? 'adminorders.php' : 'ordermanagement.php';
    }
    if (stripos($r['title'], 'message') !== false) {
        return $admin ? 'adminmessages.php' : 'contact.php';
    }
    if (stripos($r['title'], 'discount') !== false) {
        return $admin ? 'admincustomers.php' : 'ordermanagement.php';
    }
    return null;
}

function map_notification(array $r, string $role): array
{
    return [
        'notificationId' => (int)$r['notification_id'],
        'title'          => $r['title'],
        'message'        => $r['message'],
        'relatedOrderId' => $r['related_order_id'] !== null ? (int)$r['related_order_id'] : null,
        'isRead'         => (int)$r['is_read'] === 1,
        'link'           => notification_link($r, $role),
        'createdAt'      => iso($r['created_at']),
    ];
}

route('GET', '/api/notifications/user/(\d+)', function (int $uid) {
    $u = require_self($uid);
    $rows = q('SELECT * FROM notifications WHERE user_id = ? ORDER BY notification_id DESC LIMIT 100', [$uid])->fetchAll();
    return array_map(fn($r) => map_notification($r, $u['role']), $rows);
});

// Cheap endpoint for the bell badge (polled every ~30 s)
route('GET', '/api/notifications/unread-count', function () {
    $u = current_user();
    return ['unread' => (int)q('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0', [$u['user_id']])->fetchColumn()];
});

route('PUT', '/api/notifications/read-all', function () {
    $u = current_user();
    q('UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0', [$u['user_id']]);
    return ['read' => true];
});

// Clear all of my notifications
route('DELETE', '/api/notifications', function () {
    $u = current_user();
    q('DELETE FROM notifications WHERE user_id = ?', [$u['user_id']]);
    return ['deleted' => true];
});

route('DELETE', '/api/notifications/(\d+)', function (int $id) {
    $u = current_user();
    $n = q('DELETE FROM notifications WHERE notification_id = ? AND user_id = ?', [$id, $u['user_id']])->rowCount();
    if (!$n) {
        fail(404, 'Notification not found.');
    }
    return ['deleted' => true];
});

route('PUT', '/api/notifications/(\d+)/read', function (int $id) {
    $u = current_user();
    $n = q('UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?', [$id, $u['user_id']])->rowCount();
    if (!$n && !q('SELECT 1 FROM notifications WHERE notification_id = ? AND user_id = ?', [$id, $u['user_id']])->fetch()) {
        fail(404, 'Notification not found.');
    }
    return ['read' => true];
});

// ---------- Forgot / reset password ----------
const RESET_TOKEN_TTL = 3600;     // a reset link works for 1 hour
const RESET_MAX_PER_HOUR = 3;     // reset emails per account per hour
const RESET_INVALID = 'This reset link is invalid or has expired. Please request a new one.';

function app_base_url(): string
{
    if (APP_URL !== '') {
        return rtrim(APP_URL, '/');   // set APP_URL on hosting so the link can't be changed through the Host header
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}

function send_reset_email(string $to, string $name, string $link): bool
{
    $name = trim(preg_replace('/[\r\n]+/', ' ', $name));
    $subject = '=?UTF-8?B?' . base64_encode('Reset your ' . SITE_NAME . ' password') . '?=';
    $body = "Hi $name,\r\n\r\n"
        . "We received a request to reset your " . SITE_NAME . " password. Open this link to choose a new one (it works for 1 hour):\r\n\r\n"
        . "$link\r\n\r\n"
        . "If you did not ask for this, you can ignore this email - your password stays the same.\r\n";
    $headers = 'From: ' . SITE_NAME . ' <' . MAIL_FROM . ">\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    return (bool)@mail($to, $subject, $body, $headers);
}

// The reset row for a token from a link, or a 400. One message for every kind of "not valid".
function find_valid_reset(string $token): array
{
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        fail(400, RESET_INVALID);
    }
    $row = q('SELECT * FROM password_resets WHERE token_hash = ?', [hash('sha256', $token)])->fetch();
    if (!$row || strtotime($row['expires_at']) < time()) {
        fail(400, RESET_INVALID);
    }
    return $row;
}

// Step 1: email OR username -> a reset link by email. The answer is always the same, so nobody can use this to find out who has an account.
route('POST', '/api/auth/forgot-password', function () {
    $b = body_json();
    $login = strtolower((string)str_field($b, array_key_exists('login', $b) ? 'login' : 'email', 150, true));
    $reply = ['message' => 'If an account matches, we sent a password reset link to its email. Check your inbox and spam folder - the link works for 1 hour.'];

    if (strpos($login, '@') === false) {
        require_username_column();
    }
    $row = strpos($login, '@') !== false
        ? q('SELECT * FROM users WHERE email = ?', [$login])->fetch()
        : q('SELECT * FROM users WHERE username = ?', [$login])->fetch();
    if (!$row || (int)$row['is_active'] !== 1) {
        return $reply;
    }
    $recent = (int)q('SELECT COUNT(*) FROM password_resets WHERE user_id = ? AND created_at >= ?',
        [$row['user_id'], date('Y-m-d H:i:s', time() - 3600)])->fetchColumn();
    if ($recent >= RESET_MAX_PER_HOUR) {
        return $reply;   // too many requests: quietly send nothing more
    }

    q('DELETE FROM password_resets WHERE user_id = ? AND expires_at < ?', [$row['user_id'], date('Y-m-d H:i:s')]);   // tidy old rows
    $token = bin2hex(random_bytes(32));
    q('INSERT INTO password_resets (user_id, token_hash, expires_at, created_at) VALUES (?,?,?,?)',
        [$row['user_id'], hash('sha256', $token), date('Y-m-d H:i:s', time() + RESET_TOKEN_TTL), date('Y-m-d H:i:s')]);
    $link = app_base_url() . '/resetpassword.php?token=' . $token;

    if (!send_reset_email($row['email'], $row['full_name'], $link)) {
        error_log('[ukay-reset] mail() failed. Reset link for user #' . $row['user_id'] . ': ' . $link);
    }
    audit_user((int)$row['user_id'], 'Requested a password reset', 'users');

    if (APP_DEBUG || RESET_SHOW_LINK) {
        $reply['devResetLink'] = $link;   // demo / local testing only (RESET_SHOW_LINK=1)
    }
    return $reply;
});

// Lets resetpassword.php tell the person at once if the link is no good
route('GET', '/api/auth/reset-password/check', function () {
    find_valid_reset((string)($_GET['token'] ?? ''));
    return ['valid' => true];
});

// Step 2: new password from the link
route('POST', '/api/auth/reset-password', function () {
    $b = body_json();
    $token = (string)str_field($b, 'token', 64, true);
    $password = (string)($b['password'] ?? '');
    $reset = find_valid_reset($token);
    check_password($password);
    if (isset($b['confirmPassword']) && $b['confirmPassword'] !== $password) {
        fail(400, 'Passwords do not match.');
    }
    $user = q('SELECT * FROM users WHERE user_id = ?', [$reset['user_id']])->fetch();
    if (!$user || (int)$user['is_active'] !== 1) {
        fail(400, RESET_INVALID);
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        // The link works once: whoever deletes the row first wins
        if (!q('DELETE FROM password_resets WHERE reset_id = ?', [$reset['reset_id']])->rowCount()) {
            fail(400, RESET_INVALID);
        }
        q('UPDATE users SET password_hash = ? WHERE user_id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['user_id']]);
        q('DELETE FROM password_resets WHERE user_id = ?', [$user['user_id']]);   // every other link for this account stops working too
        notify((int)$user['user_id'], 'Password changed', 'Your password was just changed. If this was not you, please contact support.');
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    audit_user((int)$user['user_id'], 'Reset password with an emailed link', 'users');
    return ['message' => 'Your password has been changed. You can now log in.'];
});