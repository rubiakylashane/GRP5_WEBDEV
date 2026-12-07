<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Records | Admin | Uky Uky</title>
    <style>
        /* Page-specific bits only - cards, toolbar, table, pills and dialogs come from admin-shell.css (same as Products / Categories) */
        .ukp-main .panel .table-scroll table { min-width: 720px; }
        th:nth-child(1) { width: 36%; }
        .cust-cell { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .cust-avatar { flex: none; width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; font-size: 13px; font-weight: 800; letter-spacing: .02em; background: var(--gold-soft); color: var(--charcoal); border: 1px solid #f3e2ac; text-transform: uppercase; }
        .cust-avatar.off { background: var(--hover); color: #a39d8a; border-color: var(--line); }
        .cust-name { font-weight: 700; font-size: 14px; line-height: 1.3; color: var(--ink); overflow-wrap: anywhere; }
        .cust-sub { font-size: 12px; color: var(--muted); line-height: 1.4; overflow-wrap: anywhere; }
        .cust-muted { color: var(--muted); }
        tr.is-off .cust-name { color: #8a8372; }

        /* Add / Edit dialog (same look as Add Category) */
        .cust-dialog { max-width: 460px; }
        .cust-dialog-head { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
        .cust-dialog-head h2 { margin: 0; font-size: 18px; font-weight: 800; line-height: 1.2; }
        .cust-dialog-head p { margin: 3px 0 0; font-size: 13px; color: var(--muted); }
        .cust-dialog .field { margin-bottom: 14px; }
        .cust-dialog label { display: block; margin-bottom: 6px; font-size: 11px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #6b6551; }
        .cust-dialog input { width: 100%; height: 42px; border: 1px solid var(--line); border-radius: 10px; padding: 0 12px; font-size: 14px; background: #fff; color: var(--ink); font-family: inherit; box-sizing: border-box; }
        .cust-dialog select { width: 100%; height: 42px; border: 1px solid var(--line); border-radius: 10px; padding: 0 12px; font-size: 14px; background: #fff; color: var(--ink); font-family: inherit; }
        .cust-dialog select:focus { outline: none; border-color: var(--gold-hover); box-shadow: 0 0 0 3px rgba(251, 206, 96, .35); }
        .role-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: var(--hover); color: var(--ink); border: 1px solid var(--line); }
        .role-pill.admin { background: var(--gold-soft); }
        .cust-dialog input:focus { outline: none; border-color: var(--gold-hover); box-shadow: 0 0 0 3px rgba(251, 206, 96, .35); }
        .cust-dialog .form-error { display: none; margin-top: 4px; padding: 9px 12px; border-radius: 8px; background: var(--danger-soft); color: var(--danger); font-size: 13px; font-weight: 600; }
        .cust-dialog .form-error.show { display: block; }
        .cust-dialog-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; }
        .cust-dialog-actions .btn { height: 40px; padding: 0 20px; font-size: 13px; }
        .btn:disabled { opacity: .45; cursor: not-allowed; }
        .cust-close { display: none; }

        /* ==== Mobile only (phones / small tablets). Desktop and tablet-wide layouts above are untouched. ==== */

        /* Summary boxes: two columns (Total + Active side by side, Deactivated fills the row below) - same card style as Analytics */
        @media (max-width: 700px) {
            body.admin-shell .summary.cols-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            body.admin-shell .summary.cols-3 > .stat-card:last-child:nth-child(odd) { grid-column: 1 / -1; }
        }

        /* Search + Add: [ search ........ ][ + ] on one row (same as Categories); role + status filters sit side by side below (same as Analytics) */
        @media (max-width: 700px) {
            body.admin-shell .panel-head .tools { display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: flex-start; gap: 10px 8px; }
            body.admin-shell .panel-head .tools > .search-wrap { order: 1; flex: 0 0 calc(100% - 54px) !important; width: calc(100% - 54px); max-width: none; min-width: 0; }
            body.admin-shell .panel-head .tools > .add-btn { order: 2; flex: 0 0 44px !important; width: 44px; height: 44px; padding: 0; font-size: 16px; border-radius: 10px; }
            body.admin-shell .panel-head .tools > .add-btn .add-label { display: none; }
            body.admin-shell .panel-head .tools > select { order: 3; flex: 1 1 0 !important; width: auto; min-width: 0; height: 42px; padding: 0 8px; font-size: 13px; text-overflow: ellipsis; }
            body.admin-shell .panel-head .tools input[type="text"] { height: 44px; font-size: 16px; } /* 16px stops iOS zooming in */
        }

        /* Phones: table still scrolls sideways, but the User column keeps a readable width (name on one line, email under it) */
        @media (max-width: 900px) {
            body.admin-shell .ukp-main .panel .table-scroll > table { min-width: 860px; }
            th:nth-child(1) { width: auto; min-width: 280px; }
            body.admin-shell td.c-user { min-width: 280px; }
            .cust-cell { gap: 12px; }
            .cust-name { overflow-wrap: normal; word-break: normal; }
            .cust-sub { overflow-wrap: anywhere; line-height: 1.35; }
            body.admin-shell td.c-contact { white-space: nowrap; }
        }

        /* Add / Edit User dialog: compact bottom sheet, Cancel + Save side by side */
        @media (max-width: 600px) {
            body.admin-shell #custModal { align-items: center; justify-content: center; padding: 16px; } /* form sits in the middle of the screen */
            body.admin-shell .cust-dialog { padding: 18px 16px 16px; max-height: 88dvh; border-radius: 16px; }
            .cust-dialog-head { position: relative; margin-bottom: 14px; gap: 12px; padding-right: 40px; }
            .cust-close { display: grid; place-items: center; position: absolute; top: 0; right: 0; width: 36px; height: 36px; padding: 0; border: 0; border-radius: 10px; background: transparent; color: var(--ink); font-size: 18px; cursor: pointer; }
            .cust-close:hover, .cust-close:focus-visible { background: var(--hover); outline: none; }
            .cust-dialog-head h2 { font-size: 17px; }
            .cust-dialog .field { margin-bottom: 12px; }
            .cust-dialog label { margin-bottom: 5px; }
            .cust-dialog input, .cust-dialog select { height: 44px; font-size: 16px; }
            body.admin-shell .cust-dialog .cust-dialog-actions { flex-direction: row; gap: 10px; margin-top: 16px; }
            body.admin-shell .cust-dialog .cust-dialog-actions .btn { flex: 1 1 0; width: auto; height: 44px; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('customers'); ?>
        <h1>User Records</h1>
        <p>Add, edit and manage user accounts (customers and admins). Users are never deleted - deactivate an account to block access, and reactivate it any time.</p>
        <div class="summary cols-3" aria-label="User summary">
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><div class="stat-label">Total users</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg></div><div><div class="stat-label">Active</div><div class="stat-value" id="sumActive">-</div></div></div>
            <div class="stat-card"><div class="stat-icon deleted"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="17" x2="22" y1="8" y2="13"/><line x1="22" x2="17" y1="8" y2="13"/></svg></div><div><div class="stat-label">Deactivated</div><div class="stat-value" id="sumOff">-</div></div></div>
        </div>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools">
                    <div class="search-wrap" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input id="searchInput" type="text" placeholder="Search name, username, email or contact" aria-label="Search users" autocomplete="off">
                    </div>
                    <select id="roleFilter" aria-label="Filter by role"><option value="">All roles</option><option value="buyer">Customers</option><option value="admin">Admins</option></select>
                    <select id="statusFilter" aria-label="Filter by account status"><option value="">All statuses</option><option value="active">Active</option><option value="deactivated">Deactivated</option></select>
                    <button type="button" class="btn ok add-btn" id="openAddBtn" aria-label="Add user" title="Add user"><i class="fa-solid fa-plus"></i><span class="add-label"> Add User</span></button>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>User</th><th>Role</th><th>Contact</th><th>Account</th><th>Created At</th><th>Actions</th></tr></thead>
                    <tbody id="userRows"><tr><td colspan="6" class="empty">Loading accounts...</td></tr></tbody>
                </table>
            </div>
            <p class="panel-note"><i class="fa-solid fa-circle-info"></i><span>Users are never permanently deleted. Deactivate blocks the account from logging in but keeps its orders, reviews and history; Reactivate restores access. Admin accounts are protected and can't be edited or deactivated here.</span></p>
        </section>

    <div class="ukp-overlay" id="custModal" role="dialog" aria-modal="true" aria-labelledby="custModalTitle">
        <div class="ukp-dialog cust-dialog">
            <div class="cust-dialog-head">
                <div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                <div><h2 id="custModalTitle">Add User</h2><p id="custModalSub">Create a user account.</p></div>
                <button type="button" class="cust-close" id="custClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="field" id="fRoleWrap"><label for="fRole">Role</label><select id="fRole"><option value="buyer">Customer</option><option value="admin">Admin</option></select></div>
            <div class="field"><label for="fFullName">Full name</label><input id="fFullName" type="text" maxlength="150" autocomplete="off"></div>
            <div class="field"><label for="fUsername">Username</label><input id="fUsername" type="text" maxlength="30" autocomplete="off" autocapitalize="none" placeholder="Unique, e.g. maria_01"></div>
            <div class="field"><label for="fEmail">Email</label><input id="fEmail" type="email" maxlength="150" autocomplete="off"></div>
            <div class="field" id="fPasswordWrap"><label for="fPassword">Password</label><input id="fPassword" type="password" maxlength="72" autocomplete="new-password" placeholder="8+ characters, letters and numbers"></div>
            <div class="field"><label for="fContact">Contact number (optional)</label><input id="fContact" type="text" maxlength="30" autocomplete="off"></div>
            <div class="field"><label for="fAddress">Address (optional)</label><input id="fAddress" type="text" maxlength="255" autocomplete="off"></div>
            <div class="form-error" id="custError" role="alert"></div>
            <div class="cust-dialog-actions">
                <button type="button" class="btn" id="custCancel">Cancel</button>
                <button type="button" class="btn ok" id="custSave">Save</button>
            </div>
        </div>
    </div>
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

        let allUsers = [];
        const esc = v => String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

        function renderSummary() {
            const off = allUsers.filter(u => u.isActive === false).length;
            document.getElementById('sumTotal').textContent = allUsers.length;
            document.getElementById('sumActive').textContent = allUsers.length - off;
            document.getElementById('sumOff').textContent = off;
        }

        function rowStatusLabel(user) {
            const active = user.isActive !== false;
            return '<span class="status ' + (active ? 'active' : 'deactivated') + '">' + (active ? 'Active' : 'Deactivated') + '</span>';
        }

        function initials(name) {
            const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
            if (!parts.length) return '?';
            return (parts[0][0] + (parts.length > 1 ? parts[parts.length - 1][0] : '')).slice(0, 2);
        }

        function renderRows(users) {
            const tbody = document.getElementById('userRows');
            if (!allUsers.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="empty">No users yet. Click "Add User" to create the first one.</td></tr>';
                return;
            }
            if (!users || users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="empty">No users match your search or filter.</td></tr>';
                return;
            }

            tbody.innerHTML = users.map(user => {
                const active = user.isActive !== false;
                const isAdmin = user.role === 'admin';
                return '<tr class="' + (active ? '' : 'is-off') + '">' +
                    '<td class="c-user"><div class="cust-cell">' +
                        '<div class="cust-avatar' + (active ? '' : ' off') + '">' + esc(initials(user.fullName)) + '</div>' +
                        '<div><div class="cust-name">' + esc(user.fullName || '-') + '</div>' +
                        '<div class="cust-sub">' + (user.username ? '@' + esc(user.username) + ' &middot; ' : '') + esc(user.email || '-') + ' &middot; ID ' + user.userId + '</div></div>' +
                    '</div></td>' +
                    '<td class="c-role"><span class="role-pill' + (isAdmin ? ' admin' : '') + '">' + (isAdmin ? 'Admin' : 'Customer') + '</span></td>' +
                    '<td class="c-contact">' + (user.contactNo ? esc(user.contactNo) : '<span class="cust-muted">-</span>') + '</td>' +
                    '<td class="c-acct">' + rowStatusLabel(user) + '</td>' +
                    '<td class="c-date">' + (user.createdAt ? new Date(user.createdAt).toLocaleDateString() : '-') + '</td>' +
                    '<td class="c-actions"><div class="row-actions">' + (isAdmin ? '<span class="cust-muted">Protected</span>' : (
                        '<button class="btn" onclick="openEdit(' + user.userId + ')">Edit</button>' +
                        (active
                            ? '<button class="btn bad" onclick="toggleStatus(' + user.userId + ', false, this)">Deactivate</button>'
                            : '<button class="btn ok" onclick="toggleStatus(' + user.userId + ', true, this)">Reactivate</button>')
                    )) + '</div></td>' +
                '</tr>';
            }).join('');
        }

        function applyClientFilter() {
            const q = (document.getElementById('searchInput').value || '').trim().toLowerCase();
            const st = document.getElementById('statusFilter').value;
            const rf = document.getElementById('roleFilter').value;
            const filtered = allUsers.filter(u => {
                const active = u.isActive !== false;
                if (rf && u.role !== rf) return false;
                if (st === 'active' && !active) return false;
                if (st === 'deactivated' && active) return false;
                if (!q) return true;
                return (u.fullName || '').toLowerCase().includes(q)
                    || (u.username || '').toLowerCase().includes(q)
                    || (u.email || '').toLowerCase().includes(q)
                    || (u.contactNo || '').toLowerCase().includes(q);
            });
            const label = allUsers.length + (allUsers.length === 1 ? ' user' : ' users');
            document.getElementById('count').textContent = (q || st || rf) ? filtered.length + ' of ' + label : label;
            renderSummary();
            renderRows(filtered);
        }

        // A 401 means the login has expired (a 403 here can be a normal rule, e.g. "Admin accounts cannot be modified").
        function sessionExpired() {
            window.ukayToast('Your session has expired. Please log in again.', {type:'error'});
            window.location.href = './login.php?next=' + encodeURIComponent('./admincustomers.php');
            return new Error('auth');
        }

        async function fetchUsers() {
            const url = '/api/admin/users';   // all users (customers + admins)
            const res = await fetch(url, { headers: authHeader() });
            if (res.status === 401) throw sessionExpired();
            if (!res.ok) throw new Error('Failed to load users');
            allUsers = await res.json();
            applyClientFilter();
        }

        async function toggleStatus(userId, isActive, button) {
            if (button) { if (button.disabled) return; button.disabled = true; button.dataset.label = button.textContent; button.textContent = 'Please wait...'; }
            const action = isActive ? 'reactivate' : 'deactivate';
            const msg = isActive ? 'Reactivate this user account? They will be able to log in again.'
                                 : 'Deactivate this user account? The record is kept (not deleted), but they will not be able to log in until you reactivate it.';
            if (!(await window.ukayConfirm(msg, {title:'Confirm account change', confirmText:isActive ? 'REACTIVATE' : 'DEACTIVATE'}))) { if (button) {button.disabled=false; button.textContent=button.dataset.label;} return; }
            const url = '/api/admin/users/' + userId + '/status?isActive=' + isActive;
            try {
                const res = await fetch(url, { method: 'PUT', headers: authHeader() });
                if (res.status === 401) throw sessionExpired();
                if (!res.ok) throw new Error((await res.text()) || 'Failed to update account status.');
                window.ukayToast(isActive ? 'User account reactivated.' : 'User account deactivated.');
                await fetchUsers();
            } catch (error) {
                window.ukayToast(error.message || 'Failed to update account status.', {type:'error'});
            } finally {
                if (button) {button.disabled=false; button.textContent=button.dataset.label;}
            }
        }

        // ------------------------------------------------------------------ Add / Edit user
        let editingId = null;
        const $f = (id) => document.getElementById(id);
        function showFormError(msg) { const e = $f('custError'); e.textContent = msg || ''; e.classList.toggle('show', !!msg); }
        function openModal(user) {
            editingId = user ? user.userId : null;
            $f('custModalTitle').textContent = user ? 'Edit User' : 'Add User';
            $f('custModalSub').textContent = user ? 'Update this user\'s details.' : 'Create a user account.';
            $f('fFullName').value = user ? (user.fullName || '') : '';
            $f('fUsername').value = user ? (user.username || '') : '';
            $f('fEmail').value = user ? (user.email || '') : '';
            $f('fContact').value = user ? (user.contactNo || '') : '';
            $f('fAddress').value = user ? (user.address || '') : '';
            $f('fPassword').value = '';
            $f('fRole').value = 'buyer';
            $f('fRoleWrap').style.display = user ? 'none' : '';
            $f('fPasswordWrap').style.display = user ? 'none' : '';
            showFormError('');
            $f('custModal').classList.add('open');
            setTimeout(() => $f('fFullName').focus(), 30);
        }
        function closeModal() { $f('custModal').classList.remove('open'); editingId = null; }
        function openEdit(id) { const u = allUsers.find(x => x.userId === id); if (u) openModal(u); }

        async function saveUser() {
            const btn = $f('custSave');
            const body = {
                fullName: $f('fFullName').value.trim(),
                username: $f('fUsername').value.trim().toLowerCase(),
                email: $f('fEmail').value.trim(),
                contactNo: $f('fContact').value.trim(),
                address: $f('fAddress').value.trim()
            };
            if (!body.fullName) return showFormError('Full name is required.');
            if (!/^[a-z0-9][a-z0-9._]{2,29}$/.test(body.username)) return showFormError('Username must be 3-30 characters: letters, numbers, dots or underscores.');
            if (!body.email) return showFormError('Email is required.');
            if (editingId === null) {
                body.role = $f('fRole').value;
                body.password = $f('fPassword').value;
                if (!body.password) return showFormError('Password is required.');
            }
            showFormError('');
            btn.disabled = true;
            const creating = editingId === null;
            try {
                const res = await fetch(creating ? '/api/admin/users' : '/api/admin/users/' + editingId, {
                    method: creating ? 'POST' : 'PUT',
                    headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                    body: JSON.stringify(body)
                });
                if (res.status === 401) throw sessionExpired();
                if (!res.ok) throw new Error((await res.text()) || 'Could not save the user.');
                closeModal();
                window.ukayToast(creating ? 'User added.' : 'User updated.');
                await fetchUsers();
            } catch (error) {
                showFormError(error.message || 'Could not save the user.');
            } finally {
                btn.disabled = false;
            }
        }

        $f('openAddBtn').addEventListener('click', () => openModal(null));
        $f('custCancel').addEventListener('click', closeModal);
        $f('custClose').addEventListener('click', closeModal);
        $f('custSave').addEventListener('click', saveUser);
        $f('custModal').addEventListener('click', (e) => { if (e.target === $f('custModal')) closeModal(); });
        document.addEventListener('keydown', (e) => {
            if (!$f('custModal').classList.contains('open')) return;
            if (e.key === 'Escape') closeModal();
            if (e.key === 'Enter' && e.target.tagName === 'INPUT') { e.preventDefault(); saveUser(); }
        });

        document.getElementById('searchInput').addEventListener('input', applyClientFilter);
        document.getElementById('statusFilter').addEventListener('change', applyClientFilter);
        document.getElementById('roleFilter').addEventListener('change', applyClientFilter);

        if (token && role === 'admin') fetchUsers().catch(() => {
            document.getElementById('userRows').innerHTML = '<tr><td colspan="6" class="empty">Could not load users.</td></tr>'; window.ukayToast('Could not load user records.', {type:'error'});
        });
    </script>
<?php admin_scripts(); ?>
</body>
</html>