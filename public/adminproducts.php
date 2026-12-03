<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Products</title>
    <style>
        /* Palette = admin shell: cream #faf9ee, charcoal #1d1d1d, gold #fbce60, line #e8e2d0 */
        :root {
            --card: #fff; --line: #e8e2d0; --ink: #1f1f1f; --muted: #6b6b6b;
            --gold: #fbce60; --gold-hover: #f2b73a; --gold-soft: #fff3cf;
            --cream: #faf9ee; --hover: #f4f1e4; --charcoal: #1d1d1d; --danger: #b3261e; --danger-soft: #fdeaea;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Segoe UI, sans-serif; color: var(--ink); }

        /* ---- Summary cards ---- */
        .summary { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 16px; margin: 0 0 18px; }
        .stat-card { display: flex; align-items: center; gap: 14px; padding: 16px 18px; background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 6px 18px rgba(58, 46, 25, .06); min-width: 0; }
        .stat-icon { flex: none; width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 18px; background: var(--gold-soft); color: var(--charcoal); }
        .stat-icon.available { background: var(--gold); }
        .stat-icon.draft { background: var(--hover); color: var(--muted); }
        .stat-icon.sold { background: var(--charcoal); color: var(--gold); }
        .stat-icon.deleted { background: var(--danger-soft); color: var(--danger); }
        .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; }
        .stat-value { font-size: 26px; font-weight: 800; line-height: 1.1; margin-top: 2px; }
        @media (max-width: 1200px) { .summary { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 700px) { .summary { grid-template-columns: repeat(2, minmax(0, 1fr)); } .stat-card { padding: 14px; gap: 10px; } .stat-icon { width: 38px; height: 38px; font-size: 16px; } .stat-value { font-size: 22px; } }

        /* ---- Panel + toolbar ---- */
        .panel { background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 6px 18px rgba(58, 46, 25, .06); overflow: hidden; }
        .panel-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px 16px; padding: 16px 20px; border-bottom: 1px solid var(--line); background: var(--cream); }
        .panel-head strong { font-size: 15px; }
        .tools { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 10px; flex: 1 1 auto; }
        .search-wrap { position: relative; display: flex; align-items: center; flex: 1 1 240px; max-width: 360px; }
        .search-wrap svg { position: absolute; left: 12px; width: 16px; height: 16px; color: #8a8372; pointer-events: none; }
        .tools input[type="text"], .tools select { height: 38px; border: 1px solid var(--line); border-radius: 10px; padding: 0 12px; font-size: 13px; background: #fff; color: var(--ink); font-family: inherit; }
        .tools input[type="text"] { width: 100%; padding-left: 36px; }
        .tools select { cursor: pointer; min-width: 150px; }
        .tools input:focus, .tools select:focus { outline: none; border-color: var(--gold-hover); box-shadow: 0 0 0 3px rgba(251, 206, 96, .35); }
        .add-btn { height: 38px; padding: 0 18px !important; font-size: 13px !important; margin: 0; }

        /* ---- Table ---- */
        .table-scroll { overflow-x: auto; }
        .ad-main .panel .table-scroll table { min-width: 860px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 18px; border-top: 1px solid #f0ecdc; font-size: 13px; text-align: left; vertical-align: middle; }
        th { border-top: none; background: #fbf8ec; color: #6b6551; text-transform: uppercase; letter-spacing: .05em; font-size: 11px; font-weight: 800; padding-top: 12px; padding-bottom: 12px; }
        tbody tr:hover td { background: #fdfbf3; }
        th:nth-child(1) { width: 36%; }
        .item-cell { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .thumb { flex: none; width: 54px; height: 54px; object-fit: cover; border-radius: 10px; border: 1px solid var(--line); background: var(--cream); }
        .item-name { font-weight: 700; font-size: 14px; line-height: 1.3; }
        .cat-pill { display: inline-block; padding: 3px 11px; border-radius: 999px; background: var(--hover); color: #4a4a4a; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .price { font-weight: 800; white-space: nowrap; }
        .empty { padding: 36px 20px; text-align: center; color: var(--muted); }

        /* ---- Status tags (gold / cream / charcoal, red only for deleted) ---- */
        .tag { display: inline-block; border-radius: 999px; padding: 4px 11px; font-size: 11px; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; background: var(--hover); color: var(--muted); border: 1px solid transparent; }
        .tag.available { background: var(--gold); color: var(--charcoal); border-color: var(--gold-hover); }
        .tag.draft { background: var(--hover); color: #6b6551; border-color: var(--line); }
        .tag.sold { background: var(--charcoal); color: var(--gold); }
        .tag.new { background: #e3f4e8; color: #17653a; border-color: #b9dfc6; margin-left: 4px; }
        .stat-icon.new { background: #e3f4e8; color: #17653a; }
        a.stat-link { text-decoration: none; color: inherit; }
        a.stat-link:hover { border-color: var(--gold-hover); }
        .tag.deleted { background: var(--danger-soft); color: var(--danger); border-color: #f0c4c0; }
        .lock-note { display: block; margin-top: 4px; font-size: 11px; color: var(--muted); }

        /* ---- Row actions ---- */
        .row-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .row-actions .btn { margin: 0; }
        .btn:disabled { opacity: .45; cursor: not-allowed; }
        @media (max-width: 600px) { .tools { justify-content: stretch; } .search-wrap { max-width: none; flex-basis: 100%; } .tools select { flex: 1 1 140px; } .add-btn { flex: 1 1 100%; justify-content: center; } }

        /* Desktop: the compact meta line and the arrow are only used on phones */
        .item-info { min-width: 0; flex: 1 1 auto; }
        .item-meta, .row-toggle { display: none; }

        /* ---- Phones & small tablets: tidy product list, tap a product to show its details + buttons ---- */
        @media (max-width: 700px) {
            /* Toolbar: [ search ........ ][ + ]  then  [ category ][ status ] */
            body.admin-shell .tools { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) 44px; gap: 10px; align-items: center; }
            body.admin-shell .tools .search-wrap { grid-column: 1 / 3; grid-row: 1; max-width: none; min-width: 0; }
            body.admin-shell .tools #categoryFilter { grid-column: 1 / 2; grid-row: 2; }
            body.admin-shell .tools #statusFilter { grid-column: 2 / 4; grid-row: 2; }
            body.admin-shell .tools .add-btn { grid-column: 3; grid-row: 1; width: 44px; height: 44px; padding: 0 !important; font-size: 16px !important; border-radius: 10px; }
            body.admin-shell .tools .add-btn .add-label { display: none; }
            body.admin-shell .tools input[type="text"], body.admin-shell .tools select { height: 44px; font-size: 16px; min-width: 0; width: 100%; } /* 16px stops iOS zooming in */

            /* List */
            body.admin-shell .ad-main .panel .table-scroll > table.prod-table { min-width: 0; display: block; }
            .prod-table thead { display: none; }
            .prod-table tbody { display: block; }
            body.admin-shell .prod-table tbody tr { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 14px; padding: 0; border-top: 1px solid #f0ecdc; }
            body.admin-shell .prod-table tbody tr:first-child { border-top: 0; }
            body.admin-shell .prod-table td { display: block; padding: 0; border: 0; min-width: 0; background: none; }
            body.admin-shell .prod-table tbody tr:hover td { background: none; }
            body.admin-shell .prod-table td[data-label]::before { content: attr(data-label); display: block; margin-bottom: 4px; font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #6b6551; }
            body.admin-shell .prod-table td.cell-item, body.admin-shell .prod-table td.cell-actions, body.admin-shell .prod-table td.empty { grid-column: 1 / -1; }
            body.admin-shell .prod-table td.empty { padding: 28px 12px; }

            /* Collapsed row: photo | name + price + status | arrow */
            .item-cell { gap: 12px; padding: 12px 14px; cursor: pointer; -webkit-tap-highlight-color: transparent; }
            .thumb { width: 56px; height: 56px; }
            .item-name { display: block; font-size: 14px; overflow-wrap: anywhere; }
            .item-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 10px; margin-top: 5px; }
            .item-meta .price { font-size: 13px; }
            .item-meta .tag { padding: 2px 9px; font-size: 10px; }
            .item-meta .lock-note { margin-top: 0; }
            .row-toggle { display: inline-flex; align-items: center; justify-content: center; flex: none; width: 36px; height: 36px; padding: 0; border: 0; border-radius: 0; background: transparent; color: var(--ink); cursor: pointer; font-size: 13px; }
            .row-toggle i { transition: transform .2s ease; }
            tr.open .row-toggle i { transform: rotate(180deg); }

            /* Price + status are shown in the collapsed line, so hide their cells here */
            body.admin-shell .prod-table td.col-price, body.admin-shell .prod-table td.col-status { display: none; }

            /* Details (category, size, buttons) appear when the row is open */
            body.admin-shell .prod-table tbody tr:not(.open) td:not(.cell-item):not(.empty) { display: none; }
            body.admin-shell .prod-table tbody tr.open { background: #fdfbf3; }
            body.admin-shell .prod-table tbody tr.open td:not(.cell-item):not(.col-price):not(.col-status) { padding-left: 14px; padding-right: 14px; }
            .cat-pill { white-space: normal; }

            /* Open row: Category | Size | small buttons on one line (buttons drop to the next line only if the screen is too narrow) */
            body.admin-shell .prod-table tbody tr.open { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px 14px; padding-bottom: 14px; }
            body.admin-shell .prod-table tbody tr.open td { flex: 0 0 auto; }
            body.admin-shell .prod-table tbody tr.open td.cell-item { flex: 0 0 100%; }
            body.admin-shell .prod-table tbody tr.open td.cell-actions { margin-left: auto; padding-left: 0; }
            body.admin-shell .prod-table td .row-actions { flex-direction: row; flex-wrap: nowrap; align-items: center; justify-content: flex-end; gap: 5px; min-width: 0; }
            body.admin-shell .prod-table td .row-actions .btn { flex: none; display: inline-flex !important; align-items: center; justify-content: center; min-height: 32px; padding: 6px 8px; font-size: 12px; line-height: 1.2; text-align: center; white-space: nowrap; }
            body.admin-shell .prod-table tbody tr.open .cat-pill { padding: 3px 9px; }
        }
        @media (max-width: 380px) {
            .item-cell { padding: 10px; gap: 10px; }
            .thumb { width: 50px; height: 50px; }
            body.admin-shell .prod-table tbody tr.open td:not(.cell-item):not(.col-price):not(.col-status) { padding-left: 10px; padding-right: 10px; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('products'); ?>
        <h1>Products</h1>
        <p>Add, edit, hide or delete items in your catalog.</p>
        <div class="summary" aria-label="Catalog summary">
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg></div><div><div class="stat-label">Total items</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div><div><div class="stat-label">Available</div><div class="stat-value" id="sumAvailable">-</div></div></div>
            <div class="stat-card"><div class="stat-icon sold"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><div><div class="stat-label">Sold</div><div class="stat-value" id="sumSold">-</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg></div><div><div class="stat-label">Draft</div><div class="stat-value" id="sumDraft">-</div></div></div>
            <div class="stat-card"><div class="stat-icon deleted"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></div><div><div class="stat-label">Deleted</div><div class="stat-value" id="sumDeleted">-</div></div></div>
            <a class="stat-card stat-link" href="adminproducts.php?filter=new" title="Show new arrivals"><div class="stat-icon new"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"/></svg></div><div><div class="stat-label">New this week</div><div class="stat-value" id="sumNew">-</div></div></a>
        </div>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools">
                    <div class="search-wrap" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input id="search" type="text" placeholder="Search name or category" aria-label="Search products" autocomplete="off">
                    </div>
                    <select id="categoryFilter" aria-label="Filter by category"><option value="">All categories</option></select>
                    <select id="statusFilter" aria-label="Filter by status"><option value="">All statuses</option><option value="NEW">New this week</option><option value="AVAILABLE">Available</option><option value="DRAFT">Draft</option><option value="SOLD">Sold</option><option value="DELETED">Deleted</option></select>
                    <a class="btn ok add-btn" href="addproduct.php" aria-label="Add product" title="Add product"><i class="fa-solid fa-plus"></i><span class="add-label">Add Product</span></a>
                </div>
            </div>
            <div class="table-scroll">
                <table class="prod-table">
                    <thead><tr><th>Item</th><th>Category</th><th>Price</th><th>Size</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody id="rows"><tr><td colspan="6" class="empty">Loading...</td></tr></tbody>
                </table>
            </div>
        </section>
    <?php admin_close(); ?>
    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        if (!token || role !== 'admin') {
            if (window.ukayToast) ukayToast('Admin access required.', {type:'error'});
            window.location.href = './login.php?next=' + encodeURIComponent('./admin.php');
        }
        document.getElementById('adminName').textContent = sessionStorage.getItem('currentUserFullName') || 'Administrator';
        function authHeader() { return { 'Authorization': 'Bearer ' + token }; }
        async function errText(res) {
            const text = await res.text();
            try { const j = JSON.parse(text); return j.message || j.error || text || 'Request failed'; } catch (_) { return text || 'Request failed'; }
        }
        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
        async function api(url, method) {
            const res = await fetch(url, { method: method || 'GET', headers: authHeader() });
            if (res.status === 401 || res.status === 403) { if (window.ukayToast) ukayToast('Admin access required.', {type:'error'}); window.location.href = './login.php?next=' + encodeURIComponent('./admin.php'); throw new Error('auth'); }
            if (!res.ok) throw new Error(await errText(res));
            return res.json();
        }

        // The list only DISPLAYS the status. It changes with Hide / Restore / Delete, or on the Edit page.
        const STATUS_LABELS = { AVAILABLE: 'Available', DRAFT: 'Draft', SOLD: 'Sold', DELETED: 'Deleted' };
        const urlParams = new URLSearchParams(window.location.search);

        let all = [];
        let categoryNames = [];

        async function apiJson(url, method, body) {
            const headers = { 'Authorization': 'Bearer ' + token };
            if (body !== undefined) headers['Content-Type'] = 'application/json';
            const res = await fetch(url, { method, headers, body: JSON.stringify(body) });
            if (res.status === 401 || res.status === 403) { if (window.ukayToast) ukayToast('Admin access required.', {type:'error'}); window.location.href = './login.php?next=' + encodeURIComponent('./admin.php'); throw new Error('auth'); }
            if (!res.ok) throw new Error(await errText(res));
            return res.json();
        }

        const isDeleted = p => p.status === 'DELETED';
        const openRows = new Set();   // product ids whose details are expanded on phones
        function itemCell(p, thumb) {
            const open = openRows.has(p.productId);
            return '<td class="cell-item"><div class="item-cell">' + thumb +
                '<div class="item-info"><span class="item-name">' + esc(p.itemName) + '</span>' +
                '<div class="item-meta"><span class="price">&#8369;' + Number(p.price).toFixed(2) + '</span>' + statusCell(p) + '</div></div>' +
                '<button type="button" class="row-toggle" aria-expanded="' + open + '" aria-label="Show details and actions"><i class="fa-solid fa-chevron-down"></i></button>' +
                '</div></td>';
        }
        function rowOpen(p) { return '<tr data-id="' + p.productId + '"' + (openRows.has(p.productId) ? ' class="open"' : '') + '>'; }
        function statusCell(p) {
            const key = String(p.status || '').toUpperCase();
            const label = STATUS_LABELS[key] || p.status || '-';
            const lock = (key === 'SOLD' && p.lockedByOrderId) ? '<span class="lock-note">Order #' + esc(p.lockedByOrderId) + '</span>' : '';
            const fresh = p.isNew ? '<span class="tag new" title="Added recently: shown in New Arrivals">New</span>' : '';
            return '<span class="tag ' + esc(key.toLowerCase()) + '">' + esc(label) + '</span>' + fresh + lock;
        }

        function renderSummary() {
            const n = (fn) => all.filter(fn).length;
            document.getElementById('sumTotal').textContent = n(p => !isDeleted(p));   // deleted items are not part of the catalog
            document.getElementById('sumAvailable').textContent = n(p => p.status === 'AVAILABLE');
            document.getElementById('sumSold').textContent = n(p => p.status === 'SOLD');
            document.getElementById('sumDraft').textContent = n(p => p.status === 'DRAFT');
            document.getElementById('sumDeleted').textContent = n(isDeleted);
            document.getElementById('sumNew').textContent = n(p => p.isNew === true);
        }

        // A product can be in several categories (p.categories, main one first).
        function catsOf(p) { return (Array.isArray(p.categories) && p.categories.length) ? p.categories : (p.category ? [p.category] : []); }
        function catPills(p) {
            const list = catsOf(p);
            return list.length ? list.map(c => '<span class="cat-pill">' + esc(c) + '</span>').join(' ') : '<span class="cat-pill">-</span>';
        }

        function fillCategoryFilter() {
            const select = document.getElementById('categoryFilter');
            const wanted = select.value || urlParams.get('category') || '';
            const names = categoryNames.slice();
            // A category that only exists on products (older data) is still filterable.
            all.forEach(p => catsOf(p).forEach(pc => { if (pc && !names.some(c => c.toLowerCase() === pc.toLowerCase())) names.push(pc); }));
            if (wanted && !names.some(c => c.toLowerCase() === wanted.toLowerCase())) names.push(wanted);
            select.innerHTML = '<option value="">All categories</option>' +
                names.map(c => '<option value="' + esc(c) + '">' + esc(c) + '</option>').join('');
            const match = names.find(c => c.toLowerCase() === wanted.toLowerCase());
            select.value = match || '';
        }

        function syncUrl() {
            const params = new URLSearchParams();
            const cat = document.getElementById('categoryFilter').value;
            const st = document.getElementById('statusFilter').value;
            if (cat) params.set('category', cat);
            if (st) params.set('status', st);
            history.replaceState(null, '', window.location.pathname + (params.toString() ? '?' + params.toString() : ''));
        }

        function render() {
            const q = document.getElementById('search').value.trim().toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const cat = document.getElementById('categoryFilter').value.toLowerCase();
            // "All statuses" never shows deleted items; pick Deleted to see (and restore) them.
            const list = all.filter(p =>
                (st === 'NEW' ? p.isNew === true : (st ? p.status === st : !isDeleted(p))) &&
                (!cat || catsOf(p).some(c => String(c).toLowerCase() === cat)) &&
                (!q || [p.itemName].concat(catsOf(p)).join(' ').toLowerCase().includes(q)));
            const base = all.filter(p => st === 'DELETED' ? isDeleted(p) : !isDeleted(p)).length;
            document.getElementById('count').textContent = list.length + ' of ' + base + (st === 'DELETED' ? ' deleted products' : ' products');
            const tbody = document.getElementById('rows');
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="6" class="empty">' + (st === 'DELETED' ? 'No deleted products.' : st === 'NEW' ? 'No new arrivals right now.' : 'No products found.') + '</td></tr>'; return; }
            tbody.innerHTML = list.map(p => {
                const deleted = isDeleted(p);
                const image = p.imagePath || './images/default-product.png';
                const thumb = '<img class="thumb" src="' + esc(image) + '" alt="" onerror="this.onerror=null;this.src=\'./images/default-product.png\'">';
                if (deleted) {
                    return rowOpen(p) + itemCell(p, thumb) +
                        '<td data-label="Category">' + catPills(p) + '</td>' +
                        '<td class="price col-price" data-label="Price">&#8369;' + Number(p.price).toFixed(2) + '</td>' +
                        '<td data-label="Size">' + esc(p.size || '-') + '</td>' +
                        '<td class="col-status" data-label="Status">' + statusCell(p) + '</td>' +
                        '<td class="cell-actions"><div class="row-actions">' +
                        '<button class="btn ok" onclick="restoreProduct(' + p.productId + ', this)">Restore</button>' +
                        '<button class="btn bad" onclick="purge(' + p.productId + ', this)">Delete permanently</button></div></td></tr>';
                }
                // Hide = take it off the shop (Draft). Restore = put a hidden item back on sale.
                // A sold item keeps a Hide button, but it is greyed out: it is locked until its order is cancelled.
                let visibility = '';
                if (p.status === 'AVAILABLE') visibility = '<button class="btn warn" onclick="moderate(' + p.productId + ',\'DRAFT\', this)">Hide</button>';
                else if (p.status === 'SOLD') visibility = '<button class="btn warn" disabled title="Sold items cannot be hidden' + (p.lockedByOrderId ? ' until order #' + esc(p.lockedByOrderId) + ' is cancelled' : '') + '">Hide</button>';
                else if (p.status === 'DRAFT') visibility = '<button class="btn ok" onclick="moderate(' + p.productId + ',\'AVAILABLE\', this)">Restore</button>';
                return rowOpen(p) + itemCell(p, thumb) +
                    '<td data-label="Category">' + catPills(p) + '</td>' +
                    '<td class="price col-price" data-label="Price">&#8369;' + Number(p.price).toFixed(2) + '</td>' +
                    '<td data-label="Size">' + esc(p.size || '-') + '</td>' +
                    '<td class="col-status" data-label="Status">' + statusCell(p) + '</td>' +
                    '<td class="cell-actions"><div class="row-actions">' +
                    '<a class="btn" href="editproduct.php?productId=' + p.productId + '" style="text-decoration:none;display:inline-block;">Edit</a>' +
                    visibility +
                    '<button class="btn bad" onclick="del(' + p.productId + ', this)">Delete</button></div></td></tr>';
            }).join('');
        }

        async function load() {
            try {
                const [products, cats] = await Promise.all([
                    api('/api/products/admin'),
                    api('/api/admin/categories').catch(() => [])
                ]);
                all = products;
                categoryNames = (Array.isArray(cats) ? cats : []).map(c => c.name);
                fillCategoryFilter();
                let wantedStatus = (urlParams.get('status') || '').toUpperCase();
                if (wantedStatus === 'HIDDEN') wantedStatus = 'DRAFT';   // old links
                if (!wantedStatus && (urlParams.get('filter') || '').toLowerCase() === 'new') wantedStatus = 'NEW';
                const statusSelect = document.getElementById('statusFilter');
                if (!statusSelect.dataset.ready) { if (wantedStatus && Array.from(statusSelect.options).some(o => o.value === wantedStatus)) statusSelect.value = wantedStatus; statusSelect.dataset.ready = '1'; }
                renderSummary(); render();
            }
            catch (e) { document.getElementById('rows').innerHTML = '<tr><td colspan="6" class="empty">Could not load products.</td></tr>'; }
        }

        // Phones: tap a product (or its arrow) to show / hide its details and buttons.
        document.getElementById('rows').addEventListener('click', function (ev) {
            if (!window.matchMedia('(max-width: 700px)').matches) return;
            if (!ev.target.closest('.cell-item')) return;
            const tr = ev.target.closest('tr');
            const id = Number(tr && tr.dataset.id);
            if (!id) return;
            const open = tr.classList.toggle('open');
            if (open) openRows.add(id); else openRows.delete(id);
            const btn = tr.querySelector('.row-toggle');
            if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        async function moderate(id, status, button) {
            if (button && button.disabled) return;
            const hiding = status === 'DRAFT';
            if (button) button.disabled = true;
            const ok = await ukayConfirm(hiding ? 'Hide this product from the shop? You can restore it anytime.' : 'Put this product back on sale?',
                {title: hiding ? 'Hide product' : 'Restore product', confirmText: hiding ? 'HIDE' : 'RESTORE'});
            if (!ok) { if (button) button.disabled = false; return; }
            if (button) button.textContent = hiding ? 'Hiding...' : 'Restoring...';
            try { await api('/api/admin/products/' + id + '/moderate?status=' + status, 'PUT'); ukayToast(hiding ? 'Product hidden.' : 'Product restored.'); await load(); }
            catch (e) { ukayToast('Could not update product: ' + e.message, {type:'error'}); if (button) { button.disabled = false; button.textContent = hiding ? 'Hide' : 'Restore'; } }
        }
        async function restoreProduct(id, button) {
            if (button && button.disabled) return;
            if (button) { button.disabled = true; button.textContent = 'Restoring...'; }
            try { await api('/api/admin/products/' + id + '/restore', 'PUT'); ukayToast('Product restored.'); await load(); }
            catch (e) { ukayToast('Could not restore product: ' + e.message, {type:'error'}); if (button) { button.disabled = false; button.textContent = 'Restore'; } }
        }
        async function del(id, button) {
            if (button && button.disabled) return;
            if (button) button.disabled = true;
            if (!(await ukayConfirm('Delete this product? It moves to the Deleted list, where you can restore it.', {title:'Delete product', confirmText:'DELETE'}))) { if (button) button.disabled = false; return; }
            if (button) button.textContent = 'Deleting...';
            try { const r = await api('/api/products/' + id, 'DELETE'); ukayToast(r.message || 'Product moved to Deleted.'); await load(); }
            catch (e) { ukayToast('Could not delete product: ' + e.message, {type:'error'}); if (button) { button.disabled = false; button.textContent = 'Delete'; } }
        }
        async function purge(id, button) {
            if (button && button.disabled) return;
            if (button) button.disabled = true;
            if (!(await ukayConfirm('Permanently delete this product? This cannot be undone. Products that were ordered before cannot be erased.', {title:'Delete permanently', confirmText:'DELETE FOREVER'}))) { if (button) button.disabled = false; return; }
            if (button) button.textContent = 'Deleting...';
            try { const r = await api('/api/products/' + id + '?permanent=1', 'DELETE'); ukayToast(r.message || 'Product permanently deleted.'); await load(); }
            catch (e) { ukayToast('Could not delete product: ' + e.message, {type:'error'}); if (button) { button.disabled = false; button.textContent = 'Delete permanently'; } }
        }
        document.getElementById('search').addEventListener('input', render);
        document.getElementById('statusFilter').addEventListener('change', function () { syncUrl(); render(); });
        document.getElementById('categoryFilter').addEventListener('change', function () { syncUrl(); render(); });
        load();
    </script>
<?php admin_scripts(); ?>
</body>
</html>