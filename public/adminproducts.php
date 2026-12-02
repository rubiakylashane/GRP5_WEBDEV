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
        .summary { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 16px; margin: 0 0 18px; }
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
        .tools input:focus, .tools select:focus, .quick:focus { outline: none; border-color: var(--gold-hover); box-shadow: 0 0 0 3px rgba(251, 206, 96, .35); }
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
        .quick { height: 34px; padding: 0 8px; font-size: 12px; max-width: 120px; border: 1px solid var(--line); border-radius: 8px; background: #fff; font-family: inherit; cursor: pointer; }
        .quick.saving { opacity: .55; }
        .empty { padding: 36px 20px; text-align: center; color: var(--muted); }

        /* ---- Status tags (gold / cream / charcoal, red only for deleted) ---- */
        .tag { display: inline-block; border-radius: 999px; padding: 4px 11px; font-size: 11px; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; background: var(--hover); color: var(--muted); border: 1px solid transparent; }
        .tag.available { background: var(--gold); color: var(--charcoal); border-color: var(--gold-hover); }
        .tag.draft { background: var(--hover); color: #6b6551; border-color: var(--line); }
        .tag.sold { background: var(--charcoal); color: var(--gold); }
        .tag.deleted { background: var(--danger-soft); color: var(--danger); border-color: #f0c4c0; }
        .lock-note { display: block; margin-top: 4px; font-size: 11px; color: var(--muted); }

        /* ---- Row actions ---- */
        .row-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .row-actions .btn { margin: 0; }
        .btn:disabled { opacity: .45; cursor: not-allowed; }
        @media (max-width: 600px) { .tools { justify-content: stretch; } .search-wrap { max-width: none; flex-basis: 100%; } .tools select { flex: 1 1 140px; } .add-btn { flex: 1 1 100%; justify-content: center; } }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('products'); ?>
        <h1>Products</h1>
        <p>Manage the whole catalog in one place: add, edit, hide or delete items, and change size straight from the list. Hidden items can be restored, and deleted items move to the Deleted list where you can restore them too.</p>
        <div class="summary" aria-label="Catalog summary">
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg></div><div><div class="stat-label">Total items</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div><div><div class="stat-label">Available</div><div class="stat-value" id="sumAvailable">-</div></div></div>
            <div class="stat-card"><div class="stat-icon sold"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><div><div class="stat-label">Sold</div><div class="stat-value" id="sumSold">-</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg></div><div><div class="stat-label">Draft</div><div class="stat-value" id="sumDraft">-</div></div></div>
            <div class="stat-card"><div class="stat-icon deleted"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></div><div><div class="stat-label">Deleted</div><div class="stat-value" id="sumDeleted">-</div></div></div>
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
                    <select id="statusFilter" aria-label="Filter by status"><option value="">All statuses</option><option value="AVAILABLE">Available</option><option value="DRAFT">Draft</option><option value="SOLD">Sold</option><option value="DELETED">Deleted</option></select>
                    <a class="btn ok add-btn" href="addproduct.php"><i class="fa-solid fa-plus"></i> Add Product</a>
                </div>
            </div>
            <div class="table-scroll">
                <table>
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
        const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'One Size'];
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

        function optionList(values, current, blankLabel) {
            const list = values.slice();
            if (current && !list.some(v => v.toLowerCase() === String(current).toLowerCase())) list.push(current);
            return (blankLabel ? '<option value="">' + blankLabel + '</option>' : '') +
                list.map(v => '<option value="' + esc(v) + '"' + (String(current || '').toLowerCase() === v.toLowerCase() ? ' selected' : '') + '>' + esc(v) + '</option>').join('');
        }

        const isDeleted = p => p.status === 'DELETED';
        function statusCell(p) {
            const key = String(p.status || '').toUpperCase();
            const label = STATUS_LABELS[key] || p.status || '-';
            const lock = (key === 'SOLD' && p.lockedByOrderId) ? '<span class="lock-note">Order #' + esc(p.lockedByOrderId) + '</span>' : '';
            return '<span class="tag ' + esc(key.toLowerCase()) + '">' + esc(label) + '</span>' + lock;
        }

        function renderSummary() {
            const n = (fn) => all.filter(fn).length;
            document.getElementById('sumTotal').textContent = n(p => !isDeleted(p));   // deleted items are not part of the catalog
            document.getElementById('sumAvailable').textContent = n(p => p.status === 'AVAILABLE');
            document.getElementById('sumSold').textContent = n(p => p.status === 'SOLD');
            document.getElementById('sumDraft').textContent = n(p => p.status === 'DRAFT');
            document.getElementById('sumDeleted').textContent = n(isDeleted);
        }

        function fillCategoryFilter() {
            const select = document.getElementById('categoryFilter');
            const wanted = select.value || urlParams.get('category') || '';
            const names = categoryNames.slice();
            // A category that only exists on products (older data) is still filterable.
            all.forEach(p => { if (p.category && !names.some(c => c.toLowerCase() === p.category.toLowerCase())) names.push(p.category); });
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
                (st ? p.status === st : !isDeleted(p)) &&
                (!cat || String(p.category || '').toLowerCase() === cat) &&
                (!q || [p.itemName, p.category].join(' ').toLowerCase().includes(q)));
            const base = all.filter(p => st === 'DELETED' ? isDeleted(p) : !isDeleted(p)).length;
            document.getElementById('count').textContent = list.length + ' of ' + base + (st === 'DELETED' ? ' deleted products' : ' products');
            const tbody = document.getElementById('rows');
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="6" class="empty">' + (st === 'DELETED' ? 'No deleted products.' : 'No products found.') + '</td></tr>'; return; }
            tbody.innerHTML = list.map(p => {
                const deleted = isDeleted(p);
                const image = p.imagePath || './images/default-product.png';
                const thumb = '<img class="thumb" src="' + esc(image) + '" alt="" onerror="this.onerror=null;this.src=\'./images/default-product.png\'">';
                if (deleted) {
                    return '<tr><td><div class="item-cell">' + thumb + '<span class="item-name">' + esc(p.itemName) + '</span></div></td>' +
                        '<td><span class="cat-pill">' + esc(p.category || '-') + '</span></td>' +
                        '<td class="price">&#8369;' + Number(p.price).toFixed(2) + '</td>' +
                        '<td>' + esc(p.size || '-') + '</td>' +
                        '<td>' + statusCell(p) + '</td>' +
                        '<td><div class="row-actions">' +
                        '<button class="btn ok" onclick="restoreProduct(' + p.productId + ', this)">Restore</button>' +
                        '<button class="btn bad" onclick="purge(' + p.productId + ', this)">Delete permanently</button></div></td></tr>';
                }
                // Hide = take it off the shop (Draft). Restore = put a hidden item back on sale.
                // A sold item keeps a Hide button, but it is greyed out: it is locked until its order is cancelled.
                let visibility = '';
                if (p.status === 'AVAILABLE') visibility = '<button class="btn warn" onclick="moderate(' + p.productId + ',\'DRAFT\', this)">Hide</button>';
                else if (p.status === 'SOLD') visibility = '<button class="btn warn" disabled title="Sold items cannot be hidden' + (p.lockedByOrderId ? ' until order #' + esc(p.lockedByOrderId) + ' is cancelled' : '') + '">Hide</button>';
                else if (p.status === 'DRAFT') visibility = '<button class="btn ok" onclick="moderate(' + p.productId + ',\'AVAILABLE\', this)">Restore</button>';
                return '<tr><td><div class="item-cell">' + thumb + '<span class="item-name">' + esc(p.itemName) + '</span></div></td>' +
                    '<td><span class="cat-pill">' + esc(p.category || '-') + '</span></td>' +
                    '<td class="price">&#8369;' + Number(p.price).toFixed(2) + '</td>' +
                    '<td><select class="quick" data-field="size" data-id="' + p.productId + '" aria-label="Size">' + optionList(SIZES, p.size, 'No size') + '</select></td>' +
                    '<td>' + statusCell(p) + '</td>' +
                    '<td><div class="row-actions">' +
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
                const statusSelect = document.getElementById('statusFilter');
                if (!statusSelect.dataset.ready) { if (wantedStatus && Array.from(statusSelect.options).some(o => o.value === wantedStatus)) statusSelect.value = wantedStatus; statusSelect.dataset.ready = '1'; }
                renderSummary(); render();
            }
            catch (e) { document.getElementById('rows').innerHTML = '<tr><td colspan="6" class="empty">Could not load products.</td></tr>'; }
        }

        // Quick edit: change the size right in the list.
        async function quickEdit(select) {
            const id = Number(select.dataset.id);
            const field = select.dataset.field;
            const product = all.find(p => p.productId === id);
            if (!product) return;
            const previous = product[field] == null ? '' : product[field];
            if (select.value === previous) return;
            select.disabled = true; select.classList.add('saving');
            try {
                const updated = await apiJson('/api/products/' + id, 'PUT', { [field]: select.value });
                Object.assign(product, updated);
                ukayToast('Size updated.');
                renderSummary(); render();
            } catch (e) {
                if (e.message !== 'auth') ukayToast('Could not update product: ' + e.message, {type:'error'});
                select.value = previous; select.disabled = false; select.classList.remove('saving');
            }
        }
        document.getElementById('rows').addEventListener('change', function (ev) {
            if (ev.target.matches('select.quick')) quickEdit(ev.target);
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