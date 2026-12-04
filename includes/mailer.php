<?php
// Sends plain-text email. Two ways, tried in this order:
//   1. SMTP (Gmail, Brevo, ...) when SMTP_HOST + SMTP_USER are set in includes/config.local.php  -> works from XAMPP and from hosts without mail()
//   2. PHP mail()                                                                                -> works on some web hosts (e.g. InfinityFree)
// Nothing here needs Composer / PHPMailer. Returns true when the mail server accepted the message.

// Content-Type header(s) + body. With $html it is a multipart message: phones/clients that can't show HTML use the plain-text part.
function mail_payload(string $text, ?string $html): array
{
    if ($html === null) {
        return ["Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n", $text];
    }
    $b = 'ukay_' . bin2hex(random_bytes(8));
    $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n$text\r\n"
        . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n$html\r\n"
        . "--$b--";
    return ["Content-Type: multipart/alternative; boundary=\"$b\"\r\n", $body];
}

function smtp_expect($fp, array $okCodes): string
{
    $reply = '';
    while (($line = fgets($fp, 515)) !== false) {
        $reply .= $line;
        if (strlen($line) < 4 || $line[3] === ' ') {   // "250 " = last line, "250-" = more coming
            break;
        }
    }
    if (!in_array((int)substr($reply, 0, 3), $okCodes, true)) {
        throw new RuntimeException('SMTP error: ' . trim($reply));
    }
    return $reply;
}

function smtp_send(string $to, string $subject, string $body, ?string $html = null): bool
{
    $host   = SMTP_HOST;
    $port   = (int)SMTP_PORT;
    $secure = strtolower(SMTP_SECURE);               // 'ssl' (port 465), 'tls' (STARTTLS, port 587) or ''
    $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port, $errno, $errstr, 12);
    if (!$fp) {
        throw new RuntimeException("Cannot connect to $host:$port ($errstr)");
    }
    stream_set_timeout($fp, 12);
    try {
        smtp_expect($fp, [220]);
        $ehlo = 'EHLO ' . (preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['SERVER_NAME'] ?? '') ?: 'localhost') . "\r\n";
        fwrite($fp, $ehlo);
        smtp_expect($fp, [250]);
        if ($secure === 'tls') {
            fwrite($fp, "STARTTLS\r\n");
            smtp_expect($fp, [220]);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('Could not start TLS.');
            }
            fwrite($fp, $ehlo);
            smtp_expect($fp, [250]);
        }
        fwrite($fp, "AUTH LOGIN\r\n");
        smtp_expect($fp, [334]);
        fwrite($fp, base64_encode(SMTP_USER) . "\r\n");
        smtp_expect($fp, [334]);
        fwrite($fp, base64_encode(SMTP_PASS) . "\r\n");
        smtp_expect($fp, [235]);

        $from = MAIL_FROM;
        fwrite($fp, "MAIL FROM:<$from>\r\n");
        smtp_expect($fp, [250]);
        fwrite($fp, "RCPT TO:<$to>\r\n");
        smtp_expect($fp, [250, 251]);
        fwrite($fp, "DATA\r\n");
        smtp_expect($fp, [354]);

        [$typeHeaders, $payload] = mail_payload($body, $html);
        $headers = 'From: ' . SITE_NAME . " <$from>\r\n"
            . "To: <$to>\r\n"
            . 'Subject: =?UTF-8?B?' . base64_encode($subject) . "?=\r\n"
            . 'Date: ' . date('r') . "\r\n"
            . "MIME-Version: 1.0\r\n"
            . $typeHeaders;
        $payload = preg_replace('/\r\n|\r|\n/', "\r\n", $payload);
        $payload = preg_replace('/^\./m', '..', $payload);   // dot-stuffing
        fwrite($fp, $headers . "\r\n" . $payload . "\r\n.\r\n");
        smtp_expect($fp, [250]);
        fwrite($fp, "QUIT\r\n");
        return true;
    } finally {
        fclose($fp);
    }
}

function send_mail(string $to, string $subject, string $body, ?string $html = null): bool
{
    $to = trim(preg_replace('/[\r\n<>]+/', '', $to));   // no header injection
    if (SMTP_HOST !== '' && SMTP_USER !== '') {
        try {
            return smtp_send($to, $subject, $body, $html);
        } catch (Throwable $e) {
            error_log('[ukay-mail] ' . $e->getMessage());
            return false;
        }
    }
    [$typeHeaders, $payload] = mail_payload($body, $html);
    $headers = 'From: ' . SITE_NAME . ' <' . MAIL_FROM . ">\r\nMIME-Version: 1.0\r\n" . $typeHeaders;
    return (bool)@mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $payload, $headers);
}
