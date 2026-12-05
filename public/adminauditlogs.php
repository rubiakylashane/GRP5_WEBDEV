<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs | Admin | Ukay Ukay</title>
    <style>
        /* Gmail-style pager: "1-30 of 245" with previous / next arrows */
        .pager { display: none; align-items: center; gap: 4px; margin-left: auto; }
        .pager.show { display: inline-flex; }
        .pager-info { font-size: 13px; font-weight: 600; color: var(--muted); margin-right: 6px; white-space: nowrap; }
        .pager-btn { width: 36px; height: 36px; display: inline-grid; place-items: center; padding: 0; border: 1px solid transparent; border-radius: 50%; background: transparent; color: var(--ink); font-size: 13px; cursor: pointer; }
        .pager-btn:hover:not(:disabled) { background: var(--hover); border-color: var(--line); }
        .pager-btn:focus-visible { outline: 2px solid var(--gold-hover); outline-offset: 2px; }
        .pager-btn:disabled { opacity: .35; cursor: default; }
        .pager-foot { display: none; justify-content: flex-end; padding: 10px 20px; border-top: 1px solid var(--line); background: var(--cream); }
        .pager-foot.show { display: flex; }

        /* ==== Mobile only. Desktop / tablet layouts above are untouched. ==== */
        @media (max-width: 900px) {
            body.admin-shell .table-scroll td:first-child { white-space: nowrap; overflow-wrap: normal; word-break: keep-all; } /* timestamp stays on one line (incl. AM/PM) */
        }
        @media (max-width: 600px) {
            /* Header: entry count on the left, pager on the right (one row) */
            body.admin-shell .panel > .panel-head { flex-direction: row; flex-wrap: nowrap; align-items: center; justify-content: space-between; gap: 8px; padding: 12px 14px; }
            .panel-head .pager { margin-left: 0; flex: none; }
            .pager-info { font-size: 12px; margin-right: 2px; }
            .pager-btn { width: 40px; height: 40px; }
            .pager-foot { justify-content: center; padding: 8px 14px; }

            /* Filters: compact 2-column grid - Search full width, Who | Table, From | To, Reset full width */
            body.admin-shell .panel > .filter-bar { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; padding: 12px 14px; align-items: end; }
            .filter-bar .f { font-size: 11px; gap: 4px; min-width: 0; }
            .filter-bar .f-search { grid-column: 1 / -1; }
            body.admin-shell .filter-bar input, body.admin-shell .filter-bar select { height: 44px; font-size: 16px; padding: 0 10px; min-width: 0; width: 100%; }
            body.admin-shell .filter-bar input[type="date"] { font-size: 15px; padding: 0 8px; }
            body.admin-shell .filter-bar .btn { grid-column: 1 / -1; height: 44px; font-size: 13px; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('audit'); ?>
        <h1>Audit Logs</h1>
        <p>Everything admins and customers do on the site is recorded here: product changes, order updates, sign-ups, logins, orders and messages.</p>
        <div class="summary cols-4" aria-label="Audit summary">
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg></div><div><div class="stat-label">Total entries</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon sold"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg></div><div><div class="stat-label">Admin actions</div><div class="stat-value" id="sumAdmin">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div><div><div class="stat-label">Customer actions</div><div class="stat-value" id="sumCustomer">-</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18"/><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M3 15h18"/></svg></div><div><div class="stat-label">Tables affected</div><div class="stat-value" id="sumTables">-</div></div></div>
        </div>
        <section class="panel">
            <div class="panel-head">
                <strong id="resultCount">Loading...</strong>
                <div class="pager" data-pager aria-label="Pagination">
                    <span class="pager-info" data-pager-info></span>
                    <button type="button" class="pager-btn" data-pager-prev aria-label="Newer entries" title="Newer"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" class="pager-btn" data-pager-next aria-label="Older entries" title="Older"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="filter-bar">
                <label class="f f-search">Search
                    <input id="searchInput" type="text" placeholder="Name, action or table">
                </label>
                <label class="f">Who
                    <select id="roleFilter">
                        <option value="">All users</option>
                        <option value="admin">Admins</option>
                        <option value="customer">Customers</option>
                    </select>
                </label>
                <label class="f">Table
                    <select id="tableFilter"><option value="">All tables</option></select>
                </label>
                <label class="f">From
                    <input id="fromDate" type="date">
                </label>
                <label class="f">To
                    <input id="toDate" type="date">
                </label>
                <button type="button" class="btn" id="resetBtn">Reset</button>
            </div>

            <div class="table-scroll">
                <table>
                    <thead><tr><th>Timestamp</th><th>User</th><th>Role</th><th>Action</th><th>Table</th></tr></thead>
                    <tbody id="logRows"><tr><td colspan="5" class="empty">Loading logs...</td></tr></tbody>
                </table>
            </div>
            <div class="pager-foot" data-pager-foot>
                <div class="pager show" data-pager aria-label="Pagination">
                    <span class="pager-info" data-pager-info></span>
                    <button type="button" class="pager-btn" data-pager-prev aria-label="Newer entries" title="Newer"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" class="pager-btn" data-pager-next aria-label="Older entries" title="Older"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
        </section>
    <?php admin_close(); ?>

    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
        const name = sessionStorage.getItem('currentUserFullName') || 'Administrator';

        if (!token || role !== 'admin') {
            if (window.ukayToast) ukayToast('Admin access required.', {type:'error'});
            window.location.href = './login.php?next=' + encodeURIComponent('./admin.php');
        }
        document.getElementById('adminName').textContent = name;

        function authHeader() {
            return { 'Authorization': 'Bearer ' + token };
        }

        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }

        let allLogs = [];
        const $ = (id) => document.getElementById(id);
        const esc = (v) => String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

        const PAGE_SIZE = 30;
        let page = 1;
        let filtered = [];

        function updatePager() {
            const total = filtered.length;
            const pages = Math.max(1, Math.ceil(total / PAGE_SIZE));
            const from = total ? (page - 1) * PAGE_SIZE + 1 : 0;
            const to = Math.min(page * PAGE_SIZE, total);
            const needed = total > PAGE_SIZE;
            document.querySelectorAll('[data-pager]').forEach(el => { if (!el.closest('[data-pager-foot]')) el.classList.toggle('show', needed); });
            document.querySelectorAll('[data-pager-foot]').forEach(el => el.classList.toggle('show', needed));
            document.querySelectorAll('[data-pager-info]').forEach(el => { el.textContent = from + '-' + to + ' of ' + total; });
            document.querySelectorAll('[data-pager-prev]').forEach(b => { b.disabled = page <= 1; });
            document.querySelectorAll('[data-pager-next]').forEach(b => { b.disabled = page >= pages; });
        }

        function goToPage(n, scroll) {
            const pages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
            page = Math.min(Math.max(1, n), pages);
            renderRows();
            if (scroll) { const head = document.querySelector('.panel-head'); if (head) head.scrollIntoView({ block: 'start', behavior: 'smooth' }); }
        }

        function renderRows() {
            const list = filtered;
            const tbody = $('logRows');
            $('resultCount').textContent = list.length + (list.length === 1 ? ' entry' : ' entries') + (list.length !== allLogs.length ? ' of ' + allLogs.length : '');
            updatePager();
            if (!list.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="empty">No audit logs match these filters.</td></tr>';
                return;
            }
            const slice = list.slice((page - 1) * PAGE_SIZE, page * PAGE_SIZE);
            tbody.innerHTML = slice.map(log => {
                const date = log.timestamp ? new Date(log.timestamp).toLocaleString() : '-';
                const isAdmin = log.role === 'admin';
                return '<tr>' +
                    '<td data-label="Timestamp">' + esc(date) + '</td>' +
                    '<td data-label="User"><span>' + esc(log.userName || 'Unknown user') + ' <span class="uid">#' + esc(log.userId || log.adminId || '-') + '</span></span></td>' +
                    '<td data-label="Role"><span class="role ' + (isAdmin ? 'admin' : 'customer') + '">' + (isAdmin ? 'Admin' : 'Customer') + '</span></td>' +
                    '<td data-label="Action"><span class="tag">' + esc(log.action || '-') + '</span></td>' +
                    '<td data-label="Table">' + esc(log.tableAffected || '-') + '</td>' +
                '</tr>';
            }).join('');
        }

        function dayStart(v) { return v ? new Date(v + 'T00:00:00').getTime() : null; }
        function dayEnd(v) { return v ? new Date(v + 'T23:59:59.999').getTime() : null; }

        function applyFilter() {
            const q = ($('searchInput').value || '').trim().toLowerCase();
            const role = $('roleFilter').value, table = $('tableFilter').value;
            const from = dayStart($('fromDate').value), to = dayEnd($('toDate').value);
            filtered = allLogs.filter(log => {
                if (role && log.role !== role) return false;
                if (table && log.tableAffected !== table) return false;
                if (from || to) {
                    const t = new Date(log.timestamp).getTime();
                    if (isNaN(t) || (from && t < from) || (to && t > to)) return false;
                }
                if (q) {
                    const hay = ((log.action || '') + ' ' + (log.tableAffected || '') + ' ' + (log.userName || '') + ' #' + (log.userId || '')).toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });
            page = 1;
            renderRows();
        }

        function fillTables() {
            const tables = Array.from(new Set(allLogs.map(l => l.tableAffected).filter(Boolean))).sort();
            $('tableFilter').innerHTML = '<option value="">All tables</option>' + tables.map(t => '<option value="' + esc(t) + '">' + esc(t) + '</option>').join('');
        }

        async function loadLogs() {
            try {
                // Logs come in chunks of 500; keep asking until a short chunk arrives so nothing is cut off.
                allLogs = [];
                for (let offset = 0; ; offset += 500) {
                    const res = await fetch('/api/admin/audit-logs?limit=500&offset=' + offset, { headers: authHeader() });
                    if (!res.ok) throw new Error('Failed to load logs');
                    const part = await res.json();
                    allLogs.push(...part);
                    if (part.length < 500) break;
                }
                fillTables();
                $('sumTotal').textContent = allLogs.length;
                $('sumAdmin').textContent = allLogs.filter(l => l.role === 'admin').length;
                $('sumCustomer').textContent = allLogs.filter(l => l.role !== 'admin').length;
                $('sumTables').textContent = new Set(allLogs.map(l => l.tableAffected).filter(Boolean)).size;
                applyFilter();
            } catch (_) {
                $('logRows').innerHTML = '<tr><td colspan="5" class="empty">Could not load audit logs.</td></tr>';
            }
        }

        ['searchInput', 'roleFilter', 'tableFilter', 'fromDate', 'toDate'].forEach(id => $(id).addEventListener(id === 'searchInput' ? 'input' : 'change', applyFilter));
        $('resetBtn').addEventListener('click', () => {
            $('searchInput').value = ''; $('roleFilter').value = ''; $('tableFilter').value = ''; $('fromDate').value = ''; $('toDate').value = '';
            applyFilter();
        });
        document.querySelectorAll('[data-pager-prev]').forEach(b => b.addEventListener('click', () => goToPage(page - 1, b.closest('[data-pager-foot]') !== null)));
        document.querySelectorAll('[data-pager-next]').forEach(b => b.addEventListener('click', () => goToPage(page + 1, b.closest('[data-pager-foot]') !== null)));
        if (token && role === 'admin') loadLogs();
    </script>
<?php admin_scripts(); ?>
</body>
</html>