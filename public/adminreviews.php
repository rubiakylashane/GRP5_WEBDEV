<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews | Admin | Uky Uky</title>
    <style>
        /* ---------- status tags + stars ---------- */
        .tag.PUBLISHED { background: var(--gold); color: var(--charcoal); border-color: var(--gold-hover); }
        .tag.HIDDEN { background: var(--danger-soft); color: var(--danger); border-color: #f0c4c0; }
        .tag.REPORTED { background: var(--danger-soft); color: var(--danger); border-color: #f0c4c0; }
        .stars { color: #f2b705; letter-spacing: 1px; white-space: nowrap; }
        .stars .off { color: #d9d6c9; }

        /* ---------- summary boxes (click one to filter the list) ---------- */
        body.admin-shell .stat-btn { width: 100%; font: inherit; color: inherit; text-align: left; cursor: pointer; -webkit-appearance: none; appearance: none; transition: border-color .15s, box-shadow .15s, transform .15s; }
        body.admin-shell .stat-btn:hover { border-color: var(--gold-hover); transform: translateY(-1px); }
        body.admin-shell .stat-btn:focus-visible { outline: 2px solid var(--gold-hover); outline-offset: 2px; }
        body.admin-shell .stat-btn.active { border-color: var(--gold-hover); box-shadow: 0 0 0 3px rgba(251, 206, 96, .35), 0 6px 18px rgba(58, 46, 25, .06); }
        body.admin-shell .stat-btn > div:last-child { min-width: 0; }
        .stat-sub { margin-top: 3px; font-size: 12px; line-height: 1.3; color: var(--muted); }
        .stat-value.alert { color: var(--danger); }

        /* ---------- review table (wide screens) ---------- */
        .rv-panel { container-type: inline-size; container-name: rvp; }
        body.admin-shell .rv-table th, body.admin-shell .rv-table td { padding: 14px 16px; }
        .rv-table .c-prod { width: 24%; min-width: 200px; }
        .rv-table .c-cust { width: 20%; min-width: 170px; }
        .rv-table .c-review { min-width: 240px; }
        .rv-table .c-status { width: 1%; white-space: nowrap; }
        .rv-table .c-action { width: 1%; white-space: nowrap; text-align: right; }
        @container rvp (min-width: 960px) {
            body.admin-shell .rv-table tr.unread > td:first-child { box-shadow: inset 4px 0 0 var(--gold); }
        }
        .prod { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .prod img { width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid var(--line); flex: none; background: #f5f1e7; }
        .prod span { font-weight: 700; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; overflow-wrap: anywhere; }
        .who { font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
        .mail { display: block; max-width: 190px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .rv-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 2px 8px; margin-bottom: 4px; font-size: 12px; color: var(--muted); }
        .rv-meta .edited { font-style: italic; }
        .snippet { font-weight: 400; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word; }
        .tags { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; }
        body.admin-shell .rv-btn { min-width: 84px; height: 34px; white-space: nowrap; }

        /* ---------- review cards: used whenever the panel itself is narrower than the table needs
           (phones, tablets, and laptops with the sidebar open) ---------- */
        @container rvp (max-width: 959px) {
            body.admin-shell .rv-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
            body.admin-shell .panel .table-scroll > table.rv-table { display: block; min-width: 0; }
            body.admin-shell .rv-table tbody { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr)); gap: 14px; padding: 16px; background: var(--cream); }
            body.admin-shell .rv-table tr.rv-row { display: grid; grid-template-columns: minmax(0, 1fr) auto; grid-template-areas: "prod stat" "cust cust" "text text" "act act"; grid-template-rows: auto auto 1fr auto; gap: 10px 12px; padding: 14px; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 2px 8px rgba(58, 46, 25, .05); }
            body.admin-shell .rv-table tr.rv-row.unread { background: #fffbea; border-left: 4px solid var(--gold); }
            body.admin-shell .rv-table tr.rv-row > td { display: block; padding: 0; border: 0; min-width: 0; width: auto; background: transparent; box-shadow: none; white-space: normal; text-align: left; }
            body.admin-shell .rv-table tr.rv-row > td.c-prod { grid-area: prod; }
            body.admin-shell .rv-table tr.rv-row > td.c-status { grid-area: stat; justify-self: end; }
            body.admin-shell .rv-table tr.rv-row > td.c-cust { grid-area: cust; padding-top: 10px; border-top: 1px dashed var(--line); }
            body.admin-shell .rv-table tr.rv-row > td.c-review { grid-area: text; }
            body.admin-shell .rv-table tr.rv-row > td.c-action { grid-area: act; }
            body.admin-shell .rv-table .tags { align-items: flex-end; }
            body.admin-shell .rv-table .mail { max-width: none; }
            body.admin-shell .rv-table .snippet { -webkit-line-clamp: 3; }
            body.admin-shell .rv-table .rv-btn { width: 100%; height: 42px; }
            body.admin-shell .rv-table tr.empty-row { display: block; grid-column: 1 / -1; padding: 0; background: transparent; border: 0; box-shadow: none; }
            body.admin-shell .rv-table tr.empty-row > td { padding: 28px 12px; text-align: center; }
        }

        /* ---------- review dialog ---------- */
        .ukp-dialog.rv { --dp: 24px; padding: var(--dp); max-width: 720px; }
        .dlg-head { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 16px; }
        .dlg-img { width: 60px; height: 60px; border-radius: 12px; object-fit: cover; border: 1px solid var(--line); flex: none; background: #f5f1e7; }
        .dlg-title { flex: 1; min-width: 0; }
        .ukp-dialog h3 { margin: 0 0 6px; font-size: 18px; font-weight: 800; line-height: 1.3; overflow-wrap: anywhere; }
        .dlg-sub { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 10px; font-size: 13px; color: var(--muted); }
        .dlg-x { flex: none; width: 36px; height: 36px; display: grid; place-items: center; padding: 0; margin: -4px -6px 0 0; border: 0; border-radius: 10px; background: transparent; color: var(--ink); cursor: pointer; }
        .dlg-x:hover, .dlg-x:focus-visible { background: var(--hover); outline: none; }
        .dlg-x svg { width: 18px; height: 18px; }
        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px; }
        .meta-box { background: var(--cream); border: 1px solid var(--line); border-radius: 10px; padding: 10px 12px; min-width: 0; }
        .meta-box .k { margin-bottom: 3px; font-size: 11px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #6b6551; }
        .meta-box .v { font-size: 14px; font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
        .meta-box .s { margin-top: 1px; font-size: 12px; color: var(--muted); overflow-wrap: anywhere; }
        .rv-body { background: #fff; border: 1px solid var(--line); border-left: 4px solid var(--gold); border-radius: 10px; padding: 12px 14px; white-space: pre-wrap; word-break: break-word; font-size: 14px; line-height: 1.6; margin-bottom: 14px; max-height: 240px; overflow: auto; }
        .notice { border-left: 4px solid var(--gold); background: var(--gold-soft); border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; font-size: 13px; line-height: 1.5; }
        .notice.bad { border-left-color: var(--danger); background: var(--danger-soft); }
        .notice ul { margin: 6px 0 0 18px; padding: 0; }
        .ukp-dialog label { display: block; margin-bottom: 6px; font-size: 11px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #6b6551; }
        .ukp-dialog select, .ukp-dialog textarea { width: 100%; border: 1px solid var(--line); border-radius: 10px; padding: 10px 12px; font-size: 14px; font-family: inherit; background: #fff; margin-bottom: 10px; }
        .ukp-dialog textarea { min-height: 70px; resize: vertical; }
        .hint { font-size: 12px; color: var(--muted); margin: -4px 0 10px; }
        /* action bar stays visible at the bottom while a long review scrolls */
        .dlg-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; position: sticky; bottom: calc(var(--dp) * -1); margin: 14px calc(var(--dp) * -1) calc(var(--dp) * -1); padding: 12px var(--dp); background: #fff; border-top: 1px solid var(--line); }
        .dlg-actions .spacer { flex: 1; }
        body.admin-shell .dlg-actions .btn { height: 38px; padding: 0 16px; font-size: 13px; }

        @media (max-width: 700px) {
            body.admin-shell .panel-head .tools { display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; gap: 8px; }
            body.admin-shell .panel-head .tools > .search-wrap { flex: 1 1 100% !important; width: auto; max-width: none; min-width: 0; }
            body.admin-shell .panel-head .tools > select { flex: 1 1 0 !important; min-width: 0; font-size: 13px; }
            body.admin-shell .rv-stats .stat-sub { display: none; }
        }
        @media (max-width: 600px) {
            body.admin-shell #overlay { align-items: flex-end; justify-content: center; padding: 0; }
            body.admin-shell #overlay .ukp-dialog.rv { --dp: 16px; max-width: none; max-height: 92vh; max-height: 92dvh; border-radius: 18px 18px 0 0; }
            .dlg-img { width: 48px; height: 48px; }
            .meta-grid { grid-template-columns: 1fr; gap: 8px; }
            .rv-body { max-height: 30vh; }
            body.admin-shell .dlg-actions { padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px)); }
            body.admin-shell .dlg-actions .spacer, body.admin-shell .dlg-actions #dClose { display: none; }
            body.admin-shell .dlg-actions .btn { flex: 1 1 140px; height: 44px; padding: 0 10px; white-space: nowrap; }
        }
        @media (prefers-reduced-motion: reduce) { body.admin-shell .stat-btn { transition: none; } body.admin-shell .stat-btn:hover { transform: none; } }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('reviews'); ?>
        <h1>Reviews</h1>
        <p>Every product review from customers. New and edited reviews wait for your approval before they appear in the shop, and reviews reported by customers are flagged too. Both show up under <b>Needs attention</b>. Hiding a review removes it from the shop and tells the customer why; nothing is erased unless you delete it permanently.</p>
        <div class="summary cols-4 rv-stats" aria-label="Review summary - select a box to filter the list">
            <button type="button" class="stat-card stat-btn" data-filter="" aria-pressed="false"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div><div><div class="stat-label">Total reviews</div><div class="stat-value" id="sumTotal">-</div><div class="stat-sub">all reviews, any status</div></div></button>
            <button type="button" class="stat-card stat-btn" data-filter="ATTENTION" aria-pressed="false"><div class="stat-icon deleted"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg></div><div><div class="stat-label">Needs attention</div><div class="stat-value" id="sumAttention">-</div><div class="stat-sub">held or reported</div></div></button>
            <button type="button" class="stat-card stat-btn" data-filter="PUBLISHED" aria-pressed="false"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div><div><div class="stat-label">Published</div><div class="stat-value" id="sumPublished">-</div><div class="stat-sub">visible in the shop</div></div></button>
            <button type="button" class="stat-card stat-btn" data-filter="HIDDEN" aria-pressed="false"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg></div><div><div class="stat-label">Hidden</div><div class="stat-value" id="sumHidden">-</div><div class="stat-sub">removed from the shop</div></div></button>
        </div>
        <section class="panel rv-panel">
            <div class="panel-head">
                <strong id="count" aria-live="polite">Loading...</strong>
                <div class="tools">
                    <div class="search-wrap" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input id="search" type="text" placeholder="Search product, customer or review text" aria-label="Search reviews" autocomplete="off">
                    </div>
                    <select id="statusFilter" aria-label="Filter by status">
                        <option value="ATTENTION">Needs attention</option>
                        <option value="">All reviews</option>
                        <option value="PUBLISHED">Published</option>
                        <option value="PENDING">Waiting for approval</option>
                        <option value="HIDDEN">Hidden</option>
                    </select>
                    <select id="ratingFilter" aria-label="Filter by rating">
                        <option value="">Any rating</option>
                        <option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option>
                    </select>
                </div>
            </div>
            <div class="table-scroll">
                <table class="rv-table">
                    <thead><tr><th class="c-prod">Product</th><th class="c-cust">Customer</th><th class="c-review">Review</th><th class="c-status">Status</th><th class="c-action">Action</th></tr></thead>
                    <tbody id="rows"><tr class="empty-row"><td colspan="5" class="empty">Loading...</td></tr></tbody>
                </table>
            </div>
        </section>
    <?php admin_close(); ?>

    <div class="ukp-overlay" id="overlay">
        <div class="ukp-dialog wide rv" role="dialog" aria-modal="true" aria-labelledby="dTitle">
            <div class="dlg-head">
                <img class="dlg-img" id="dImg" src="./images/item1.jpg" alt="">
                <div class="dlg-title">
                    <h3 id="dTitle"></h3>
                    <div class="dlg-sub" id="dSub"></div>
                </div>
                <button type="button" class="dlg-x" id="dX" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
            </div>
            <div class="meta-grid" id="dMeta"></div>
            <div class="rv-body" id="dBody"></div>
            <div id="dNotices"></div>
            <div id="dHideBox">
                <label for="dReasonPick">Reason for hiding (the customer will see this)</label>
                <select id="dReasonPick">
                    <option value="">Choose a reason...</option>
                    <option>Offensive or abusive language</option>
                    <option>Spam or advertising</option>
                    <option>Contains personal information</option>
                    <option>Not about this product</option>
                    <option>Fake or misleading review</option>
                    <option value="__other">Other (write below)</option>
                </select>
                <textarea id="dReason" maxlength="255" placeholder="Reason shown to the customer"></textarea>
            </div>
            <div class="dlg-actions">
                <button class="btn ok" id="dApprove">Approve</button>
                <button class="btn" id="dDismiss">Keep review</button>
                <button class="btn warn" id="dHide">Hide review</button>
                <span class="spacer"></span>
                <button class="btn bad" id="dDelete">Delete permanently</button>
                <button class="btn" id="dClose">Close</button>
            </div>
        </div>
    </div>

    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        if (!token || role !== 'admin') {
            window.location.href = './login.php?next=' + encodeURIComponent('./adminreviews.php');
        }
        document.getElementById('adminName').textContent = sessionStorage.getItem('currentUserFullName') || 'Administrator';
        function authHeader() { return { 'Authorization': 'Bearer ' + token }; }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
        function toast(m, type) { ukayToast(m, { type: type || 'success' }); }
        function ask(m, title, ok) { return ukayConfirm(m, { title: title, confirmText: ok }); }
        function fmt(d) { return d ? new Date(d).toLocaleString() : '-'; }
        function fmtDate(d) { return d ? new Date(d).toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' }) : '-'; }
        function fmtTime(d) { return d ? new Date(d).toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' }) : ''; }
        function statusTag(r) { return '<span class="tag ' + esc(r.status) + '">' + (r.status === 'PENDING' ? 'HELD' : esc(r.status)) + '</span>'; }
        function stars(n) { return '<span class="stars">' + '★'.repeat(n) + '<span class="off">' + '★'.repeat(5 - n) + '</span></span>'; }

        async function api(url, method, body) {
            const opts = { method: method || 'GET', headers: authHeader() };
            if (body !== undefined) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
            const res = await fetch(url, opts);
            if (res.status === 401 || res.status === 403) { window.location.href = './login.php?next=' + encodeURIComponent('./adminreviews.php'); throw new Error('auth'); }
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
        const needsAttention = r => r.status === 'PENDING' || r.openReports > 0;

        function renderSummary() {
            const att = all.filter(needsAttention).length;
            document.getElementById('sumTotal').textContent = all.length;
            document.getElementById('sumAttention').textContent = att;
            document.getElementById('sumAttention').classList.toggle('alert', att > 0);
            document.getElementById('sumPublished').textContent = all.filter(r => r.status === 'PUBLISHED').length;
            document.getElementById('sumHidden').textContent = all.filter(r => r.status === 'HIDDEN').length;
            // highlight the box that matches the current status filter
            const st = document.getElementById('statusFilter').value;
            document.querySelectorAll('.stat-btn').forEach(b => {
                const on = b.dataset.filter === st;
                b.classList.toggle('active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        }
        function rowHtml(r) {
            return '<tr class="rv-row' + (needsAttention(r) ? ' unread' : '') + '">' +
                '<td class="c-prod"><div class="prod"><img src="' + esc(r.productImage || './images/item1.jpg') + '" alt="" onerror="this.src=\'./images/item1.jpg\'"><span>' + esc(r.productName) + '</span></div></td>' +
                '<td class="c-cust"><div class="who">' + esc(r.username || r.reviewer) + '</div><small class="mail">Public: ' + esc(r.publicName) + '</small><br><small class="mail" title="' + esc(r.email) + '">' + esc(r.email) + '</small></td>' +
                '<td class="c-review"><div class="rv-meta">' + stars(r.rating) + '<span>' + esc(fmtDate(r.createdAt)) + ' &middot; ' + esc(fmtTime(r.createdAt)) + '</span>' + (r.editedAt ? '<span class="edited">edited</span>' : '') + '</div>' +
                    '<div class="snippet">' + esc(r.comment) + '</div></td>' +
                '<td class="c-status"><div class="tags">' + statusTag(r) +
                    (r.openReports ? '<span class="tag REPORTED">' + r.openReports + ' report' + (r.openReports > 1 ? 's' : '') + '</span>' : '') + '</div></td>' +
                '<td class="c-action"><button class="btn ok rv-btn" onclick="openReview(' + r.reviewId + ')">Review</button></td></tr>';
        }
        function render() {
            renderSummary();
            const q = document.getElementById('search').value.trim().toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const rt = document.getElementById('ratingFilter').value;
            const list = all.filter(r =>
                (st === 'ATTENTION' ? needsAttention(r) : (!st || r.status === st)) &&
                (!rt || String(r.rating) === rt) &&
                (!q || (r.productName + ' ' + r.reviewer + ' ' + r.email + ' ' + r.comment).toLowerCase().includes(q)));
            // reported / held first, then newest
            list.sort((a, b) => (needsAttention(b) - needsAttention(a)) || (b.reviewId - a.reviewId));
            document.getElementById('count').textContent = list.length + ' shown / ' + all.length + ' total';
            const tbody = document.getElementById('rows');
            if (!list.length) { tbody.innerHTML = '<tr class="empty-row"><td colspan="5" class="empty">' + (st === 'ATTENTION' ? 'Nothing needs your attention right now.' : 'No reviews found.') + '</td></tr>'; return; }
            tbody.innerHTML = list.map(rowHtml).join('');
        }

        async function load() {
            try { all = await fetchAll('/api/admin/reviews'); render(); }
            catch (e) { document.getElementById('rows').innerHTML = '<tr class="empty-row"><td colspan="5" class="empty">Could not load reviews. Make sure database/schema.sql has been imported.</td></tr>'; }
        }

        function fillDialog(r) {
            current = r;
            document.getElementById('dTitle').textContent = r.productName;
            const img = document.getElementById('dImg');
            img.onerror = function () { this.onerror = null; this.src = './images/item1.jpg'; };
            img.src = r.productImage || './images/item1.jpg';
            document.getElementById('dSub').innerHTML = stars(r.rating) + statusTag(r) +
                (r.openReports ? '<span class="tag REPORTED">' + r.openReports + ' report' + (r.openReports > 1 ? 's' : '') + '</span>' : '');
            document.getElementById('dMeta').innerHTML =
                '<div class="meta-box"><div class="k">Customer</div><div class="v">' + esc(r.reviewer) + '</div><div class="s">' + esc(r.email) + ' &middot; #' + esc(r.userId) + '</div><div class="s">Shown to the public as: ' + esc(r.publicName) + (r.showUsername ? ' (username shown)' : ' (hidden by customer)') + '</div></div>' +
                '<div class="meta-box"><div class="k">Posted</div><div class="v">' + esc(fmt(r.createdAt)) + '</div>' + (r.editedAt ? '<div class="s">Edited ' + esc(fmt(r.editedAt)) + '</div>' : '') + '</div>';
            document.getElementById('dBody').textContent = r.comment || '';
            let n = '';
            if (r.status === 'PENDING') n += '<div class="notice"><b>Waiting for approval</b>' + (r.moderationReason ? ' (flagged: ' + esc(r.moderationReason) + ')' : '') + '. It is not visible in the shop until you approve it.</div>';
            if (r.status === 'HIDDEN') n += '<div class="notice bad"><b>Hidden</b>' + (r.moderatedBy ? ' by ' + esc(r.moderatedBy) : '') + (r.moderatedAt ? ' on ' + esc(fmt(r.moderatedAt)) : '') + '.<br>Reason shown to the customer: ' + esc(r.moderationReason || '-') + '</div>';
            if (r.openReports) {
                n += '<div class="notice bad"><b>' + r.openReports + ' open report' + (r.openReports > 1 ? 's' : '') + ':</b><ul>' +
                    r.reports.map(x => '<li>' + esc(x.label) + (x.details ? ' &ndash; &ldquo;' + esc(x.details) + '&rdquo;' : '') + ' <small>(' + esc(x.reporter) + ', ' + esc(fmt(x.at)) + ')</small></li>').join('') + '</ul></div>';
            }
            document.getElementById('dNotices').innerHTML = n;
            document.getElementById('dReasonPick').value = '';
            document.getElementById('dReason').value = '';
            const hidden = r.status === 'HIDDEN';
            document.getElementById('dHideBox').style.display = hidden ? 'none' : '';
            document.getElementById('dHide').style.display = hidden ? 'none' : '';
            document.getElementById('dApprove').style.display = r.status === 'PUBLISHED' ? 'none' : '';
            document.getElementById('dApprove').textContent = hidden ? 'Restore review' : 'Approve';
            document.getElementById('dDismiss').style.display = r.openReports ? '' : 'none';
            document.getElementById('dDelete').style.display = hidden ? '' : 'none';
        }
        function replaceInList(r) { all = all.map(x => x.reviewId === r.reviewId ? r : x); }
        let lastFocus = null;
        function openReview(id) {
            const r = all.find(x => x.reviewId === id);
            if (!r) return;
            lastFocus = document.activeElement;
            fillDialog(r);
            document.getElementById('overlay').classList.add('open');
            document.body.style.overflow = 'hidden';
            document.getElementById('dX').focus();
        }
        function closeDlg() {
            document.getElementById('overlay').classList.remove('open');
            document.body.style.overflow = '';
            current = null;
            if (lastFocus && lastFocus.focus && document.contains(lastFocus)) lastFocus.focus();
            lastFocus = null;
        }

        document.getElementById('dClose').onclick = closeDlg;
        document.getElementById('dX').onclick = closeDlg;
        document.getElementById('overlay').addEventListener('click', e => { if (e.target.id === 'overlay') closeDlg(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDlg(); });
        document.getElementById('dReasonPick').onchange = function () {
            if (this.value && this.value !== '__other') document.getElementById('dReason').value = this.value;
            if (this.value === '__other') { document.getElementById('dReason').value = ''; document.getElementById('dReason').focus(); }
        };

        async function moderate(action, extra, doneMsg) {
            try {
                const r = await api('/api/admin/reviews/' + current.reviewId + '/moderate', 'PUT', Object.assign({ action: action }, extra || {}));
                replaceInList(r); render(); closeDlg(); toast(doneMsg);
            } catch (e) { toast('Could not update: ' + e.message, 'error'); }
        }
        document.getElementById('dApprove').onclick = () =>
            moderate('approve', {}, current.status === 'HIDDEN' ? 'Review restored.' : 'Review approved.');
        document.getElementById('dDismiss').onclick = () =>
            moderate('dismiss', {}, 'Reports dismissed. The review stays published.');
        document.getElementById('dHide').onclick = async () => {
            const reason = document.getElementById('dReason').value.trim();
            if (!reason) { toast('Choose or write a reason first. The customer will see it.', 'error'); return; }
            if (!(await ask('Hide this review? It will disappear from the shop and the customer will be told why.', 'Hide review?', 'HIDE'))) return;
            moderate('hide', { reason: reason }, 'Review hidden. The customer was notified.');
        };
        document.getElementById('dDelete').onclick = async () => {
            if (!(await ask('Delete this review permanently? This cannot be undone, and the customer will be able to review the item again.', 'Delete review?', 'DELETE'))) return;
            try {
                await api('/api/admin/reviews/' + current.reviewId, 'DELETE');
                all = all.filter(x => x.reviewId !== current.reviewId); render(); closeDlg(); toast('Review deleted.');
            } catch (e) { toast('Could not delete: ' + e.message, 'error'); }
        };

        document.querySelectorAll('.stat-btn').forEach(b => b.addEventListener('click', () => {
            document.getElementById('statusFilter').value = b.dataset.filter;
            render();
        }));
        document.getElementById('search').addEventListener('input', render);
        document.getElementById('statusFilter').addEventListener('change', render);
        document.getElementById('ratingFilter').addEventListener('change', render);
        if (token && role === 'admin') load();
    </script>
<?php admin_scripts(); ?>
</body>
</html>