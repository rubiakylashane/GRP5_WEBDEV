<?php
// Auth, profile, addresses, notifications (customers and admins only)
require_once __DIR__ . '/../mailer.php';

// Throwaway-mailbox domains that cannot be used to sign up.
const DISPOSABLE_EMAIL_DOMAINS = [
    'mailinator.com', 'guerrillamail.com', 'guerrillamail.net', '10minutemail.com', 'tempmail.com', 'temp-mail.org',
    'yopmail.com', 'trashmail.com', 'sharklasers.com', 'getnada.com', 'dispostable.com', 'maildrop.cc',
    'throwawaymail.com', 'fakeinbox.com', 'mintemail.com', 'mohmal.com', 'tempail.com', 'emailondeck.com',
];

// Strict email check: real-looking address, a proper domain with a letters-only ending (.com, .ph ...), no throwaway providers.
// Set EMAIL_DNS_CHECK to true in config.local.php (needs internet) to also confirm the domain can receive mail.
function email_problem(string $e): ?string
{
    if ($e === '' || mb_strlen($e) > 150 || !filter_var($e, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }
    [$local, $domain] = explode('@', $e, 2) + ['', ''];
    if (strlen($local) > 64 || str_contains($local, '..') || $local[0] === '.' || substr($local, -1) === '.') {
        return 'Please enter a valid email address.';
    }
    if (!preg_match('/^(?=.{4,253}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,24}$/i', $domain)) {
        return 'Please enter a valid email address (for example name@gmail.com).';
    }
    if (in_array(strtolower($domain), DISPOSABLE_EMAIL_DOMAINS, true)) {
        return 'Disposable email addresses are not allowed. Please use your real email.';
    }
    if (defined('EMAIL_DNS_CHECK') && EMAIL_DNS_CHECK && function_exists('checkdnsrr')
        && !checkdnsrr($domain . '.', 'MX') && !checkdnsrr($domain . '.', 'A')) {
        return 'That email domain does not seem to exist. Please check for typos.';
    }
    return null;
}

function valid_email(string $e): bool
{
    return email_problem($e) === null;
}

const COMMON_PASSWORDS = [
    'password', 'password1', 'password12', 'password123', 'password1!', 'passw0rd', 'p@ssw0rd', 'p@ssword1', 'qwerty123',
    'qwertyuiop', 'qwerty12345', '12345678', '123456789', '1234567890', 'iloveyou', 'iloveyou1', 'admin123', 'admin12345',
    'welcome1', 'welcome123', 'letmein123', 'abc12345', 'abcd1234', 'ukayukay1', 'ukayukay123', 'ukyuky1', 'ukyuky123', 'changeme1',
];

// Password rules: 8-72 chars, upper + lower case, a number and a symbol, no spaces,
// not a common password, and not built from the person's own username / email name.
function check_password(string $p, string $username = '', string $email = ''): void
{
    if (strlen($p) < 8) {
        fail(400, 'Password must be at least 8 characters.');
    }
    if (strlen($p) > 72) {
        fail(400, 'Password must be at most 72 characters.');
    }
    if (preg_match('/\s/', $p)) {
        fail(400, 'Password cannot contain spaces.');
    }
    if (!preg_match('/[a-z]/', $p) || !preg_match('/[A-Z]/', $p)) {
        fail(400, 'Password must contain both uppercase and lowercase letters.');
    }
    if (!preg_match('/\d/', $p)) {
        fail(400, 'Password must contain at least one number.');
    }
    if (!preg_match('/[^A-Za-z0-9]/', $p)) {
        fail(400, 'Password must contain at least one symbol (for example ! @ # $ %).');
    }
    if (preg_match('/(.)\1{3,}/', $p)) {
        fail(400, 'Password cannot repeat the same character 4 or more times in a row.');
    }
    $lower = strtolower($p);
    if (in_array($lower, COMMON_PASSWORDS, true)) {
        fail(400, 'That password is too common. Please choose a stronger one.');
    }
    $parts = [strtolower($username), strtolower(explode('@', $email)[0] ?? '')];
    foreach ($parts as $part) {
        if (strlen($part) >= 4 && str_contains($lower, $part)) {
            fail(400, 'Password cannot contain your username or email name.');
        }
    }
}

// Usernames are stored lowercase, so "Maria_01" and "maria_01" are the same account name.
// They can never contain "@", which is how login tells a username from an email.
const RESERVED_USERNAMES = ['admin', 'administrator', 'root', 'support', 'staff', 'moderator', 'ukayukay', 'ukyuky', 'uky.uky'];

// True once the users.username column exists (database/schema.sql creates it).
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
        fail(500, 'The database is out of date: import database/schema.sql in phpMyAdmin (see README), then try again.');
    }
}

function normalize_username(string $u): string
{
    require_username_column();   // every place that saves or looks up a username passes through here first
    return strtolower(trim($u));
}

// ---------- Names: letters only (no numbers), a real minimum, not just spaces or symbols ----------
const NAME_SUFFIXES = ['jr', 'sr', 'ii', 'iii', 'iv', 'v', 'vi', 'vii', 'viii', 'ix', 'x'];

function name_part_problem(string $label, ?string $v, bool $required, int $minLetters = 2): ?string
{
    $v = trim((string)$v);
    if ($v === '') {
        return $required ? "$label is required." : null;
    }
    if (preg_match('/\d/u', $v)) {
        return "$label cannot contain numbers.";
    }
    if (!preg_match('/^\p{L}[\p{L}\p{M}\'’.\- ]*$/u', $v)) {
        return "$label can only use letters, spaces, apostrophes, hyphens and periods, and must start with a letter.";
    }
    if (preg_match_all('/\p{L}/u', $v) < $minLetters) {
        return "$label must have at least $minLetters letters.";
    }
    if (preg_match('/[\'’.\-]{2,}/u', $v)) {
        return "$label has repeated punctuation.";
    }
    if (preg_match('/(\p{L})\1{3,}/iu', $v)) {
        return "$label does not look like a real name.";
    }
    return null;
}

function suffix_problem(?string $v): ?string
{
    $v = trim((string)$v);
    if ($v === '') {
        return null;
    }
    return in_array(strtolower(rtrim($v, '.')), NAME_SUFFIXES, true) ? null : 'Suffix must be like Jr., Sr., II, III or IV.';
}

// A whole name typed in one box (profile page): same rules.
function full_name_problem(string $v): ?string
{
    return name_part_problem('Full name', $v, true, 2);
}

function check_username(string $u, bool $allowReserved = false): void
{
    // 4-20 chars, starts with a letter, ends with a letter/number, only . and _ in between (never two in a row)
    if (!preg_match('/^[a-z][a-z0-9._]{2,18}[a-z0-9]$/', $u) || preg_match('/[._]{2}/', $u)) {
        fail(400, 'Username must be 4-20 characters: lowercase letters, numbers, dots or underscores. It must start with a letter, end with a letter or number, and cannot have two dots/underscores in a row.');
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

// Live "is it free?" check used by the Create Account page (username / email).
route('GET', '/api/auth/check-availability', function () {
    $out = [];
    $u = strtolower(trim((string)($_GET['username'] ?? '')));
    if ($u !== '') {
        require_username_column();
        $reserved = in_array($u, RESERVED_USERNAMES, true);
        $out['username'] = ['available' => !$reserved && !username_taken($u), 'reserved' => $reserved];
    }
    $e = strtolower(trim((string)($_GET['email'] ?? '')));
    if ($e !== '') {
        $out['email'] = ['available' => !q('SELECT 1 FROM users WHERE email = ?', [$e])->fetch()];
    }
    return $out;
});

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
    // Check each part so the message says exactly which one is wrong
    $problem = name_part_problem('First name', str_field($b, 'firstName', 50), isset($b['firstName']))
        ?? name_part_problem('Middle name', str_field($b, 'middleName', 50), false, 1)
        ?? name_part_problem('Last name', str_field($b, 'lastName', 50), isset($b['lastName']))
        ?? suffix_problem(str_field($b, 'suffix', 10))
        ?? full_name_problem($fullName);
    if ($problem) {
        fail(400, $problem);
    }
    if ($problem = email_problem($email)) {
        fail(400, $problem);
    }
    check_username($username);
    check_password($password, $username, $email);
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
    notify($newId, 'Welcome to Uky Uky', 'Your account is ready. Happy thrifting! You will see order updates and replies here.');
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
        if ($problem = full_name_problem((string)$v)) {
            fail(400, $problem);
        }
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
        check_password((string)$b['password'], (string)($self['username'] ?? ''), (string)($self['email'] ?? ''));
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
    return null;
}

function map_notification(array $r, string $role): array
{
    // Customers see their own order number ("Order #2"), not the store-wide id. Admins keep the real order id.
    $orderNo = null;
    $message = $r['message'];
    if ($r['related_order_id'] !== null && $role !== 'admin') {
        $orderNo = buyer_order_no((int)$r['user_id'], (int)$r['related_order_id']);
        $message = preg_replace('/#' . (int)$r['related_order_id'] . '\b/', '#' . $orderNo, (string)$message);
    }
    return [
        'notificationId' => (int)$r['notification_id'],
        'title'          => $r['title'],
        'message'        => $message,
        'relatedOrderId' => $r['related_order_id'] !== null ? (int)$r['related_order_id'] : null,
        'relatedOrderNo' => $orderNo ?? ($r['related_order_id'] !== null ? (int)$r['related_order_id'] : null),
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
const RESET_CODE_TTL = 300;       // the emailed 6-digit code works for 5 minutes
const RESET_TOKEN_TTL = 600;      // after the code is accepted, the person has 10 minutes to type the new password
const RESET_MAX_ATTEMPTS = 5;     // wrong code guesses allowed per code
const RESET_MAX_PER_HOUR = 5;     // codes per account per hour
const RESET_INVALID = 'This reset link is invalid or has expired. Please request a new one.';

function app_base_url(): string
{
    if (APP_URL !== '') {
        return rtrim(APP_URL, '/');   // set APP_URL on hosting so the link can't be changed through the Host header
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}

function send_reset_email(string $to, string $name, string $code): bool
{
    $name = trim(preg_replace('/[\r\n]+/', ' ', $name));
    $site = htmlspecialchars(SITE_NAME, ENT_QUOTES);
    $n = htmlspecialchars($name, ENT_QUOTES);
    $logo = htmlspecialchars(app_base_url() . '/images/LOGO.png', ENT_QUOTES);   // shows once the site is online (APP_URL)
    $mins = (int)(RESET_CODE_TTL / 60);
    $text = "Hi $name,\r\n\r\n"
        . "We received a request to reset your " . SITE_NAME . " password.\r\n\r\n"
        . "Your password reset code: $code\r\n\r\n"
        . "This code expires in $mins minutes. If you did not ask for this, you can ignore this email - your password stays the same.\r\n";
    $html = <<<HTML
<!DOCTYPE html><html><body style="margin:0;padding:24px;background:#f4f1ec;font-family:Arial,Helvetica,sans-serif;color:#222;">
<div style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:12px;padding:32px;text-align:center;">
  <img src="$logo" alt="$site" width="120" style="display:block;margin:0 auto 12px;max-width:120px;height:auto;">
  <h2 style="margin:0 0 20px;font-size:22px;color:#e8743b;">$site</h2>
  <p style="text-align:left;">Hello $n, we received a request to reset your $site password.</p>
  <p style="text-align:left;margin-bottom:6px;">Password reset code:</p>
  <p style="font-size:36px;font-weight:bold;letter-spacing:10px;margin:8px 0 20px;">$code</p>
  <p style="text-align:left;">This code expires in <strong>$mins minutes</strong>.</p>
  <p style="text-align:left;font-size:13px;color:#777;">You can ignore this email if you did not request a password reset.</p>
</div>
</body></html>
HTML;
    return send_mail($to, 'Reset your ' . SITE_NAME . ' password', $text, $html);
}

function reset_code_hash(int $userId, string $code): string
{
    return hash('sha256', $userId . ':' . $code);   // bound to the account, so two people with the same code never clash
}

function find_reset_user(string $login): ?array
{
    $login = strtolower(trim($login));
    if ($login === '') {
        return null;
    }
    // Password reset works with the registered email only (usernames are not accepted).
    if (strpos($login, '@') === false) {
        return null;
    }
    $row = q('SELECT * FROM users WHERE email = ?', [$login])->fetch();
    return ($row && (int)$row['is_active'] === 1) ? $row : null;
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

// Step 1: registered email -> a 6-digit code by email. An email that is not registered is rejected with an error and no code is sent.
route('POST', '/api/auth/forgot-password', function () {
    $b = body_json();
    $login = strtolower((string)str_field($b, array_key_exists('login', $b) ? 'login' : 'email', 150, true));
    $reply = ['message' => 'If an account matches, we sent a 6-digit code to its email. Check your inbox, and your Spam or Junk folder if you don\'t see it - the code works for ' . (int)(RESET_CODE_TTL / 60) . ' minutes.'];

    $row = find_reset_user($login);
    if (!$row) {
        fail(404, 'This email address is not registered. Please enter the email you used to sign up.');
    }
    $recent = (int)q('SELECT COUNT(*) FROM password_resets WHERE user_id = ? AND created_at >= ?',
        [$row['user_id'], date('Y-m-d H:i:s', time() - 3600)])->fetchColumn();
    if ($recent >= RESET_MAX_PER_HOUR) {
        return $reply;   // too many requests: quietly send nothing more
    }

    q('DELETE FROM password_resets WHERE user_id = ? AND created_at < ?', [$row['user_id'], date('Y-m-d H:i:s', time() - 3600)]);   // tidy old rows
    $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    q('INSERT INTO password_resets (user_id, token_hash, expires_at, created_at, attempts) VALUES (?,?,?,?,0)',
        [$row['user_id'], reset_code_hash((int)$row['user_id'], $code), date('Y-m-d H:i:s', time() + RESET_CODE_TTL), date('Y-m-d H:i:s')]);

    if (!send_reset_email($row['email'], $row['full_name'], $code)) {
        error_log('[ukay-reset] email failed. Reset code for user #' . $row['user_id'] . ': ' . $code);
    }
    audit_user((int)$row['user_id'], 'Requested a password reset code', 'users');

    // Show the code on screen ONLY when RESET_SHOW_LINK is on (demo / no email server). Never because of APP_DEBUG:
    // that would let anyone reset any account while debug messages are switched on.
    if (RESET_SHOW_LINK) {
        $reply['devCode'] = $code;   // demo / local testing only (RESET_SHOW_LINK=1)
    }
    return $reply;
});

// Step 2: the person types the code. If it is right they get a one-time token for the "new password" page.
route('POST', '/api/auth/verify-reset-code', function () {
    $b = body_json();
    $login = (string)str_field($b, 'login', 150, true);
    $code = preg_replace('/\s+/', '', (string)($b['code'] ?? ''));
    $bad = 'That code is incorrect or has expired. Please try again or request a new code.';
    if (!preg_match('/^\d{6}$/', $code)) {
        fail(400, 'Enter the 6-digit code from your email.');
    }
    $user = find_reset_user($login);
    if (!$user) {
        fail(400, $bad);
    }
    $row = q('SELECT * FROM password_resets WHERE user_id = ? ORDER BY reset_id DESC LIMIT 1', [$user['user_id']])->fetch();
    if (!$row || strtotime($row['expires_at']) < time()) {
        fail(400, $bad);
    }
    if ((int)$row['attempts'] >= RESET_MAX_ATTEMPTS) {
        q('DELETE FROM password_resets WHERE reset_id = ?', [$row['reset_id']]);
        fail(429, 'Too many wrong attempts. Please request a new code.');
    }
    if (!hash_equals($row['token_hash'], reset_code_hash((int)$user['user_id'], $code))) {
        q('UPDATE password_resets SET attempts = attempts + 1 WHERE reset_id = ?', [$row['reset_id']]);
        fail(400, $bad);
    }
    // Right code: swap it for a long random token (only its hash is stored) that resetpassword.php uses.
    $token = bin2hex(random_bytes(32));
    q('UPDATE password_resets SET token_hash = ?, expires_at = ?, attempts = 0 WHERE reset_id = ?',
        [hash('sha256', $token), date('Y-m-d H:i:s', time() + RESET_TOKEN_TTL), $row['reset_id']]);
    audit_user((int)$user['user_id'], 'Entered a valid password reset code', 'users');
    return ['token' => $token];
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
    $user = q('SELECT * FROM users WHERE user_id = ?', [$reset['user_id']])->fetch();
    check_password($password, (string)($user['username'] ?? ''), (string)($user['email'] ?? ''));
    if (isset($b['confirmPassword']) && $b['confirmPassword'] !== $password) {
        fail(400, 'Passwords do not match.');
    }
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