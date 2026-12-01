<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Messages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #f6f1e6; --card: #fff; --line: #eadfc7; --ink: #202020; --muted: #6a6a6a; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Segoe UI, sans-serif; color: var(--ink); background: linear-gradient(180deg, #fbf7ee 0%, var(--bg) 60%); }
        .topbar { position: sticky; top: 0; z-index: 20; background: rgba(30,30,30,0.92); color: #fff; display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; flex-wrap: wrap; gap: 8px; }
        .topbar a { color: #fff; text-decoration: none; font-size: 13px; font-weight: 700; border: 1px solid rgba(255,255,255,0.22); padding: 7px 11px; border-radius: 18px; }
        .topbar a.current { background: #f2c24d; color: #000; border-color: #f2c24d; }
        .top-links { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .pill { background: #fff; color: #222; border-radius: 999px; padding: 4px 10px; font-size: 12px; font-weight: 700; }

        .wrap { max-width: 1180px; margin: 18px auto 34px; padding: 0 16px; }
        .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 8px 20px rgba(70,55,24,0.08); overflow: hidden; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 14px; border-bottom: 1px solid var(--line); background: #fffaf0; flex-wrap: wrap; }
        .tools { display: flex; gap: 8px; flex-wrap: wrap; }
        input[type=text], select, textarea { border: 1px solid var(--line); border-radius: 8px; padding: 9px 10px; font-size: 13px; background: #fff; font-family: inherit; }
        input[type=text] { width: 260px; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; border-top: 1px solid #f1ead8; font-size: 13px; text-align: left; vertical-align: middle; }
        th { border-top: none; background: #fffdf7; color: #6f685b; text-transform: uppercase; letter-spacing: 0.04em; font-size: 11px; }
        tr.unread td { font-weight: 700; background: #fffdf3; }
        .tag { display: inline-block; border-radius: 12px; padding: 2px 8px; font-size: 11px; font-weight: 700; background: #efefef; }
        .tag.NEW { background: #fff0e0; color: #b25c00; } .tag.READ { background: #e9eefc; color: #2c4a9a; }
        .tag.REPLIED { background: #e7f6e7; color: #2e7d32; } .tag.GUEST { background: #f3e8ff; color: #6b21a8; }
        .empty { padding: 28px; text-align: center; color: var(--muted); }
        small { color: var(--muted); font-weight: 400; }
        .btn { border: 1px solid #d9cfb6; background: #fff; border-radius: 8px; padding: 6px 10px; font-size: 12px; font-weight: 700; cursor: pointer; margin: 2px 2px 2px 0; text-decoration: none; color: #222; display: inline-block; }
        .btn.ok { background: #e7f6e7; border-color: #9fd29f; } .btn.warn { background: #fff0e0; border-color: #e8b26a; } .btn.bad { background: #fde8e8; border-color: #e39b9b; }
        .btn.main { background: #f2c24d; border-color: #dbac3c; }

        /* detail dialog */
        .overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 50; padding: 16px; }
        .overlay.open { display: flex; }
        .dialog { background: #fff; width: 100%; max-width: 640px; max-height: 92vh; overflow: auto; border-radius: 14px; padding: 22px; }
        .dialog h3 { margin: 0 0 4px; }
        .meta { color: var(--muted); font-size: 13px; margin-bottom: 14px; line-height: 1.5; }
        .body { background: #faf9ee; border: 1px solid var(--line); border-radius: 8px; padding: 12px; white-space: pre-wrap; word-break: break-word; font-size: 14px; line-height: 1.6; margin-bottom: 14px; }
        .reply-box { background: #fff9e6; border-left: 4px solid #f2c24d; border-radius: 6px; padding: 10px 12px; margin-bottom: 14px; white-space: pre-wrap; font-size: 14px; line-height: 1.6; word-break: break-word; }
        textarea { width: 100%; min-height: 120px; resize: vertical; }
        .dlg-actions { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; align-items: center; }
        .dlg-actions .spacer { flex: 1; }
    </style>
    <link rel="stylesheet" href="./css/ui-consistency.css">
</head>
<body>
    <header class="topbar">
        <div style="font-weight: 800; letter-spacing: 0.06em;">ADMIN PORTAL</div>
        <div class="top-links">
            <span id="adminName" class="pill">Admin</span>
            <a href="admin.php">Dashboard</a>
            <a href="admincustomers.php">Customer Records</a>
            <a href="adminproducts.php">Products</a>
            <a href="inventorymanagement.php">Inventory</a>
            <a href="revenue.php">Analytics</a>
            <a href="adminorders.php">Orders</a>
            <a href="adminmessages.php" class="current">Messages</a>
            <a href="adminauditlogs.php">Audit Logs</a>
            <a href="#" onclick="logout();return false;">Logout</a>
        </div>
    </header>

    <main class="wrap">
        <h1 style="margin: 4px 0 6px;">Customer Messages</h1>
        <p style="margin: 0 0 14px; color: #6a6a6a;">Messages sent from the Contact page by guests and logged-in customers. Replies to customers also appear in their notifications.</p>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools">
                    <input id="search" type="text" placeholder="Search name, email or subject">
                    <select id="statusFilter">
                        <option value="">All statuses</option>
                        <option>NEW</option><option>READ</option><option>REPLIED</option><option>ARCHIVED</option>
                    </select>
                </div>
            </div>
            <div style="overflow:auto;">
                <table>
                    <thead><tr><th>From</th><th>Subject</th><th>Topic</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody id="rows"><tr><td colspan="6" class="empty">Loading...</td></tr></tbody>
                </table>
            </div>
        </section>
    </main>

    <div class="overlay" id="overlay">
        <div class="dialog" role="dialog" aria-modal="true" aria-labelledby="dTitle">
            <h3 id="dTitle"></h3>
            <div class="meta" id="dMeta"></div>
            <div class="body" id="dBody"></div>
            <div id="dReplyShown"></div>
            <label for="dReply" style="font-weight:700;font-size:13px;display:block;margin-bottom:6px;" id="dReplyLabel">Your reply</label>
            <textarea id="dReply" maxlength="2000" placeholder="Write your reply..."></textarea>
            <div class="dlg-actions">
                <button class="btn main" id="dSend">Send reply</button>
                <a class="btn" id="dMailto" href="#">Also email</a>
                <button class="btn warn" id="dArchive">Archive</button>
                <button class="btn" id="dUnread">Mark unread</button>
                <span class="spacer"></span>
                <button class="btn bad" id="dDelete">Delete</button>
                <button class="btn" id="dClose">Close</button>
            </div>
        </div>
    </div>

    <script src="./js/notify.js"></script>
    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        if (!token || role !== 'admin') {
            window.location.href = './login.php?next=' + encodeURIComponent('./adminmessages.php');
        }
        document.getElementById('adminName').textContent = sessionStorage.getItem('currentUserFullName') || 'Administrator';
        function authHeader() { return { 'Authorization': 'Bearer ' + token }; }
        function logout() { sessionStorage.clear(); window.location.replace('./login.php?loggedOut=1'); }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
        function toast(m, type) { if (window.ukayToast) ukayToast(m, { type: type || 'success' }); else alert(m); }
        function ask(m, title, ok) { return window.ukayConfirm ? ukayConfirm(m, { title: title, confirmText: ok }) : Promise.resolve(confirm(m)); }

        async function api(url, method, body) {
            const opts = { method: method || 'GET', headers: authHeader() };
            if (body !== undefined) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
            const res = await fetch(url, opts);
            if (res.status === 401 || res.status === 403) { window.location.href = './login.php?next=' + encodeURIComponent('./adminmessages.php'); throw new Error('auth'); }
            if (!res.ok) throw new Error(await res.text() || 'Request failed');
            return res.json();
        }

        let all = [];
        let current = null;

        function fmt(d) { return d ? new Date(d).toLocaleString() : '-'; }

        function render() {
            const q = document.getElementById('search').value.trim().toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const list = all.filter(m =>
                (st ? m.status === st : m.status !== 'ARCHIVED') &&
                (!q || (m.name + ' ' + m.email + ' ' + m.subject).toLowerCase().includes(q)));
            const unread = all.filter(m => m.status === 'NEW').length;
            document.getElementById('count').textContent = list.length + ' shown / ' + all.length + ' total / ' + unread + ' new' + (st ? '' : ' (archived hidden)');
            const tbody = document.getElementById('rows');
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="6" class="empty">No messages found.</td></tr>'; return; }
            tbody.innerHTML = list.map(m =>
                '<tr class="' + (m.status === 'NEW' ? 'unread' : '') + '">' +
                '<td>' + esc(m.name) + (m.isGuest ? ' <span class="tag GUEST">GUEST</span>' : '') + '<br><small>' + esc(m.email) + '</small></td>' +
                '<td>' + esc(m.subject) + '</td><td>' + esc(m.topic) + '</td><td>' + esc(fmt(m.createdAt)) + '</td>' +
                '<td><span class="tag ' + esc(m.status) + '">' + esc(m.status) + '</span></td>' +
                '<td><button class="btn main" onclick="openMsg(' + m.messageId + ')">View / Reply</button></td></tr>').join('');
        }

        async function load() {
            try { all = await api('/api/admin/messages'); render(); }
            catch (e) { document.getElementById('rows').innerHTML = '<tr><td colspan="6" class="empty">Could not load messages. Make sure database/contact_messages.sql has been imported.</td></tr>'; }
        }

        function fillDialog(m) {
            current = m;
            document.getElementById('dTitle').textContent = m.subject;
            document.getElementById('dMeta').innerHTML =
                'From <b>' + esc(m.name) + '</b> &lt;' + esc(m.email) + '&gt;' + (m.isGuest ? ' (guest)' : ' (customer #' + m.userId + ')') +
                '<br>' + esc(m.topic) + ' &middot; ' + esc(fmt(m.createdAt)) + ' &middot; <span class="tag ' + esc(m.status) + '">' + esc(m.status) + '</span>';
            document.getElementById('dBody').textContent = m.message;
            document.getElementById('dReplyShown').innerHTML = m.adminReply
                ? '<div class="reply-box"><b>Your reply &middot; ' + esc(fmt(m.repliedAt)) + '</b><br>' + esc(m.adminReply) + '</div>' : '';
            document.getElementById('dReplyLabel').textContent = m.adminReply ? 'Send a new reply' : 'Your reply';
            document.getElementById('dReply').value = '';
            document.getElementById('dArchive').textContent = m.status === 'ARCHIVED' ? 'Unarchive' : 'Archive';
            document.getElementById('dMailto').href = 'mailto:' + m.email + '?subject=' + encodeURIComponent('Re: ' + m.subject);
        }

        function replaceInList(m) { all = all.map(x => x.messageId === m.messageId ? m : x); }

        async function openMsg(id) {
            let m = all.find(x => x.messageId === id);
            if (!m) return;
            document.getElementById('overlay').classList.add('open');
            fillDialog(m);
            if (m.status === 'NEW') {
                try { m = await api('/api/admin/messages/' + id + '/status?status=READ', 'PUT'); replaceInList(m); fillDialog(m); render(); } catch (e) {}
            }
        }
        function closeDlg() { document.getElementById('overlay').classList.remove('open'); current = null; }

        document.getElementById('dClose').onclick = closeDlg;
        document.getElementById('overlay').addEventListener('click', e => { if (e.target.id === 'overlay') closeDlg(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDlg(); });

        document.getElementById('dSend').onclick = async () => {
            const text = document.getElementById('dReply').value.trim();
            if (!text) { toast('Write a reply first.', 'error'); return; }
            const btn = document.getElementById('dSend'); btn.disabled = true;
            try {
                const m = await api('/api/admin/messages/' + current.messageId + '/reply', 'POST', { reply: text });
                replaceInList(m); fillDialog(m); render();
                toast(m.isGuest ? 'Reply saved. This sender is a guest, so use "Also email" to send it.' : 'Reply sent to the customer.');
            } catch (e) { toast('Could not send reply: ' + e.message, 'error'); }
            btn.disabled = false;
        };
        document.getElementById('dArchive').onclick = async () => {
            const target = current.status === 'ARCHIVED' ? (current.adminReply ? 'REPLIED' : 'READ') : 'ARCHIVED';
            try { const m = await api('/api/admin/messages/' + current.messageId + '/status?status=' + target, 'PUT'); replaceInList(m); render(); closeDlg(); }
            catch (e) { toast('Could not update: ' + e.message, 'error'); }
        };
        document.getElementById('dUnread').onclick = async () => {
            try { const m = await api('/api/admin/messages/' + current.messageId + '/status?status=NEW', 'PUT'); replaceInList(m); render(); closeDlg(); }
            catch (e) { toast('Could not update: ' + e.message, 'error'); }
        };
        document.getElementById('dDelete').onclick = async () => {
            if (!(await ask('Delete this message permanently?', 'Delete message?', 'DELETE'))) return;
            try { await api('/api/admin/messages/' + current.messageId, 'DELETE'); all = all.filter(x => x.messageId !== current.messageId); render(); closeDlg(); toast('Message deleted.'); }
            catch (e) { toast('Could not delete: ' + e.message, 'error'); }
        };

        document.getElementById('search').addEventListener('input', render);
        document.getElementById('statusFilter').addEventListener('change', render);
        load();
    </script>
<script src="./js/back-button.js" data-target=".wrap" data-fallback="./admin.php"></script>
<script src="./js/notifications.js"></script>
</body>
</html>