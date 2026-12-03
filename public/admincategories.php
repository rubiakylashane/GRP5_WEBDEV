<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Categories</title>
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
        .auto-note { margin: 0 0 18px; padding: 12px 16px; background: var(--gold-soft); border: 1px solid var(--gold-hover); border-radius: 12px; font-size: 13px; line-height: 1.5; color: var(--ink); }
        .auto-note a { color: inherit; font-weight: 700; text-decoration: underline; text-decoration-color: var(--gold-hover); text-underline-offset: 3px; }
        .summary { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 16px; margin: 0 0 18px; }
        .stat-card { display: flex; align-items: center; gap: 14px; padding: 16px 18px; background: var(--card); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 6px 18px rgba(58, 46, 25, .06); min-width: 0; }
        .stat-icon { flex: none; width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 18px; background: var(--gold-soft); color: var(--charcoal); }
        .stat-icon.available { background: var(--gold); }
        .stat-icon.draft { background: var(--hover); color: var(--muted); }
        .stat-icon.sold { background: var(--charcoal); color: var(--gold); }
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
        input[type="text"] { height: 38px; border: 1px solid var(--line); border-radius: 10px; padding: 0 12px; font-size: 13px; background: #fff; color: var(--ink); font-family: inherit; }
        .search-wrap input[type="text"] { width: 100%; padding-left: 36px; }
        input[type="text"]:focus { outline: none; border-color: var(--gold-hover); box-shadow: 0 0 0 3px rgba(251, 206, 96, .35); }
        .add-btn { height: 38px; padding: 0 18px !important; font-size: 13px !important; margin: 0; }

        /* ---- Table ---- */
        .table-scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 20px; border-top: 1px solid #f0ecdc; font-size: 13px; text-align: left; vertical-align: middle; }
        th { border-top: none; background: #fbf8ec; color: #6b6551; text-transform: uppercase; letter-spacing: .05em; font-size: 11px; font-weight: 800; padding-top: 12px; padding-bottom: 12px; }
        th:nth-child(1) { width: 34%; }
        th.num, td.num { text-align: center; width: 110px; }
        tbody tr:hover td { background: #fdfbf3; }
        .empty { padding: 36px 20px; text-align: center; color: var(--muted); }

        .cat-cell { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .cat-icon svg { width: 18px; height: 18px; display: block; }
        .cat-icon { flex: none; width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; font-size: 15px; background: var(--gold-soft); color: var(--charcoal); border: 1px solid #f3e2ac; }
        .cat-name { font-weight: 700; font-size: 14px; line-height: 1.3; color: var(--ink); text-decoration: none; overflow-wrap: anywhere; }
        .cat-name:hover { text-decoration: underline; text-decoration-color: var(--gold-hover); text-underline-offset: 3px; }

        /* count pills: same look as the status tags in Products */
        .count { display: inline-block; min-width: 34px; border-radius: 999px; padding: 4px 11px; font-size: 12px; font-weight: 800; background: var(--hover); color: #4a4a4a; border: 1px solid var(--line); text-decoration: none; text-align: center; }
        .count.good { background: var(--gold); color: var(--charcoal); border-color: var(--gold-hover); }
        .count.sold { background: var(--charcoal); color: var(--gold); border-color: var(--charcoal); }
        .count.draft { background: var(--hover); color: #6b6551; border-color: var(--line); }
        .count.zero { background: transparent; color: #b5af9f; font-weight: 600; border-color: transparent; }
        a.count:hover { filter: brightness(.96); box-shadow: 0 0 0 3px rgba(251, 206, 96, .3); }

        .row-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .row-actions .btn { margin: 0; }
        .row-actions input[type="text"] { width: 100%; max-width: 320px; }
        .btn:disabled { opacity: .45; cursor: not-allowed; }
        td .rename-input { width: 100%; max-width: 320px; }

        .hint { display: flex; gap: 10px; align-items: flex-start; margin: 0; padding: 14px 20px; border-top: 1px solid var(--line); background: var(--cream); font-size: 12px; line-height: 1.5; color: var(--muted); }
        .hint i { margin-top: 2px; color: var(--gold-hover); }

        /* ---- Add Category popup (centered) ---- */
        .cat-modal-backdrop { position: fixed; inset: 0; background: rgba(29, 29, 29, .5); display: none; align-items: center; justify-content: center; padding: 16px; z-index: 2000; }
        .cat-modal-backdrop.open { display: flex; }
        .cat-modal { background: #fff; border: 1px solid var(--line); border-radius: 16px; box-shadow: 0 24px 60px rgba(0, 0, 0, .28); width: 100%; max-width: 420px; padding: 24px; }
        .cat-modal-head { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
        .cat-modal-head h2 { margin: 0; font-size: 18px; font-weight: 800; line-height: 1.2; }
        .cat-modal-head p { margin: 3px 0 0; font-size: 13px; color: var(--muted); }
        .cat-modal label { display: block; margin-bottom: 6px; font-size: 11px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #6b6551; }
        .cat-modal input[type="text"] { width: 100%; height: 42px; font-size: 14px; }
        .cat-modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; }
        .cat-modal-actions .btn { height: 40px; padding: 0 20px; font-size: 13px; }

        @media (max-width: 600px) {
            .tools { justify-content: stretch; }
            .search-wrap { max-width: none; flex-basis: 100%; }
            .add-btn { flex: 1 1 100%; justify-content: center; }
            th, td { padding: 12px 14px; }
        }

        /* Category names stay on one line (the table scrolls sideways if it needs the room) */
        .cat-name { overflow-wrap: normal; word-break: normal; white-space: nowrap; }

        /* Phones: [ search ........ ][ + ] on one row, Add Category is just a plus */
        @media (max-width: 700px) {
            body.admin-shell .tools { display: grid; grid-template-columns: minmax(0, 1fr) 44px; gap: 10px; align-items: center; }
            body.admin-shell .tools .search-wrap { grid-column: 1; max-width: none; min-width: 0; }
            body.admin-shell .tools .add-btn { grid-column: 2; width: 44px; height: 44px; padding: 0 !important; font-size: 16px !important; border-radius: 10px; }
            body.admin-shell .tools .add-btn .add-label { display: none; }
            body.admin-shell .tools input[type="text"] { height: 44px; font-size: 16px; } /* 16px stops iOS zooming in */
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('categories'); ?>
        <h1>Categories</h1>
        <p>Organise the catalog: add, rename or delete the categories your products belong to. Click a category or any count to see those items in Products. An item in more than one category is counted in each row below, but the cards above count it once.</p>
        <div class="summary" aria-label="Category summary">
            <div class="stat-card"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.59 2.59A2 2 0 0 0 11.17 2H4a2 2 0 0 0-2 2v7.17a2 2 0 0 0 .59 1.42l8.7 8.7a2.43 2.43 0 0 0 3.42 0l6.58-6.58a2.43 2.43 0 0 0 0-3.42z"/><path d="M7.5 7.5h.01"/></svg></div><div><div class="stat-label">Categories</div><div class="stat-value" id="sumCategories">-</div></div></div>
            <div class="stat-card"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg></div><div><div class="stat-label">Total items</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div><div><div class="stat-label">Available</div><div class="stat-value" id="sumAvailable">-</div></div></div>
            <div class="stat-card"><div class="stat-icon sold"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><div><div class="stat-label">Sold</div><div class="stat-value" id="sumSold">-</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg></div><div><div class="stat-label">Draft</div><div class="stat-value" id="sumDraft">-</div></div></div>
        </div>
        <div class="auto-note"><strong>New Arrivals is not a category.</strong> Items added in the last <?= (int)(defined('NEW_ARRIVAL_DAYS') ? NEW_ARRIVAL_DAYS : 7) ?> days are shown there automatically and drop off by themselves, so there is nothing to tick. <a href="adminproducts.php?filter=new"><span id="newCount">0</span> new right now</a></div>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools">
                    <div class="search-wrap" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input id="searchInput" type="text" maxlength="50" placeholder="Search categories" aria-label="Search categories" autocomplete="off">
                    </div>
                    <button type="button" class="btn ok add-btn" id="openAddBtn" aria-label="Add category" title="Add category"><i class="fa-solid fa-plus"></i><span class="add-label"> Add Category</span></button>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Category</th><th class="num">Items</th><th class="num">Available</th><th class="num">Sold</th><th class="num">Draft</th><th>Actions</th></tr></thead>
                    <tbody id="rows"><tr><td colspan="6" class="empty">Loading...</td></tr></tbody>
                </table>
            </div>
            <p class="hint"><i class="fa-solid fa-circle-info"></i><span>Draft = items hidden from the shop. Deleted items are not counted. Renaming a category updates all of its items. A category can only be deleted when it has no items.</span></p>
        </section>
    <div class="cat-modal-backdrop" id="addModal" role="dialog" aria-modal="true" aria-labelledby="addModalTitle">
        <div class="cat-modal">
            <div class="cat-modal-head">
                <div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.59 2.59A2 2 0 0 0 11.17 2H4a2 2 0 0 0-2 2v7.17a2 2 0 0 0 .59 1.42l8.7 8.7a2.43 2.43 0 0 0 3.42 0l6.58-6.58a2.43 2.43 0 0 0 0-3.42z"/><path d="M7.5 7.5h.01"/></svg></div>
                <div><h2 id="addModalTitle">Add Category</h2><p>Give the new category a short, clear name.</p></div>
            </div>
            <label for="newName">Category name</label>
            <input id="newName" type="text" maxlength="50" placeholder="e.g. Shoes" autocomplete="off">
            <div class="cat-modal-actions">
                <button type="button" class="btn" id="cancelAddBtn">Cancel</button>
                <button type="button" class="btn ok" id="addBtn">Add Category</button>
            </div>
        </div>
    </div>
    <?php admin_close(); ?>
    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        if (!token || role !== 'admin') {
            if (window.ukayToast) ukayToast('Admin access required.', {type:'error'});
            window.location.href = './login.php?next=' + encodeURIComponent('./admin.php');
        }
        document.getElementById('adminName').textContent = sessionStorage.getItem('currentUserFullName') || 'Administrator';
        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
        async function api(url, method, body) {
            const headers = { 'Authorization': 'Bearer ' + token };
            if (body !== undefined) headers['Content-Type'] = 'application/json';
            const res = await fetch(url, { method: method || 'GET', headers, body: body !== undefined ? JSON.stringify(body) : undefined });
            if (res.status === 401 || res.status === 403) { if (window.ukayToast) ukayToast('Admin access required.', {type:'error'}); window.location.href = './login.php?next=' + encodeURIComponent('./admin.php'); throw new Error('auth'); }
            if (!res.ok) throw new Error((await res.text()) || 'Request failed');
            return res.json();
        }
        function productsLink(name, status) {
            return './adminproducts.php?category=' + encodeURIComponent(name) + (status ? '&status=' + status : '');
        }

        let categories = [];
        let summary = null;   // distinct product totals from the server (a product in 2 categories counts once)
        let editingId = null;
        let searchTerm = '';

        function visibleCategories() {
            const q = searchTerm.trim().toLowerCase();
            return q ? categories.filter(c => c.name.toLowerCase().includes(q)) : categories;
        }

        function countCell(n, name, cls, status) {
            if (!n) return '<span class="count zero">0</span>';
            return '<a class="count ' + (cls || '') + '" href="' + esc(productsLink(name, status)) + '" title="Show in Products">' + n + '</a>';
        }

        function renderSummary() {
            // Count each product once. Adding up the rows would count a product in 2 categories twice.
            const sum = key => summary ? (Number(summary[key]) || 0) : categories.reduce((t, c) => t + (Number(c[key]) || 0), 0);
            document.getElementById('sumCategories').textContent = categories.length;
            document.getElementById('sumTotal').textContent = sum('total');
            document.getElementById('sumAvailable').textContent = sum('available');
            document.getElementById('sumSold').textContent = sum('sold');
            document.getElementById('sumDraft').textContent = sum('hidden');
        }

        function render() {
            const list = visibleCategories();
            const label = categories.length + (categories.length === 1 ? ' category' : ' categories');
            document.getElementById('count').textContent = searchTerm.trim() ? (list.length + ' of ' + label) : label;
            renderSummary();
            const tbody = document.getElementById('rows');
            if (!categories.length) { tbody.innerHTML = '<tr><td colspan="6" class="empty">No categories yet. Click "Add Category" to create your first one.</td></tr>'; return; }
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="6" class="empty">No categories match "' + esc(searchTerm.trim()) + '".</td></tr>'; return; }
            tbody.innerHTML = list.map(c => {
                const editing = editingId === c.categoryId;
                const nameCell = editing
                    ? '<div class="cat-cell"><div class="cat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg></div><input type="text" class="rename-input" id="renameInput" maxlength="50" value="' + esc(c.name) + '" data-id="' + c.categoryId + '"></div>'
                    : '<div class="cat-cell"><div class="cat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.59 2.59A2 2 0 0 0 11.17 2H4a2 2 0 0 0-2 2v7.17a2 2 0 0 0 .59 1.42l8.7 8.7a2.43 2.43 0 0 0 3.42 0l6.58-6.58a2.43 2.43 0 0 0 0-3.42z"/><path d="M7.5 7.5h.01"/></svg></div><a class="cat-name" href="' + esc(productsLink(c.name)) + '" title="Show these items in Products">' + esc(c.name) + '</a></div>';
                const actions = editing
                    ? '<button class="btn ok" data-act="save" data-id="' + c.categoryId + '">Save</button><button class="btn" data-act="cancel">Cancel</button>'
                    : '<a class="btn" href="' + esc(productsLink(c.name)) + '">View items</a>' +
                      '<button class="btn" data-act="rename" data-id="' + c.categoryId + '">Rename</button>' +
                      '<button class="btn bad" data-act="delete" data-id="' + c.categoryId + '"' +
                          (c.total > 0 ? ' disabled title="Move or delete its ' + c.total + ' item(s) first"' : '') + '>Delete</button>';
                return '<tr><td>' + nameCell + '</td>' +
                    '<td class="num">' + countCell(c.total, c.name, '') + '</td>' +
                    '<td class="num">' + countCell(c.available, c.name, 'good', 'AVAILABLE') + '</td>' +
                    '<td class="num">' + countCell(c.sold, c.name, 'sold', 'SOLD') + '</td>' +
                    '<td class="num">' + countCell(c.hidden, c.name, 'draft', 'DRAFT') + '</td>' +
                    '<td><div class="row-actions">' + actions + '</div></td></tr>';
            }).join('');
            if (editingId !== null) { const i = document.getElementById('renameInput'); if (i) { i.focus(); i.select(); } }
        }

        // How many items are New Arrivals right now (same server rule the shop uses).
        async function loadNewCount() {
            try {
                const res = await fetch('/api/products?filter=new');
                const list = res.ok ? await res.json() : [];
                document.getElementById('newCount').textContent = Array.isArray(list) ? list.length : 0;
            } catch (_) { /* the note still reads fine without the number */ }
        }

        async function load() {
            loadNewCount();
            try {
                const [cats, sm] = await Promise.all([api('/api/admin/categories'), api('/api/admin/categories/summary').catch(() => null)]);
                categories = cats; summary = sm; render();
            }
            catch (e) { if (e.message !== 'auth') document.getElementById('count').textContent = 'Unavailable'; if (e.message !== 'auth') document.getElementById('rows').innerHTML = '<tr><td colspan="6" class="empty">Could not load categories. Have you run the latest database update?</td></tr>'; }
        }

        async function addCategory() {
            const input = document.getElementById('newName');
            const btn = document.getElementById('addBtn');
            const name = input.value.trim();
            if (!name) { ukayToast('Enter a category name.', {type:'error'}); input.focus(); return; }
            if (btn.disabled) return;
            btn.disabled = true;
            try { await api('/api/admin/categories', 'POST', { name }); input.value = ''; closeAddModal(); searchTerm = ''; document.getElementById('searchInput').value = ''; ukayToast('Category added.'); await load(); }
            catch (e) { if (e.message !== 'auth') ukayToast(e.message, {type:'error'}); }
            finally { btn.disabled = false; }
        }

        async function saveRename(id, button) {
            const input = document.getElementById('renameInput');
            const name = input ? input.value.trim() : '';
            const current = categories.find(c => c.categoryId === id);
            if (!name) { ukayToast('Enter a category name.', {type:'error'}); return; }
            if (current && name === current.name) { editingId = null; render(); return; }
            if (button.disabled) return;
            button.disabled = true;
            try {
                await api('/api/admin/categories/' + id, 'PUT', { name });
                editingId = null;
                ukayToast('Category renamed.');
                await load();
            } catch (e) { if (e.message !== 'auth') ukayToast(e.message, {type:'error'}); button.disabled = false; }
        }

        async function deleteCategory(id, button) {
            const c = categories.find(x => x.categoryId === id);
            if (!c || button.disabled) return;
            if (!(await ukayConfirm('Delete the category "' + c.name + '"?', {title:'Delete category', confirmText:'DELETE'}))) return;
            button.disabled = true;
            try { await api('/api/admin/categories/' + id, 'DELETE'); ukayToast('Category deleted.'); await load(); }
            catch (e) { if (e.message !== 'auth') ukayToast(e.message, {type:'error'}); await load(); }
        }

        document.getElementById('rows').addEventListener('click', function (ev) {
            const btn = ev.target.closest('button[data-act]');
            if (!btn) return;
            const id = Number(btn.dataset.id);
            if (btn.dataset.act === 'rename') { editingId = id; render(); }
            else if (btn.dataset.act === 'cancel') { editingId = null; render(); }
            else if (btn.dataset.act === 'save') saveRename(id, btn);
            else if (btn.dataset.act === 'delete') deleteCategory(id, btn);
        });
        document.getElementById('rows').addEventListener('keydown', function (ev) {
            if (ev.target.id !== 'renameInput') return;
            if (ev.key === 'Enter') { ev.preventDefault(); const b = document.querySelector('button[data-act="save"]'); if (b) saveRename(Number(ev.target.dataset.id), b); }
            if (ev.key === 'Escape') { editingId = null; render(); }
        });
        function runSearch() {
            searchTerm = document.getElementById('searchInput').value;
            editingId = null;
            render();
        }
        document.getElementById('searchInput').addEventListener('input', runSearch);
        document.getElementById('searchInput').addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter') ev.preventDefault();
            if (ev.key === 'Escape' && this.value) { this.value = ''; runSearch(); }
        });
        function openAddModal() {
            const input = document.getElementById('newName');
            input.value = '';
            document.getElementById('addModal').classList.add('open');
            input.focus();
        }
        function closeAddModal() { document.getElementById('addModal').classList.remove('open'); }
        document.getElementById('openAddBtn').addEventListener('click', openAddModal);
        document.getElementById('cancelAddBtn').addEventListener('click', closeAddModal);
        document.getElementById('addModal').addEventListener('click', function (ev) { if (ev.target === this) closeAddModal(); });
        document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') closeAddModal(); });
        document.getElementById('addBtn').addEventListener('click', addCategory);
        document.getElementById('newName').addEventListener('keydown', function (ev) { if (ev.key === 'Enter') { ev.preventDefault(); addCategory(); } });
        load();
    </script>
<?php admin_scripts(); ?>
</body>
</html>