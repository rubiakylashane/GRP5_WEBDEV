<?php
// Seller verification: requests + documents

const DOC_TYPES = ['PROFILE_IMAGE', 'BUSINESS_PERMIT', 'BIR_TAX_CERTIFICATE', 'GOVERNMENT_ID', 'OTHER'];

function map_doc(array $r): array
{
    return [
        'documentId'       => (int)$r['document_id'],
        'userId'           => (int)$r['user_id'],
        'requestId'        => $r['request_id'] !== null ? (int)$r['request_id'] : null,
        'documentType'     => $r['document_type'],
        'filePath'         => $r['file_path'],
        'originalFileName' => $r['original_file_name'],
        'contentType'      => $r['content_type'],
    ];
}

route('POST', '/api/seller/documents', function () {
    $u = current_user();
    $type = strtoupper((string)($_POST['documentType'] ?? ''));
    if (!in_array($type, DOC_TYPES, true)) {
        fail(400, 'Invalid document type.');
    }
    if (isset($_POST['userId']) && (int)$_POST['userId'] !== (int)$u['user_id']) {
        fail(403, 'You can only upload documents for yourself.');
    }
    if (empty($_FILES['file'])) {
        fail(400, 'Please select a file.');
    }
    $f = save_upload($_FILES['file'], DOC_MIMES, 10 * 1048576, 'uploads/seller-docs');
    q('INSERT INTO seller_documents (user_id, document_type, file_path, original_file_name, content_type, uploaded_at) VALUES (?,?,?,?,?,?)',
        [$u['user_id'], $type, $f['path'], $f['original'], $f['mime'], date('Y-m-d H:i:s')]);
    return map_doc(q('SELECT * FROM seller_documents WHERE document_id = ?', [insert_id()])->fetch());
});

route('GET', '/api/seller/documents', function () {
    $u = current_user();
    $rid = qs_int('requestId');
    if (!$rid) {
        fail(400, 'requestId is required.');
    }
    $req = q('SELECT * FROM seller_requests WHERE request_id = ?', [$rid])->fetch();
    if (!$req) {
        fail(404, 'Request not found.');
    }
    if ($u['role'] !== 'admin' && (int)$req['user_id'] !== (int)$u['user_id']) {
        fail(403, 'You do not have access to these documents.');
    }
    return array_map('map_doc', q('SELECT * FROM seller_documents WHERE request_id = ? ORDER BY document_id', [$rid])->fetchAll());
});

route('POST', '/api/seller/request', function () {
    $u = current_user();
    $b = body_json();
    if (isset($b['userId']) && (int)$b['userId'] !== (int)$u['user_id']) {
        fail(403, 'You can only submit a request for yourself.');
    }
    if ($u['role'] === 'admin') {
        fail(403, 'Admins cannot become sellers.');
    }
    if ($u['role'] === 'seller' && (int)$u['seller_approved'] === 1) {
        fail(409, 'You are already an approved seller.');
    }
    if (q("SELECT 1 FROM seller_requests WHERE user_id = ? AND status = 'PENDING'", [$u['user_id']])->fetch()) {
        fail(409, 'You already have a pending seller request.');
    }
    $name = clean_text(str_field($b, 'businessName', 150, true));
    $desc = clean_text(str_field($b, 'businessDescription', 2000));
    $notes = clean_text(str_field($b, 'notes', 2000));
    $permit = str_field($b, 'businessPermit', 255);
    if ($permit && strpos($permit, '/uploads/seller-docs/') !== 0) {
        $permit = null; // tinatanggap lang ang path ng na-upload na file
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        q('INSERT INTO seller_requests (user_id, business_name, business_description, business_permit, notes, status, created_at)
           VALUES (?,?,?,?,?,?,?)', [$u['user_id'], $name, $desc ?: null, $permit ?: null, $notes ?: null, 'PENDING', date('Y-m-d H:i:s')]);
        $rid = insert_id();
        foreach ((array)($b['documentIds'] ?? []) as $did) {
            q('UPDATE seller_documents SET request_id = ? WHERE document_id = ? AND user_id = ?', [$rid, (int)$did, $u['user_id']]);
        }
        q("UPDATE users SET business_name = ?, business_description = ?, verification_status = 'PENDING' WHERE user_id = ?",
            [$name, $desc ?: null, $u['user_id']]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return map_request(q('SELECT * FROM seller_requests WHERE request_id = ?', [$rid])->fetch());
});

route('GET', '/api/seller/requests', function () {
    $u = current_user();
    $uid = qs_int('userId') ?? (int)$u['user_id'];
    require_self($uid, true);
    $rows = q('SELECT * FROM seller_requests WHERE user_id = ? ORDER BY request_id DESC', [$uid])->fetchAll();
    return array_map(fn($r) => map_request($r), $rows);
});
