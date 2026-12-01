<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #f6f1e6;
            --card: #fff;
            --line: #eadfc7;
            --ink: #202020;
            --muted: #6a6a6a;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Segoe UI, sans-serif; color: var(--ink); background: linear-gradient(180deg, #fbf7ee 0%, var(--bg) 60%); }
        .topbar {
            position: sticky; top: 0; z-index: 20;
            background: rgba(30,30,30,0.92); color: #fff;
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 20px;
        }
        .topbar a { color: #fff; text-decoration: none; font-size: 13px; font-weight: 700; border: 1px solid rgba(255,255,255,0.22); padding: 7px 11px; border-radius: 18px; }
        .top-links { display: flex; gap: 8px; align-items: center; }
        .pill { background: #fff; color: #222; border-radius: 999px; padding: 4px 10px; font-size: 12px; font-weight: 700; }

        .wrap { max-width: 1180px; margin: 18px auto 34px; padding: 0 16px; }
        .panel {
            background: var(--card); border: 1px solid var(--line); border-radius: 14px;
            box-shadow: 0 8px 20px rgba(70, 55, 24, 0.08);
            overflow: hidden;
        }
        .panel-head {
            display: flex; justify-content: space-between; align-items: center;
            gap: 10px; padding: 14px; border-bottom: 1px solid var(--line);
            background: #fffaf0;
        }

        input {
            border: 1px solid var(--line); border-radius: 8px; padding: 9px 10px; font-size: 13px;
            width: 260px;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; border-top: 1px solid #f1ead8; font-size: 13px; text-align: left; vertical-align: middle; }
        th { border-top: none; background: #fffdf7; color: #6f685b; text-transform: uppercase; letter-spacing: 0.04em; font-size: 11px; }

        .tag {
            display: inline-block; border-radius: 12px; padding: 2px 8px; font-size: 11px; font-weight: 700;
            background: #efefef;
        }
        .empty { padding: 28px; text-align: center; color: var(--muted); }
    
        select { border: 1px solid var(--line); border-radius: 8px; padding: 8px 10px; font-size: 13px; background:#fff; }
        .btn { border: 1px solid #d9cfb6; background: #fff; border-radius: 8px; padding: 6px 10px; font-size: 12px; font-weight: 700; cursor: pointer; margin: 2px 2px 2px 0; }
        .btn.ok { background: #e7f6e7; border-color: #9fd29f; } .btn.warn { background: #fff0e0; border-color: #e8b26a; } .btn.bad { background: #fde8e8; border-color: #e39b9b; }
        .thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; vertical-align: middle; margin-right: 8px; }
        .tools { display:flex; gap:8px; flex-wrap:wrap; }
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
            <a href="adminmessages.php">Messages</a>
            <a href="adminauditlogs.php">Audit Logs</a>
            <a href="#" onclick="logout();return false;">Logout</a>
        </div>
    </header>
    <main class="wrap">
        <h1 style="margin: 4px 0 6px;">Products</h1>
        <p style="margin: 0 0 14px; color: #6a6a6a;">Manage the store catalog: add new items, edit them, hide or restore listings, or delete them.</p>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools"><a class="btn ok" href="addproduct.php" style="text-decoration:none;display:inline-block;">+ Add Product</a><input id="search" type="text" placeholder="Search name or category"><select id="statusFilter"><option value="">All statuses</option><option>AVAILABLE</option><option>DRAFT</option><option>ARCHIVED</option><option>SOLD</option><option>REMOVED</option></select></div>
            </div>
            <div style="overflow:auto;">
                <table>
                    <thead><tr><th>Item</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody id="rows"><tr><td colspan="5" class="empty">Loading...</td></tr></tbody>
                </table>
            </div>
        </section>
    </main>
    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        if (!token || role !== 'admin') {
            alert('Admin access required.');
            window.location.href = './login.php';
        }
        document.getElementById('adminName').textContent = sessionStorage.getItem('currentUserFullName') || 'Administrator';
        function authHeader() { return { 'Authorization': 'Bearer ' + token }; }
        function logout() { sessionStorage.clear(); window.location.replace('./login.php?loggedOut=1'); }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
        async function api(url, method) {
            const res = await fetch(url, { method: method || 'GET', headers: authHeader() });
            if (res.status === 401 || res.status === 403) { alert('Admin access required.'); window.location.href = './login.php'; throw new Error('auth'); }
            if (!res.ok) throw new Error(await res.text() || 'Request failed');
            return res.json();
        }

        let all = [];
        function render() {
            const q = document.getElementById('search').value.trim().toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const list = all.filter(p => (!st || p.status === st) &&
                (!q || [p.itemName, p.category].join(' ').toLowerCase().includes(q)));
            document.getElementById('count').textContent = list.length + ' of ' + all.length + ' products';
            const tbody = document.getElementById('rows');
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="5" class="empty">No products found.</td></tr>'; return; }
            tbody.innerHTML = list.map(p => {
                const removed = p.status === 'REMOVED';
                return '<tr><td><img class="thumb" src="' + esc(p.imagePath) + '" alt="" onerror="this.style.display=\'none\'">' + esc(p.itemName) + '</td>' +
                    '<td>' + esc(p.category) + '</td>' +
                    '<td>&#8369;' + Number(p.price).toFixed(2) + '</td><td><span class="tag">' + esc(p.status) + '</span></td><td>' +
                    '<a class="btn" href="editproduct.php?productId=' + p.productId + '" style="text-decoration:none;display:inline-block;">Edit</a>' +
                    (removed ? '<button class="btn ok" onclick="moderate(' + p.productId + ',\'AVAILABLE\')">Restore</button>'
                             : '<button class="btn warn" onclick="moderate(' + p.productId + ',\'REMOVED\')">Hide</button>') +
                    '<button class="btn bad" onclick="del(' + p.productId + ')">Delete</button></td></tr>';
            }).join('');
        }
        async function load() {
            try { all = await api('/api/products/admin'); render(); }
            catch (e) { document.getElementById('rows').innerHTML = '<tr><td colspan="5" class="empty">Could not load products.</td></tr>'; }
        }
        async function moderate(id, status) {
            if (!confirm('Set this product to ' + status + '?')) return;
            try { await api('/api/admin/products/' + id + '/moderate?status=' + status, 'PUT'); await load(); }
            catch (e) { alert('Could not update product: ' + e.message); }
        }
        async function del(id) {
            if (!confirm('Delete this product? Products with order history are archived instead.')) return;
            try { const r = await api('/api/products/' + id, 'DELETE'); if (r.message) alert(r.message); await load(); }
            catch (e) { alert('Could not delete product: ' + e.message); }
        }
        document.getElementById('search').addEventListener('input', render);
        document.getElementById('statusFilter').addEventListener('change', render);
        load();
    </script>
<script src="./js/back-button.js" data-target=".wrap" data-fallback="./admin.php"></script>
<script src="./js/notifications.js"></script>
</body>
</html>