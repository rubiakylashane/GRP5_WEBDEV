<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin | Uky Uky</title>
    <style>
        .ukp-dialog h3 { margin: 0 0 4px; font-size: 18px; font-weight: 800; }
        .meta { color: var(--muted); font-size: 13px; margin-bottom: 14px; line-height: 1.6; }
        .msg-body { background: var(--cream); border: 1px solid var(--line); border-radius: 10px; padding: 12px 14px; white-space: pre-wrap; word-break: break-word; font-size: 14px; line-height: 1.6; margin-bottom: 14px; }
        .reply-box { background: var(--gold-soft); border-left: 4px solid var(--gold); border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; white-space: pre-wrap; font-size: 14px; line-height: 1.6; word-break: break-word; }
        .ukp-dialog label { display: block; margin-bottom: 6px; font-size: 11px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #6b6551; }
        .ukp-dialog textarea { width: 100%; min-height: 120px; resize: vertical; border: 1px solid var(--line); border-radius: 10px; padding: 10px 12px; font-size: 14px; font-family: inherit; background: #fff; color: var(--ink); }
        .dlg-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; align-items: center; }
        .dlg-actions .spacer { flex: 1; }
        .dlg-actions .btn { height: 38px; padding: 0 16px; font-size: 13px; }

        /* ==== Mobile only. Desktop / tablet layouts above are untouched. ==== */
        @media (max-width: 700px) {
            /* Search and status filter side by side on one row */
            body.admin-shell .panel-head .tools { display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center; justify-content: flex-start; gap: 8px; }
            body.admin-shell .panel-head .tools > .search-wrap { flex: 1 1 0 !important; width: auto; max-width: none; min-width: 0; }
            body.admin-shell .panel-head .tools > select { flex: 0 0 38% !important; width: 38%; min-width: 0; padding: 0 8px; font-size: 13px; text-overflow: ellipsis; }
            body.admin-shell .panel-head .tools input[type="text"], body.admin-shell .panel-head .tools select { height: 44px; }
            body.admin-shell .panel-head .tools input[type="text"] { font-size: 13px; padding-left: 34px; }
        }
        @media (max-width: 600px) {
            /* Reply dialog sits in the middle of the screen */
            body.admin-shell #overlay { align-items: center; justify-content: center; padding: 16px; }
            body.admin-shell #overlay .ukp-dialog { max-height: 88dvh; padding: 18px 16px 16px; border-radius: 16px; }
            .ukp-dialog h3 { font-size: 17px; line-height: 1.3; overflow-wrap: anywhere; }
            .meta { font-size: 12.5px; margin-bottom: 12px; overflow-wrap: anywhere; }
            .msg-body, .reply-box { font-size: 14px; padding: 10px 12px; margin-bottom: 12px; }
            .ukp-dialog textarea { min-height: 110px; }

            /* Buttons: Send reply on top (full width), then pairs, Close last (full width) */
            body.admin-shell .dlg-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px; }
            body.admin-shell .dlg-actions .spacer { display: none; }
            body.admin-shell .dlg-actions .btn { width: 100%; height: 44px; padding: 0 10px; font-size: 13px; white-space: nowrap; }
            body.admin-shell .dlg-actions #dSend { grid-column: 1 / -1; font-size: 14px; }
            body.admin-shell .dlg-actions #dClose { grid-column: 1 / -1; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('messages'); ?>
        <h1>Messages</h1>
        <p>Messages sent from the Contact page by guests and logged-in customers. Replies to customers also appear in their notifications.</p>
        <div class="summary" aria-label="Message summary">
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></div><div><div class="stat-label">Total messages</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"/><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"/></svg></div><div><div class="stat-label">New</div><div class="stat-value" id="sumNew">-</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></div><div><div class="stat-label">Read</div><div class="stat-value" id="sumRead">-</div></div></div>
            <div class="stat-card"><div class="stat-icon sold"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg></div><div><div class="stat-label">Replied</div><div class="stat-value" id="sumReplied">-</div></div></div>
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/></svg></div><div><div class="stat-label">Archived</div><div class="stat-value" id="sumArchived">-</div></div></div>
        </div>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools">
                    <div class="search-wrap" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input id="search" type="text" placeholder="Search name, email or subject" aria-label="Search messages" autocomplete="off">
                    </div>
                    <select id="statusFilter" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option>NEW</option><option>READ</option><option>REPLIED</option><option>ARCHIVED</option>
                    </select>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>From</th><th>Subject</th><th>Topic</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody id="rows"><tr><td colspan="6" class="empty">Loading...</td></tr></tbody>
                </table>
            </div>
        </section>
    <?php admin_close(); ?>

    <div class="ukp-overlay" id="overlay">
        <div class="ukp-dialog wide" role="dialog" aria-modal="true" aria-labelledby="dTitle">
            <h3 id="dTitle"></h3>
            <div class="meta" id="dMeta"></div>
            <div class="msg-body" id="dBody"></div>
            <div id="dReplyShown"></div>
            <label for="dReply" id="dReplyLabel">Your reply</label>
            <textarea id="dReply" maxlength="2000" placeholder="Write your reply..."></textarea>
            <div class="dlg-actions">
                <button class="btn ok" id="dSend">Send reply</button>
                <a class="btn" id="dMailto" href="#" title="Opens your own email app. Only needed if the automatic email failed.">Email manually</a>
                <button class="btn warn" id="dArchive">Archive</button>
                <button class="btn" id="dUnread">Mark unread</button>
                <span class="spacer"></span>
                <button class="btn bad" id="dDelete">Delete</button>
                <button class="btn" id="dClose">Close</button>
            </div>
        </div>
    </div>

    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        if (!token || role !== 'admin') {
            window.location.href = './login.php?next=' + encodeURIComponent('./adminmessages.php');
        }
        document.getElementById('adminName').textContent = sessionStorage.getItem('currentUserFullName') || 'Administrator';
        function authHeader() { return { 'Authorization': 'Bearer ' + token }; }
        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
        function toast(m, type) { ukayToast(m, { type: type || 'success' }); }
        function ask(m, title, ok) { return ukayConfirm(m, { title: title, confirmText: ok }); }

        async function api(url, method, body) {
            const opts = { method: method || 'GET', headers: authHeader() };
            if (body !== undefined) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
            const res = await fetch(url, opts);
            if (res.status === 401 || res.status === 403) { window.location.href = './login.php?next=' + encodeURIComponent('./adminmessages.php'); throw new Error('auth'); }
            if (!res.ok) throw new Error(await res.text() || 'Request failed');
            return res.json();
        }

        // The server sends long lists in chunks; keep asking until a short chunk comes back, so no old record is cut off.
        async function fetchAll(url, size) {
            size = size || 500;
            const rows = [];
            for (let offset = 0; ; offset += size) {
                const part = await api(url + (url.indexOf('?') < 0 ? '?' : '&') + 'limit=' + size + '&offset=' + offset);
                rows.push(...part);
                if (part.length < size) break;
            }
            return rows;
        }

        let all = [];
        let current = null;

        function fmt(d) { return d ? new Date(d).toLocaleString() : '-'; }

        function renderSummary() {
            const n = st => all.filter(m => m.status === st).length;
            document.getElementById('sumTotal').textContent = all.length;
            document.getElementById('sumNew').textContent = n('NEW');
            document.getElementById('sumRead').textContent = n('READ');
            document.getElementById('sumReplied').textContent = n('REPLIED');
            document.getElementById('sumArchived').textContent = n('ARCHIVED');
        }
        function render() {
            renderSummary();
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
                '<td><button class="btn ok" onclick="openMsg(' + m.messageId + ')">View / Reply</button></td></tr>').join('');
        }

        async function load() {
            try { all = await fetchAll('/api/admin/messages'); render(); }
            catch (e) { document.getElementById('rows').innerHTML = '<tr><td colspan="6" class="empty">Could not load messages. Make sure database/schema.sql has been imported.</td></tr>'; }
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
            if (current.adminReply && !(await ask('This message has already been replied to. Send another reply? The customer will be emailed again.', 'Send another reply?', 'SEND'))) return;
            const btn = document.getElementById('dSend'); btn.disabled = true;
            try {
                const m = await api('/api/admin/messages/' + current.messageId + '/reply', 'POST', { reply: text });
                replaceInList(m); fillDialog(m); render();
                if (m.emailed) toast('Reply saved and emailed to ' + m.email + (m.isGuest ? '.' : ' (they also see it in their account).'));
                else toast('Reply saved, but the email could not be sent. Use "Email manually" to send it yourself.', 'error');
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
        if (token && role === 'admin') load();
    </script>
<?php admin_scripts(); ?>
</body>
</html>