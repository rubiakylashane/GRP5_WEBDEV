<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | Admin | Ukay Ukay</title>
    <style>
        .thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 8px; vertical-align: middle; margin-right: 8px; }

        /* Phones: search and status filter side by side on one row */
        @media (max-width: 700px) {
            body.admin-shell .panel-head .tools { display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center; justify-content: flex-start; gap: 8px; }
            body.admin-shell .panel-head .tools > .search-wrap { flex: 1 1 0 !important; width: auto; max-width: none; min-width: 0; }
            body.admin-shell .panel-head .tools > select { flex: 0 0 38% !important; width: 38%; min-width: 0; padding: 0 8px; text-overflow: ellipsis; }
            body.admin-shell .panel-head .tools input[type="text"], body.admin-shell .panel-head .tools select { height: 44px; font-size: 16px; }
            body.admin-shell .panel-head .tools select { font-size: 13px; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('orders'); ?>
        <h1>Orders</h1>
        <p>Move each order through PENDING, PACKED, SHIPPED and DELIVERED. You can undo the last step, or cancel an order that has not shipped yet. A cancelled order is final.</p>
        <div class="summary" aria-label="Order summary">
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/></svg></div><div><div class="stat-label">Total orders</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.17a2 2 0 0 0-.59-1.41L12 12l-4.41 4.41A2 2 0 0 0 7 17.83V22"/><path d="M7 2v4.17a2 2 0 0 0 .59 1.41L12 12l4.41-4.41A2 2 0 0 0 17 6.17V2"/></svg></div><div><div class="stat-label">Pending</div><div class="stat-value" id="sumPending">-</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></div><div><div class="stat-label">Packed</div><div class="stat-value" id="sumPacked">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></div><div><div class="stat-label">Shipped</div><div class="stat-value" id="sumShipped">-</div></div></div>
            <div class="stat-card"><div class="stat-icon sold"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div><div><div class="stat-label">Delivered</div><div class="stat-value" id="sumDelivered">-</div></div></div>
        </div>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools">
                    <div class="search-wrap" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input id="search" type="text" placeholder="Search order" aria-label="Search orders" autocomplete="off">
                    </div>
                    <select id="statusFilter" aria-label="Filter by status"><option value="">All statuses</option><option>PENDING</option><option>PACKED</option><option>SHIPPED</option><option>DELIVERED</option><option>CANCELLED</option></select>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody id="rows"><tr><td colspan="7" class="empty">Loading...</td></tr></tbody>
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
        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }
        function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
        async function api(url, method) {
            const res = await fetch(url, { method: method || 'GET', headers: authHeader() });
            if (res.status === 401 || res.status === 403) { if (window.ukayToast) ukayToast('Admin access required.', {type:'error'}); window.location.href = './login.php?next=' + encodeURIComponent('./admin.php'); throw new Error('auth'); }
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

        const FLOW = ['PENDING', 'PACKED', 'SHIPPED', 'DELIVERED'];
        let all = [];
        function renderSummary() {
            const n = st => all.filter(o => o.orderStatus === st).length;
            document.getElementById('sumTotal').textContent = all.length;
            document.getElementById('sumPending').textContent = n('PENDING');
            document.getElementById('sumPacked').textContent = n('PACKED');
            document.getElementById('sumShipped').textContent = n('SHIPPED');
            document.getElementById('sumDelivered').textContent = n('DELIVERED');
        }
        function render() {
            renderSummary();
            const q = document.getElementById('search').value.trim().toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const list = all.filter(o => (!st || o.orderStatus === st) &&
                (!q || ('#' + o.orderId + ' ' + o.buyerName + ' ' + o.buyerEmail).toLowerCase().includes(q)));
            document.getElementById('count').textContent = list.length + ' of ' + all.length + ' orders';
            const tbody = document.getElementById('rows');
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="7" class="empty">No orders found.</td></tr>'; return; }
            tbody.innerHTML = list.map(o => {
                const idx = FLOW.indexOf(o.orderStatus);
                const next = idx === -1 ? undefined : FLOW[idx + 1];   // CANCELLED is not in the flow, so it has no next step
                return '<tr><td>#' + esc(o.orderId) + '</td><td>' + esc(o.buyerName) + '<br><small>' + esc(o.buyerEmail) + '</small></td>' +
                    '<td>' + (o.orderDate ? new Date(o.orderDate).toLocaleString() : '-') + '</td>' +
                    '<td>&#8369;' + Number(o.totalAmount).toFixed(2) + '</td><td>' + esc(o.paymentMethod) + '</td>' +
                    '<td><span class="tag ' + esc(o.orderStatus) + '">' + esc(o.orderStatus) + '</span></td><td>' +
                    actions(o, next) + '</td></tr>';
            }).join('');
        }
        // Next step, plus the two exceptions: undo the last step, or cancel (not shipped yet; cancelled orders have no actions)
        function actions(o, next) {
            const st = o.orderStatus, id = o.orderId, out = [];
            if (next) out.push('<button class="btn ok" onclick="advance(' + id + ',\'' + next + '\', this)">Mark ' + next + '</button>');
            if (st === 'PACKED' || st === 'SHIPPED') out.push('<button class="btn" onclick="undoStep(' + id + ',\'' + st + '\', this)"><i class="fa-solid fa-rotate-left"></i> Undo</button>');
            if (st === 'PENDING' || st === 'PACKED') out.push('<button class="btn bad" onclick="cancelOrder(' + id + ', this)">Cancel order</button>');
            return out.length ? '<div class="row-actions">' + out.join('') + '</div>' : '&mdash;';
        }
        async function runAction(button, confirmMsg, opts, url, okMsg) {
            if (button && button.disabled) return;
            if (button) { button.disabled = true; button.dataset.label = button.innerHTML; }
            if (!(await ukayConfirm(confirmMsg, opts))) { if (button) button.disabled = false; return; }
            try { await api(url, 'PUT'); ukayToast(okMsg); await load(); }
            catch (e) { ukayToast('Could not update order: ' + e.message, {type:'error'}); if (button) { button.disabled = false; button.innerHTML = button.dataset.label; } }
        }
        function undoStep(id, st, button) {
            const prev = FLOW[FLOW.indexOf(st) - 1];
            runAction(button, 'Move order #' + id + ' back from ' + st + ' to ' + prev + '? The customer will be notified.', {title:'Undo last step', confirmText:'UNDO'}, '/api/admin/orders/' + id + '/undo', 'Order moved back to ' + prev + '.');
        }
        function cancelOrder(id, button) {
            runAction(button, 'Cancel order #' + id + '? The items go back to stock and the customer is notified. This cannot be undone.', {title:'Cancel order', confirmText:'CANCEL ORDER'}, '/api/admin/orders/' + id + '/cancel', 'Order cancelled.');
        }
        async function load() {
            try { all = await fetchAll('/api/admin/orders'); render(); }
            catch (e) { document.getElementById('rows').innerHTML = '<tr><td colspan="7" class="empty">Could not load orders.</td></tr>'; }
        }
        async function advance(id, status, button) {
            if (button && button.disabled) return;
            if (button) {button.disabled=true; button.dataset.label=button.textContent;}
            if (!(await ukayConfirm('Mark order #' + id + ' as ' + status + '?', {title:'Update order status', confirmText:'CONFIRM'}))) { if (button) button.disabled=false; return; }
            if (button) button.textContent='Updating...';
            try { await api('/api/orders/' + id + '/status?status=' + status, 'PUT'); ukayToast('Order status updated.'); await load(); }
            catch (e) { ukayToast('Could not update order: ' + e.message, {type:'error'}); if (button) {button.disabled=false; button.textContent='Mark ' + status;} }
        }
        document.getElementById('search').addEventListener('input', render);
        document.getElementById('statusFilter').addEventListener('change', render);
        if (token && role === 'admin') load();
    </script>
<?php admin_scripts(); ?>
</body>
</html>