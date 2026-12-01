<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders</title>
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
        <h1 style="margin: 4px 0 6px;">Order Management</h1>
        <p style="margin: 0 0 14px; color: #6a6a6a;">Track every customer order and move it through PENDING, PACKED, SHIPPED and DELIVERED.</p>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools"><input id="search" type="text" placeholder="Search order #, customer or email"><select id="statusFilter"><option value="">All statuses</option><option>PENDING</option><option>PACKED</option><option>SHIPPED</option><option>DELIVERED</option><option>CANCELLED</option></select></div>
            </div>
            <div style="overflow:auto;">
                <table>
                    <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody id="rows"><tr><td colspan="7" class="empty">Loading...</td></tr></tbody>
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

        const FLOW = ['PENDING', 'PACKED', 'SHIPPED', 'DELIVERED'];
        let all = [];
        function render() {
            const q = document.getElementById('search').value.trim().toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const list = all.filter(o => (!st || o.orderStatus === st) &&
                (!q || ('#' + o.orderId + ' ' + o.buyerName + ' ' + o.buyerEmail).toLowerCase().includes(q)));
            document.getElementById('count').textContent = list.length + ' of ' + all.length + ' orders';
            const tbody = document.getElementById('rows');
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="7" class="empty">No orders found.</td></tr>'; return; }
            tbody.innerHTML = list.map(o => {
                const next = FLOW[FLOW.indexOf(o.orderStatus) + 1];
                return '<tr><td>#' + esc(o.orderId) + '</td><td>' + esc(o.buyerName) + '<br><small>' + esc(o.buyerEmail) + '</small></td>' +
                    '<td>' + (o.orderDate ? new Date(o.orderDate).toLocaleString() : '-') + '</td>' +
                    '<td>&#8369;' + Number(o.totalAmount).toFixed(2) + '</td><td>' + esc(o.paymentMethod) + '</td>' +
                    '<td><span class="tag">' + esc(o.orderStatus) + '</span></td><td>' +
                    (next ? '<button class="btn ok" onclick="advance(' + o.orderId + ',\'' + next + '\')">Mark ' + next + '</button>' : '&mdash;') + '</td></tr>';
            }).join('');
        }
        async function load() {
            try { all = await api('/api/admin/orders'); render(); }
            catch (e) { document.getElementById('rows').innerHTML = '<tr><td colspan="7" class="empty">Could not load orders.</td></tr>'; }
        }
        async function advance(id, status) {
            if (!confirm('Mark order #' + id + ' as ' + status + '?')) return;
            try { await api('/api/orders/' + id + '/status?status=' + status, 'PUT'); await load(); }
            catch (e) { alert('Could not update order: ' + e.message); }
        }
        document.getElementById('search').addEventListener('input', render);
        document.getElementById('statusFilter').addEventListener('change', render);
        load();
    </script>
<script src="./js/back-button.js" data-target=".wrap" data-fallback="./admin.php"></script>
<script src="./js/notifications.js"></script>
</body>
</html>