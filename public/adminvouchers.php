<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vouchers | Admin | Uky Uky</title>
    <style>
        /* Page-specific bits only - cards, toolbar, table, pills and dialogs come from admin-shell.css */
        .ukp-main .panel .table-scroll table { min-width: 980px; }
        .v-code { font-weight: 800; font-size: 14px; letter-spacing: .04em; color: var(--ink); }
        .v-sub { font-size: 12px; color: var(--muted); line-height: 1.4; overflow-wrap: anywhere; }
        .v-muted { color: var(--muted); }
        tr.is-off .v-code { color: #8a8372; }

        .ukp-dialog.v-dialog { max-width: 580px; max-height: 92vh; overflow-y: auto; }
        .v-dialog-head { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
        .v-dialog-head h2 { margin: 0; font-size: 18px; font-weight: 800; line-height: 1.2; }
        .v-dialog-head p { margin: 3px 0 0; font-size: 13px; color: var(--muted); }
        .v-dialog .field { margin-bottom: 14px; }
        .v-dialog .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .v-dialog label { display: block; margin-bottom: 6px; font-size: 11px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #6b6551; }
        .v-dialog input, .v-dialog select { box-sizing: border-box; width: 100%; min-width: 0; text-overflow: ellipsis; height: 42px; border: 1px solid var(--line); border-radius: 10px; padding: 0 12px; font-size: 14px; background: #fff; color: var(--ink); font-family: inherit; }
        .v-dialog input:focus, .v-dialog select:focus { outline: none; border-color: var(--gold-hover); box-shadow: 0 0 0 3px rgba(251, 206, 96, .35); }
        #vCode { text-transform: uppercase; letter-spacing: .04em; }
        .v-hint { margin-top: 5px; font-size: 12px; color: var(--muted); }
        .v-dialog .form-error { display: none; margin-top: 4px; padding: 9px 12px; border-radius: 8px; background: var(--danger-soft); color: var(--danger); font-size: 13px; font-weight: 600; }
        .v-dialog .form-error.show { display: block; }
        .v-dialog-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; }
        .v-dialog-actions .btn { height: 40px; padding: 0 20px; font-size: 13px; }
        .btn:disabled { opacity: .45; cursor: not-allowed; }
        @media (max-width: 520px) { .v-dialog .row2 { grid-template-columns: 1fr; } }

        .v-close { display: none; }

        /* ==== Mobile only. Desktop and wide layouts above are untouched. ==== */

        /* Summary boxes: two columns, the third fills the row below (same as User Records) */
        @media (max-width: 700px) {
            body.admin-shell .summary.cols-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            body.admin-shell .summary.cols-3 > .stat-card:last-child:nth-child(odd) { grid-column: 1 / -1; }
        }

        /* [ search ........ ][ + ] on one row, status filter full width below */
        @media (max-width: 700px) {
            body.admin-shell .panel-head .tools { display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: flex-start; gap: 10px 8px; }
            body.admin-shell .panel-head .tools > .search-wrap { order: 1; flex: 0 0 calc(100% - 54px) !important; width: calc(100% - 54px); max-width: none; min-width: 0; }
            body.admin-shell .panel-head .tools > .add-btn { order: 2; flex: 0 0 44px !important; width: 44px; height: 44px; padding: 0; font-size: 16px; border-radius: 10px; }
            body.admin-shell .panel-head .tools > .add-btn .add-label { display: none; }
            body.admin-shell .panel-head .tools > select { order: 3; flex: 1 1 100% !important; width: 100%; min-width: 0; height: 42px; padding: 0 8px; font-size: 13px; }
            body.admin-shell .panel-head .tools input[type="text"] { height: 44px; font-size: 16px; }
        }

        /* Add / Edit Voucher dialog: compact sheet with an X button, number fields two per row, Cancel + Save side by side */
        @media (max-width: 600px) {
            body.admin-shell .ukp-dialog.v-dialog { padding: 18px 16px 16px; max-height: 92dvh; }
            .v-dialog-head { position: relative; margin-bottom: 14px; gap: 12px; padding-right: 40px; }
            .v-dialog-head h2 { font-size: 17px; }
            .v-close { display: grid; place-items: center; position: absolute; top: 0; right: 0; width: 36px; height: 36px; padding: 0; border: 0; border-radius: 10px; background: transparent; color: var(--ink); font-size: 18px; cursor: pointer; }
            .v-close:hover, .v-close:focus-visible { background: var(--hover); outline: none; }
            .v-dialog .field { margin-bottom: 12px; }
            .v-dialog label { margin-bottom: 5px; }
            .v-dialog input, .v-dialog select { height: 44px; font-size: 16px; padding: 0 10px; }
            .v-dialog .row2 { grid-template-columns: 1fr 1fr; gap: 10px; }
            .v-dialog .row2.row-dates { grid-template-columns: 1fr; gap: 0; }
            body.admin-shell .v-dialog .v-dialog-actions { flex-direction: row; gap: 10px; margin: 16px -16px -16px; padding: 12px 16px 16px; position: sticky; bottom: -16px; background: #fff; border-top: 1px solid var(--line); } /* Save/Cancel stay visible while the form scrolls */
            body.admin-shell .v-dialog .v-dialog-actions .btn { flex: 1 1 0; width: auto; height: 44px; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">
    <?php admin_open('vouchers'); ?>
        <h1>Vouchers</h1>
        <p>Create discount codes that customers can type in at checkout. Vouchers are never deleted - disable one to stop it being used, and enable it again any time.</p>
        <div class="summary cols-3" aria-label="Voucher summary">
            <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-ticket"></i></div><div><div class="stat-label">Total vouchers</div><div class="stat-value" id="sumTotal">-</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><i class="fa-solid fa-circle-check"></i></div><div><div class="stat-label">Active now</div><div class="stat-value" id="sumActive">-</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><i class="fa-solid fa-receipt"></i></div><div><div class="stat-label">Times redeemed</div><div class="stat-value" id="sumUsed">-</div></div></div>
        </div>
        <section class="panel">
            <div class="panel-head">
                <strong id="count">Loading...</strong>
                <div class="tools">
                    <div class="search-wrap" role="search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input id="searchInput" type="text" placeholder="Search code or description" aria-label="Search vouchers" autocomplete="off">
                    </div>
                    <select id="statusFilter" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option value="ACTIVE">Active</option>
                        <option value="SCHEDULED">Scheduled</option>
                        <option value="EXPIRED">Expired</option>
                        <option value="USED_UP">Used up</option>
                        <option value="DISABLED">Disabled</option>
                    </select>
                    <button type="button" class="btn ok add-btn" id="openAddBtn" aria-label="Add voucher" title="Add voucher"><i class="fa-solid fa-plus"></i><span class="add-label"> Add Voucher</span></button>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Voucher</th><th>Discount</th><th>Min. spend</th><th>Uses</th><th>Valid</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody id="voucherRows"><tr><td colspan="7" class="empty">Loading vouchers...</td></tr></tbody>
                </table>
            </div>
            <p class="panel-note"><i class="fa-solid fa-circle-info"></i><span>The discount applies to the items only, never to shipping. If a customer cancels an order, the voucher use goes back to them. Customers use a voucher by typing its code in the Order Summary at checkout.</span></p>
        </section>

    <div class="ukp-overlay" id="vModal" role="dialog" aria-modal="true" aria-labelledby="vModalTitle">
        <div class="ukp-dialog v-dialog">
            <div class="v-dialog-head">
                <div class="stat-icon available"><i class="fa-solid fa-ticket"></i></div>
                <div><h2 id="vModalTitle">Add Voucher</h2><p id="vModalSub">Create a discount code for checkout.</p></div>
                <button type="button" class="v-close" id="vClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="field"><label for="vCode">Code</label><input id="vCode" type="text" maxlength="30" autocomplete="off" placeholder="e.g. WELCOME10"><div class="v-hint" id="vCodeHint">Letters, numbers, dash or underscore. Customers are not case sensitive.</div></div>
            <div class="field"><label for="vDesc">Description (optional)</label><input id="vDesc" type="text" maxlength="150" autocomplete="off" placeholder="e.g. 10% off for new customers"></div>
            <div class="row2">
                <div class="field"><label for="vType">Discount type</label><select id="vType"><option value="PERCENT">Percent (%) off</option><option value="FIXED">Fixed amount (&#8369;) off</option></select></div>
                <div class="field"><label for="vValue" id="vValueLabel">Percent off</label><input id="vValue" type="number" min="0" step="0.01" inputmode="decimal"></div>
            </div>
            <div class="row2">
                <div class="field"><label for="vMin">Minimum spend (&#8369;)</label><input id="vMin" type="number" min="0" step="0.01" inputmode="decimal" placeholder="None"></div>
                <div class="field" id="vMaxWrap"><label for="vMax">Max discount (&#8369;)</label><input id="vMax" type="number" min="0" step="0.01" inputmode="decimal" placeholder="No cap"></div>
            </div>
            <div class="row2">
                <div class="field"><label for="vLimit">Total uses</label><input id="vLimit" type="number" min="1" step="1" inputmode="numeric" placeholder="Unlimited"></div>
                <div class="field"><label for="vPerUser">Uses per customer</label><input id="vPerUser" type="number" min="1" step="1" inputmode="numeric" value="1"></div>
            </div>
            <div class="v-hint" style="margin:-6px 0 14px;">Leave minimum spend, max discount and total uses empty for none, no cap and unlimited.</div>
            <div class="row2 row-dates">
                <div class="field"><label for="vStart">Starts (optional)</label><input id="vStart" type="datetime-local"></div>
                <div class="field"><label for="vEnd">Expires (optional)</label><input id="vEnd" type="datetime-local"></div>
            </div>
            <div class="form-error" id="vError" role="alert"></div>
            <div class="v-dialog-actions">
                <button type="button" class="btn" id="vCancel">Cancel</button>
                <button type="button" class="btn ok" id="vSave">Save</button>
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
            window.location.href = './login.php?next=' + encodeURIComponent('./adminvouchers.php');
        }
        document.getElementById('adminName').textContent = name;

        function authHeader() { return { 'Authorization': 'Bearer ' + token }; }

        let allVouchers = [];
        const $f = (id) => document.getElementById(id);
        const esc = v => String(v == null ? '' : v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const peso = n => '\u20B1' + Number(n).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const STATUS = {
            ACTIVE:    { label: 'Active',    cls: 'active' },
            SCHEDULED: { label: 'Scheduled', cls: 'pending' },
            EXPIRED:   { label: 'Expired',   cls: 'none' },
            USED_UP:   { label: 'Used up',   cls: 'none' },
            DISABLED:  { label: 'Disabled',  cls: 'deactivated' }
        };

        function fmtDate(iso) {
            if (!iso) return '';
            const d = new Date(iso.slice(0, 10) + 'T00:00:00');
            return d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
        }
        function validText(v) {
            if (!v.startsAt && !v.expiresAt) return '<span class="v-muted">No time limit</span>';
            if (v.startsAt && v.expiresAt) return esc(fmtDate(v.startsAt)) + ' &ndash; ' + esc(fmtDate(v.expiresAt));
            if (v.startsAt) return 'From ' + esc(fmtDate(v.startsAt));
            return 'Until ' + esc(fmtDate(v.expiresAt));
        }
        function discountText(v) {
            if (v.discountType === 'PERCENT') {
                return '<strong>' + esc(+v.discountValue) + '% off</strong>' + (v.maxDiscount != null ? '<div class="v-sub">max ' + esc(peso(v.maxDiscount)) + '</div>' : '');
            }
            return '<strong>' + esc(peso(v.discountValue)) + ' off</strong>';
        }

        function renderSummary() {
            $f('sumTotal').textContent = allVouchers.length;
            $f('sumActive').textContent = allVouchers.filter(v => v.status === 'ACTIVE').length;
            $f('sumUsed').textContent = allVouchers.reduce((n, v) => n + (v.usedCount || 0), 0);
        }

        function renderRows(list) {
            const tbody = $f('voucherRows');
            if (!allVouchers.length) { tbody.innerHTML = '<tr><td colspan="7" class="empty">No vouchers yet. Click "Add Voucher" to create the first one.</td></tr>'; return; }
            if (!list.length) { tbody.innerHTML = '<tr><td colspan="7" class="empty">No vouchers match your search or filter.</td></tr>'; return; }
            tbody.innerHTML = list.map(v => {
                const st = STATUS[v.status] || STATUS.DISABLED;
                const off = !v.isActive;
                return '<tr class="' + (off ? 'is-off' : '') + '">' +
                    '<td><div class="v-code">' + esc(v.code) + '</div><div class="v-sub">' + (v.description ? esc(v.description) : '&nbsp;') + '</div></td>' +
                    '<td>' + discountText(v) + '</td>' +
                    '<td>' + (v.minSpend > 0 ? esc(peso(v.minSpend)) : '<span class="v-muted">None</span>') + '</td>' +
                    '<td>' + esc(v.usedCount) + ' / ' + (v.usageLimit != null ? esc(v.usageLimit) : '&infin;') + '<div class="v-sub">' + esc(v.perUserLimit) + ' per customer</div></td>' +
                    '<td>' + validText(v) + '</td>' +
                    '<td><span class="status ' + st.cls + '">' + st.label + '</span></td>' +
                    '<td><div class="row-actions">' +
                        '<button class="btn" onclick="openEdit(' + v.voucherId + ')">Edit</button>' +
                        (v.isActive
                            ? '<button class="btn bad" onclick="toggleVoucher(' + v.voucherId + ', false, this)">Disable</button>'
                            : '<button class="btn ok" onclick="toggleVoucher(' + v.voucherId + ', true, this)">Enable</button>') +
                    '</div></td>' +
                '</tr>';
            }).join('');
        }

        function applyFilter() {
            const q = ($f('searchInput').value || '').trim().toLowerCase();
            const st = $f('statusFilter').value;
            const list = allVouchers.filter(v => {
                if (st && v.status !== st) return false;
                if (!q) return true;
                return (v.code || '').toLowerCase().includes(q) || (v.description || '').toLowerCase().includes(q);
            });
            const label = allVouchers.length + (allVouchers.length === 1 ? ' voucher' : ' vouchers');
            $f('count').textContent = (q || st) ? list.length + ' of ' + label : label;
            renderSummary();
            renderRows(list);
        }

        // A 401 means the login has expired (other errors keep their own message).
        function sessionExpired() {
            window.ukayToast('Your session has expired. Please log in again.', {type:'error'});
            window.location.href = './login.php?next=' + encodeURIComponent('./adminvouchers.php');
            return new Error('auth');
        }

        async function fetchVouchers() {
            const res = await fetch('/api/admin/vouchers', { headers: authHeader() });
            if (res.status === 401) throw sessionExpired();
            if (!res.ok) throw new Error('Failed to load vouchers');
            allVouchers = await res.json();
            applyFilter();
        }

        async function toggleVoucher(id, isActive, button) {
            if (button) { if (button.disabled) return; button.disabled = true; button.dataset.label = button.textContent; button.textContent = 'Please wait...'; }
            const msg = isActive ? 'Enable this voucher? Customers will be able to use it again.'
                                 : 'Disable this voucher? Customers will not be able to use it until you enable it again.';
            const yes = await window.ukayConfirm(msg, { title: 'Confirm voucher change', confirmText: isActive ? 'ENABLE' : 'DISABLE' });
            if (!yes) { if (button) { button.disabled = false; button.textContent = button.dataset.label; } return; }
            try {
                const res = await fetch('/api/admin/vouchers/' + id + '/status?isActive=' + isActive, { method: 'PUT', headers: authHeader() });
                if (res.status === 401) throw sessionExpired();
                if (!res.ok) throw new Error((await res.text()) || 'Failed to update voucher.');
                window.ukayToast(isActive ? 'Voucher enabled.' : 'Voucher disabled.');
                await fetchVouchers();
            } catch (e) {
                window.ukayToast(e.message || 'Failed to update voucher.', { type: 'error' });
            } finally {
                if (button) { button.disabled = false; button.textContent = button.dataset.label; }
            }
        }

        // ------------------------------------------------------------------ Add / Edit voucher
        let editingId = null;
        function showFormError(msg) { const e = $f('vError'); e.textContent = msg || ''; e.classList.toggle('show', !!msg); }
        function syncType() {
            const pct = $f('vType').value === 'PERCENT';
            $f('vValueLabel').textContent = pct ? 'Percent off' : 'Peso off (\u20B1)';
            $f('vMaxWrap').style.display = pct ? '' : 'none';
        }
        function openModal(v) {
            editingId = v ? v.voucherId : null;
            $f('vModalTitle').textContent = v ? 'Edit Voucher' : 'Add Voucher';
            $f('vModalSub').textContent = v ? 'Update this voucher.' : 'Create a discount code for checkout.';
            $f('vCode').value = v ? v.code : '';
            $f('vCode').disabled = !!(v && v.usedCount > 0);
            $f('vCodeHint').textContent = (v && v.usedCount > 0) ? 'The code cannot be changed because this voucher has already been used.' : 'Letters, numbers, dash or underscore. Customers are not case sensitive.';
            $f('vDesc').value = v ? (v.description || '') : '';
            $f('vType').value = v ? v.discountType : 'PERCENT';
            $f('vValue').value = v ? v.discountValue : '';
            $f('vMin').value = v && v.minSpend > 0 ? v.minSpend : '';
            $f('vMax').value = v && v.maxDiscount != null ? v.maxDiscount : '';
            $f('vLimit').value = v && v.usageLimit != null ? v.usageLimit : '';
            $f('vPerUser').value = v ? v.perUserLimit : 1;
            $f('vStart').value = v && v.startsAt ? v.startsAt.slice(0, 16) : '';
            $f('vEnd').value = v && v.expiresAt ? v.expiresAt.slice(0, 16) : '';
            syncType();
            showFormError('');
            $f('vModal').classList.add('open');
            setTimeout(() => $f(v && v.usedCount > 0 ? 'vDesc' : 'vCode').focus(), 30);
        }
        function closeModal() { $f('vModal').classList.remove('open'); editingId = null; }
        function openEdit(id) { const v = allVouchers.find(x => x.voucherId === id); if (v) openModal(v); }

        async function saveVoucher() {
            const btn = $f('vSave');
            const pct = $f('vType').value === 'PERCENT';
            const body = {
                code: $f('vCode').value.trim().toUpperCase(),
                description: $f('vDesc').value.trim(),
                discountType: $f('vType').value,
                discountValue: $f('vValue').value,
                minSpend: $f('vMin').value,
                maxDiscount: pct ? $f('vMax').value : '',
                usageLimit: $f('vLimit').value,
                perUserLimit: $f('vPerUser').value || 1,
                startsAt: $f('vStart').value,
                expiresAt: $f('vEnd').value
            };
            if (!body.code) return showFormError('Code is required.');
            if (!/^[A-Z0-9_-]{3,30}$/.test(body.code)) return showFormError('Code must be 3-30 characters: letters, numbers, dash or underscore.');
            if (body.discountValue === '' || Number(body.discountValue) <= 0) return showFormError('Enter a discount value.');
            if (pct && Number(body.discountValue) > 100) return showFormError('A percent discount cannot be more than 100.');
            showFormError('');
            btn.disabled = true;
            const creating = editingId === null;
            try {
                const res = await fetch(creating ? '/api/admin/vouchers' : '/api/admin/vouchers/' + editingId, {
                    method: creating ? 'POST' : 'PUT',
                    headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                    body: JSON.stringify(body)
                });
                if (res.status === 401) throw sessionExpired();
                if (!res.ok) throw new Error((await res.text()) || 'Could not save the voucher.');
                closeModal();
                window.ukayToast(creating ? 'Voucher created.' : 'Voucher updated.');
                await fetchVouchers();
            } catch (e) {
                showFormError(e.message || 'Could not save the voucher.');
            } finally {
                btn.disabled = false;
            }
        }

        $f('openAddBtn').addEventListener('click', () => openModal(null));
        $f('vCancel').addEventListener('click', closeModal);
        $f('vClose').addEventListener('click', closeModal);
        $f('vSave').addEventListener('click', saveVoucher);
        $f('vType').addEventListener('change', syncType);
        $f('vCode').addEventListener('input', function () { this.value = this.value.toUpperCase(); });
        $f('vModal').addEventListener('click', (e) => { if (e.target === $f('vModal')) closeModal(); });
        document.addEventListener('keydown', (e) => {
            if (!$f('vModal').classList.contains('open')) return;
            if (e.key === 'Escape') closeModal();
            if (e.key === 'Enter' && e.target.tagName === 'INPUT') { e.preventDefault(); saveVoucher(); }
        });
        $f('searchInput').addEventListener('input', applyFilter);
        $f('statusFilter').addEventListener('change', applyFilter);

        if (token && role === 'admin') fetchVouchers().catch(() => {
            $f('voucherRows').innerHTML = '<tr><td colspan="7" class="empty">Could not load vouchers.</td></tr>';
            window.ukayToast('Could not load vouchers.', { type: 'error' });
        });
    </script>
<?php admin_scripts(); ?>
</body>
</html>