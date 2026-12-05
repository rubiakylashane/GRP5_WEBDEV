<?php
// Contact page API.
//   Guests + customers : POST /api/contact                (public; a valid token links the message to the account)
//   Customers          : GET  /api/contact/user/{id}      (their own messages + admin replies)
//   Admin only         : GET  /api/admin/messages, PUT /api/admin/messages/{id}/status,
//                        POST /api/admin/messages/{id}/reply, DELETE /api/admin/messages/{id}

const CONTACT_TOPICS   = ['General', 'Order', 'Product', 'Account', 'Feedback', 'Other'];
const CONTACT_STATUSES = ['NEW', 'READ', 'REPLIED', 'ARCHIVED'];

function map_message(array $r): array
{
    return [
        'messageId'  => (int)$r['message_id'],
        'userId'     => $r['user_id'] !== null ? (int)$r['user_id'] : null,
        'isGuest'    => $r['user_id'] === null,
        'name'       => $r['sender_name'],
        'email'      => $r['sender_email'],
        'topic'      => $r['topic'],
        'subject'    => $r['subject'],
        'message'    => $r['message'],
        'status'     => $r['status'],
        'adminReply' => $r['admin_reply'],
        'repliedAt'  => iso($r['replied_at']),
        'createdAt'  => iso($r['created_at']),
    ];
}

function find_message(int $id): array
{
    $m = q('SELECT * FROM contact_messages WHERE message_id = ?', [$id])->fetch();
    if (!$m) {
        fail(404, 'Message not found.');
    }
    return $m;
}

// ---------- Send a message (guest OR logged-in user) ----------
route('POST', '/api/contact', function () {
    $b = body_json();

    // Honeypot: real people never fill this hidden field, bots do. Pretend it worked.
    if (!empty($b['website'])) {
        return ['ok' => true, 'messageId' => 0];
    }

    $user = current_user(false); // null for guests

    if ($user) {
        // Logged in: trust the account, not the form.
        $name  = $user['full_name'];
        $email = $user['email'];
    } else {
        $name  = str_field($b, 'name', 150, true);
        if ($problem = name_part_problem('Name', $name, true, 2)) { // letters only, no numbers
            fail(400, $problem);
        }
        $email = strtolower((string)str_field($b, 'email', 150, true));
        if ($problem = email_problem($email)) {
            fail(400, $problem);
        }
    }

    $topic = str_field($b, 'topic', 30) ?: 'General';
    if (!in_array($topic, CONTACT_TOPICS, true)) {
        fail(400, 'Please choose a valid topic.');
    }
    $subject = str_field($b, 'subject', 150, true);
    $message = str_field($b, 'message', 2000, true);
    if (mb_strlen($message) < 10) {
        fail(400, 'Please write a little more (at least 10 characters).');
    }

    // Simple spam control: max 5 messages per IP per 10 minutes.
    $ip = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
    if ($ip !== '') {
        $since = date('Y-m-d H:i:s', time() - 600);
        $recent = (int)q('SELECT COUNT(*) FROM contact_messages WHERE ip_address = ? AND created_at >= ?', [$ip, $since])->fetchColumn();
        if ($recent >= 5) {
            fail(429, 'You are sending messages too quickly. Please try again in a few minutes.');
        }
    }

    q('INSERT INTO contact_messages (user_id, sender_name, sender_email, topic, subject, message, ip_address)
       VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$user ? (int)$user['user_id'] : null, $name, $email, $topic, $subject, $message, $ip ?: null]);

    $newId = insert_id();
    if ($user) {
        audit_user((int)$user['user_id'], 'Sent message #' . $newId . ': ' . mb_substr($subject, 0, 60), 'contact_messages');
    }
    notify_admins('New message', $name . ': ' . mb_substr($subject, 0, 120));
    return ['ok' => true, 'messageId' => $newId];
});

// ---------- A customer's own messages ----------
route('GET', '/api/contact/user/(\d+)', function (int $uid) {
    require_self($uid);
    $rows = q('SELECT * FROM contact_messages WHERE user_id = ? ORDER BY message_id DESC LIMIT 100', [$uid])->fetchAll();
    return array_map('map_message', $rows);
});

// ---------- Admin inbox ----------
route('GET', '/api/admin/messages', function () {
    admin_id();
    $status = strtoupper((string)($_GET['status'] ?? ''));
    if ($status !== '' && !in_array($status, CONTACT_STATUSES, true)) {
        fail(400, 'Invalid status filter.');
    }
    [$limit, $offset] = page_window(500, 1000);
    $rows = $status !== ''
        ? q("SELECT * FROM contact_messages WHERE status = ? ORDER BY message_id DESC LIMIT $limit OFFSET $offset", [$status])->fetchAll()
        : q("SELECT * FROM contact_messages ORDER BY message_id DESC LIMIT $limit OFFSET $offset")->fetchAll();
    return array_map('map_message', $rows);
});

route('PUT', '/api/admin/messages/(\d+)/status', function (int $id) {
    $aid = admin_id();
    $status = strtoupper((string)($_GET['status'] ?? ''));
    if (!in_array($status, CONTACT_STATUSES, true)) {
        fail(400, 'status must be NEW, READ, REPLIED or ARCHIVED.');
    }
    find_message($id);
    q('UPDATE contact_messages SET status = ? WHERE message_id = ?', [$status, $id]);
    // Opening a message (NEW -> READ) is routine, so it is not written to the audit trail.
    if ($status !== 'READ') {
        audit($aid, "Message #$id marked $status", 'contact_messages');
    }
    return map_message(find_message($id));
});

route('POST', '/api/admin/messages/(\d+)/reply', function (int $id) {
    $aid = admin_id();
    $reply = str_field(body_json(), 'reply', 2000, true);
    $m = find_message($id);
    // A new reply to an already answered message is allowed, but the exact same text twice is almost
    // always a double click, and it would email the customer again for nothing.
    if ($m['admin_reply'] !== null && trim((string)$m['admin_reply']) === trim($reply)) {
        fail(409, 'This exact reply was already sent. Write a different reply if you want to send a follow-up.');
    }
    q("UPDATE contact_messages SET admin_reply = ?, replied_by = ?, replied_at = ?, status = 'REPLIED' WHERE message_id = ?",
        [$reply, $aid, date('Y-m-d H:i:s'), $id]);
    audit($aid, "Replied to message #$id", 'contact_messages');
    // Registered customers get the reply in their notifications and on the Contact page.
    if ($m['user_id'] !== null) {
        notify((int)$m['user_id'], 'Reply to your message',
            mb_substr('Re: ' . $m['subject'] . ' - ' . $reply, 0, 500));
    }
    // Everyone (guests included) also gets the reply by email at the address they typed on the Contact form.
    require_once __DIR__ . '/../mailer.php';
    $body = 'Hi ' . $m['sender_name'] . ",\r\n\r\n"
        . 'Thank you for contacting ' . SITE_NAME . ". Here is our reply to your message \"" . $m['subject'] . "\":\r\n\r\n"
        . $reply . "\r\n\r\n"
        . "-- " . SITE_NAME . " Support\r\n";
    $emailed = send_mail($m['sender_email'], 'Re: ' . $m['subject'], $body);
    if (!$emailed) {
        error_log('[ukay-mail] contact reply to message #' . $id . ' could not be emailed.');
    }
    return map_message(find_message($id)) + ['emailed' => $emailed];
});

route('DELETE', '/api/admin/messages/(\d+)', function (int $id) {
    $aid = admin_id();
    find_message($id);
    q('DELETE FROM contact_messages WHERE message_id = ?', [$id]);
    audit($aid, "Deleted message #$id", 'contact_messages');
    return ['ok' => true];
});