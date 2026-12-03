<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics & Revenue | Admin | Ukay Ukay</title>
    <style>
        /* ---- Analytics: page-specific bits only (the look comes from admin-shell.css) ---- */
        .sales-body { padding: 22px 24px 18px; }
        .sec-sub { color: var(--muted); font-size: 12.5px; margin-bottom: 8px; }
        .sales-total { font-size: 30px; font-weight: 800; letter-spacing: -.01em; }
        .sales-total small { font-size: 12px; font-weight: 600; color: var(--muted); letter-spacing: 0; margin-left: 6px; }
        .chart-wrap { position: relative; height: 320px; margin-top: 14px; }
        .chart-wrap svg { position: absolute; inset: 0; width: 100%; height: 100%; display: block; overflow: visible; }
        .chart-tip { position: absolute; pointer-events: none; transform: translate(-50%, -100%); background: #1d1d1d; color: #fff; padding: 8px 11px; border-radius: 9px; font-size: 12px; line-height: 1.4; white-space: nowrap; opacity: 0; transition: opacity .12s; z-index: 5; box-shadow: 0 8px 20px rgba(0,0,0,.25); }
        .chart-tip b { color: #fbce60; }
        .chart-empty { position: absolute; inset: 0; display: none; align-items: center; justify-content: center; color: #8b8570; font-size: 13px; font-weight: 600; pointer-events: none; text-align: center; padding: 0 20px; }
        .filter-label { font-size: 12px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; }
        .tools .is-hidden { display: none; }
        .tools select { min-width: 110px; }
        .csv-btn { display: inline-flex; align-items: center; gap: 8px; }
        .cat-note { padding: 12px 20px 16px; font-size: 12.5px; color: var(--muted); }
        .filter-chip { display: inline-block; margin-left: 10px; padding: 3px 11px; border-radius: 999px; background: var(--gold-soft); border: 1px solid #f3e2ac; font-size: 12px; font-weight: 700; color: #000; }
        @media (max-width: 640px) { .chart-wrap { height: 250px; } .sales-total { font-size: 25px; } }

        /* Phones: each filter stays on ONE line (selects side by side); the CSV button sits beside its filter as an icon */
        @media (max-width: 700px) {
            body.admin-shell .panel-head .tools { flex-direction: row; flex-wrap: nowrap; align-items: center; justify-content: flex-start; gap: 8px; }
            body.admin-shell .panel-head .tools > select { flex: 1 1 0 !important; width: auto; min-width: 0; height: 42px; padding: 0 6px; font-size: 13px; text-overflow: ellipsis; }
            body.admin-shell .panel-head .tools > .csv-btn { flex: 0 0 auto !important; width: 44px; height: 42px; padding: 0; font-size: 16px; border-radius: 10px; }
            body.admin-shell .panel-head .tools > select:first-child { flex-grow: 1.6 !important; }
            .csv-btn .csv-label { display: none; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">

    <?php admin_open('analytics'); ?>
        <h1>Analytics</h1>
        <p>Revenue, sales and category performance at a glance.</p>
        <div class="summary cols-4" aria-label="Key metrics">
            <div class="stat-card"><div class="stat-icon "><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11H4"/><path d="M20 7H4"/><path d="M7 21V4a1 1 0 0 1 1-1h4a1 1 0 0 1 0 12H7"/></svg></div><div><div class="stat-label">Revenue this month</div><div class="stat-value" id="metricRevenue">&#8369;0</div></div></div>
            <div class="stat-card"><div class="stat-icon available"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><div><div class="stat-label">Items sold this month</div><div class="stat-value" id="metricSold">0</div></div></div>
            <div class="stat-card"><div class="stat-icon draft"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.59 2.59A2 2 0 0 0 11.17 2H4a2 2 0 0 0-2 2v7.17a2 2 0 0 0 .59 1.42l8.7 8.7a2.43 2.43 0 0 0 3.42 0l6.58-6.58a2.43 2.43 0 0 0 0-3.42z"/><path d="M7.5 7.5h.01"/></svg></div><div><div class="stat-label">Average order value</div><div class="stat-value" id="metricAverage">&#8369;0</div></div></div>
            <div class="stat-card"><div class="stat-icon sold"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></div><div><div class="stat-label">Total product views</div><div class="stat-value" id="metricViews">0</div></div></div>
        </div>

        <section class="panel" style="margin-bottom: 18px;">
            <div class="panel-head">
                <strong>Sales Overview</strong>
                <div class="tools" role="group" aria-label="Sales overview filter">
                    <select id="salesView" aria-label="View by">
                        <option value="monthly" selected>Monthly</option>
                        <option value="daily">Daily</option>
                        <option value="yearly">Yearly</option>
                    </select>
                    <select id="salesMonth" class="is-hidden" aria-label="Month"></select>
                    <select id="salesYear" aria-label="Year"></select>
                </div>
            </div>
            <div class="sales-body">
                <div class="sec-sub" id="salesSub">Revenue per month</div>
                <div class="sales-total"><span id="salesTotal">&#8369;0</span><small id="salesNote"></small></div>
                <div class="chart-wrap" id="chartWrap">
                    <svg id="salesSvg" role="img" aria-label="Sales revenue chart"></svg>
                    <div class="chart-empty" id="chartEmpty">No sales for this period.</div>
                    <div class="chart-tip" id="chartTip"></div>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <strong>Category Revenue Data <span class="filter-chip" id="catChip">All time</span></strong>
                <div class="tools" role="group" aria-label="Category revenue filter">
                    <select id="catPeriod" aria-label="Period">
                        <option value="all" selected>All time</option>
                        <option value="year">By year</option>
                        <option value="month">By month</option>
                    </select>
                    <select id="catMonth" class="is-hidden" aria-label="Month"></select>
                    <select id="catYear" class="is-hidden" aria-label="Year"></select>
                    <button type="button" class="btn main csv-btn" id="catCsv" aria-label="Download CSV" title="Download CSV"><i class="fa-solid fa-file-csv" aria-hidden="true"></i><span class="csv-label">Download CSV</span></button>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Category</th><th>Items Sold</th><th>Revenue Generated</th><th>% of Total Revenue</th></tr></thead>
                    <tbody id="categoryRevenueBody"><tr><td colspan="4" class="empty">Loading...</td></tr></tbody>
                </table>
            </div>
            <div class="cat-note">Category revenue counts item prices only (shipping fees are not included) and leaves out cancelled orders. The CSV contains exactly what the selected filter shows.</div>
        </section>
    <?php admin_close(); ?>

    <script>
        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }
        const authToken = sessionStorage.getItem('authToken');
        const authHeaders = () => authToken ? { 'Authorization': 'Bearer ' + authToken } : {};

        const $ = (id) => document.getElementById(id);
        const up = (v) => String(v || '').toUpperCase();
        const peso = (n) => '₱' + Number(n || 0).toLocaleString('en-PH', { maximumFractionDigits: 0 });
        const esc = (v) => String(v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const MONTHS = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const MONTHS_LONG = ['January','February','March','April','May','June','July','August','September','October','November','December'];

        function ensureAdminAccess() {
            const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
            if (!sessionStorage.getItem('authToken') || role !== 'admin') {
                if (window.ukayToast) ukayToast('Admin access required.', {type:'error'});
                window.location.href = './login.php?next=' + encodeURIComponent('./admin.php');
                return false;
            }
            return true;
        }

        async function getJson(url) {
            try {
                const res = await fetch(url, { headers: authHeaders() });
                if (!res.ok) return null;
                return await res.json();
            } catch (_) { return null; }
        }

        // ------------------------------------------------------------------ Data
        const NOW = new Date();
        let orders = [];   // paid / active orders  [{d: Date, amount}]
        let items = [];    // sold line items       [{d: Date, category, qty, revenue}]
        let itemsLoaded = false;

        function prepOrders(list) {
            return (Array.isArray(list) ? list : [])
                .filter(o => up(o.orderStatus || o.status) !== 'CANCELLED')
                .map(o => ({ d: new Date(o.orderDate), amount: Number(o.totalAmount) || 0 }))
                .filter(o => !isNaN(o.d));
        }
        function prepItems(list) {
            return (Array.isArray(list) ? list : [])
                .map(i => ({
                    d: new Date(i.orderDate),
                    category: (String(i.category || 'Uncategorized').trim()) || 'Uncategorized',
                    qty: Number(i.quantity) || 0,
                    revenue: (Number(i.priceAtPurchase) || 0) * (Number(i.quantity) || 0)
                }))
                .filter(i => !isNaN(i.d));
        }

        function yearRange() {
            const ys = orders.map(o => o.d.getFullYear()).concat(items.map(i => i.d.getFullYear()));
            const min = ys.length ? Math.min(...ys) : NOW.getFullYear();
            const out = [];
            for (let y = NOW.getFullYear(); y >= Math.min(min, NOW.getFullYear()); y--) out.push(y);
            return out;
        }
        function fillYears(sel, keep) {
            const prev = keep ? sel.value : '';
            sel.innerHTML = yearRange().map(y => '<option value="' + y + '">' + y + '</option>').join('');
            sel.value = prev && Array.from(sel.options).some(o => o.value === prev) ? prev : String(NOW.getFullYear());
        }
        function fillMonths(sel) {
            sel.innerHTML = MONTHS_LONG.map((m, i) => '<option value="' + i + '">' + m + '</option>').join('');
            sel.value = String(NOW.getMonth());
        }

        // ------------------------------------------------------------------ Top metrics
        function renderMetrics() {
            const y = NOW.getFullYear(), m = NOW.getMonth();
            const inMonth = (d) => d.getFullYear() === y && d.getMonth() === m;
            const mo = orders.filter(o => inMonth(o.d));
            const revenue = mo.reduce((s, o) => s + o.amount, 0);
            const sold = items.filter(i => inMonth(i.d)).reduce((s, i) => s + i.qty, 0);
            $('metricRevenue').textContent = peso(revenue);
            $('metricSold').textContent = String(sold);
            $('metricAverage').textContent = peso(mo.length ? revenue / mo.length : 0);
            $('metricViews').textContent = '0';
        }

        // ------------------------------------------------------------------ Sales overview (same chart as the dashboard)
        let series = [];   // [{label, tip, revenue, orders}]

        function buildSeries(view, year, month) {
            let buckets = [], indexOf;
            if (view === 'daily') {
                const days = new Date(year, month + 1, 0).getDate();
                for (let d = 1; d <= days; d++) buckets.push({ label: String(d), tip: MONTHS[month] + ' ' + d + ', ' + year, revenue: 0, orders: 0 });
                indexOf = (dt) => (dt.getFullYear() === year && dt.getMonth() === month) ? dt.getDate() - 1 : -1;
            } else if (view === 'yearly') {
                const ys = yearRange().reverse();
                buckets = ys.map(y => ({ label: String(y), tip: String(y), revenue: 0, orders: 0 }));
                indexOf = (dt) => ys.indexOf(dt.getFullYear());
            } else {
                buckets = MONTHS.map(mn => ({ label: mn, tip: mn + ' ' + year, revenue: 0, orders: 0 }));
                indexOf = (dt) => dt.getFullYear() === year ? dt.getMonth() : -1;
            }
            orders.forEach(o => {
                const i = indexOf(o.d);
                if (i < 0 || !buckets[i]) return;
                buckets[i].revenue += o.amount;
                buckets[i].orders += 1;
            });
            return buckets;
        }

        function niceMax(v) {
            if (v <= 0) return 1000;
            const p = Math.pow(10, Math.floor(Math.log10(v)));
            const f = v / p;
            return (f <= 1 ? 1 : f <= 2 ? 2 : f <= 5 ? 5 : 10) * p;
        }

        function smoothPath(pts, baseY) {
            if (pts.length < 2) return '';
            let d = 'M' + pts[0][0] + ',' + pts[0][1];
            for (let i = 0; i < pts.length - 1; i++) {
                const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
                const t = 0.18;
                const c1x = p1[0] + (p2[0] - p0[0]) * t, c2x = p2[0] - (p3[0] - p1[0]) * t;
                const c1y = Math.min(baseY, p1[1] + (p2[1] - p0[1]) * t);
                const c2y = Math.min(baseY, p2[1] - (p3[1] - p1[1]) * t);
                d += ' C' + c1x + ',' + c1y + ' ' + c2x + ',' + c2y + ' ' + p2[0] + ',' + p2[1];
            }
            return d;
        }

        function renderChart() {
            const wrap = $('chartWrap'), svg = $('salesSvg'), tip = $('chartTip');
            const W = wrap.clientWidth, H = wrap.clientHeight;
            if (!W || !H || !series.length) return;
            const padL = 46, padR = 12, padT = 14, padB = 26;
            const iw = W - padL - padR, ih = H - padT - padB;
            const maxV = niceMax(Math.max(...series.map(m => m.revenue)));
            const hasData = series.some(m => m.revenue > 0);
            $('chartEmpty').style.display = hasData ? 'none' : 'flex';
            const x = (i) => padL + (series.length === 1 ? iw / 2 : (i * iw) / (series.length - 1));
            const y = (v) => padT + ih - (v / maxV) * ih;
            const baseY = padT + ih;
            const pts = series.map((m, i) => [Math.round(x(i) * 10) / 10, Math.round(y(m.revenue) * 10) / 10]);

            let g = '<defs><linearGradient id="gArea" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f2b73a" stop-opacity=".45"/><stop offset="1" stop-color="#f2b73a" stop-opacity="0"/></linearGradient></defs>';
            for (let k = 0; k <= 4; k++) {
                const v = (maxV / 4) * k, yy = y(v);
                g += '<line x1="' + padL + '" x2="' + (W - padR) + '" y1="' + yy + '" y2="' + yy + '" stroke="' + (k === 0 ? '#d8d0b6' : '#eee8d6') + '" stroke-dasharray="' + (k === 0 ? '0' : '4 4') + '"/>';
                g += '<text x="' + (padL - 8) + '" y="' + (yy + 4) + '" text-anchor="end" font-size="11" fill="#8b8570">' + (v >= 1000 ? (v / 1000) + 'k' : v) + '</text>';
            }
            // x labels: skip some when there are many points / little room
            const step = Math.max(1, Math.ceil(series.length / Math.max(2, Math.floor(iw / 44))));
            series.forEach((m, i) => {
                if (i % step === 0) g += '<text x="' + x(i) + '" y="' + (H - 6) + '" text-anchor="middle" font-size="11" fill="#8b8570">' + esc(m.label) + '</text>';
            });
            if (hasData) {
                if (pts.length > 1) {
                    const line = smoothPath(pts, baseY);
                    g += '<path d="' + line + ' L' + pts[pts.length - 1][0] + ',' + baseY + ' L' + pts[0][0] + ',' + baseY + ' Z" fill="url(#gArea)"/>';
                    g += '<path d="' + line + '" fill="none" stroke="#e3a21a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>';
                }
                const dotR = series.length > 20 ? 2.5 : 3.5;
                pts.forEach((p, i) => { if (series[i].revenue > 0) g += '<circle cx="' + p[0] + '" cy="' + p[1] + '" r="' + dotR + '" fill="#fff" stroke="#e3a21a" stroke-width="2"/>'; });
            }
            g += '<line id="guide" x1="0" x2="0" y1="' + padT + '" y2="' + baseY + '" stroke="#1d1d1d" stroke-opacity=".25" stroke-dasharray="3 3" style="display:none"/>';
            g += '<circle id="hoverDot" r="6" fill="#1d1d1d" stroke="#fbce60" stroke-width="3" style="display:none"/>';
            g += '<rect x="' + padL + '" y="' + padT + '" width="' + iw + '" height="' + ih + '" fill="transparent" id="hit"/>';
            svg.innerHTML = g;

            const guide = svg.querySelector('#guide'), dot = svg.querySelector('#hoverDot'), hit = svg.querySelector('#hit');
            const hide = () => { guide.style.display = 'none'; dot.style.display = 'none'; tip.style.opacity = 0; };
            hit.addEventListener('pointermove', (e) => {
                const r = svg.getBoundingClientRect();
                const px = e.clientX - r.left;
                let best = 0, bd = Infinity;
                pts.forEach((p, i) => { const dd = Math.abs(p[0] - px); if (dd < bd) { bd = dd; best = i; } });
                const m = series[best], p = pts[best];
                guide.setAttribute('x1', p[0]); guide.setAttribute('x2', p[0]); guide.style.display = '';
                dot.setAttribute('cx', p[0]); dot.setAttribute('cy', p[1]); dot.style.display = '';
                tip.innerHTML = '<b>' + esc(m.tip) + '</b><br>' + peso(m.revenue) + ' &middot; ' + m.orders + ' order' + (m.orders === 1 ? '' : 's');
                tip.style.left = Math.min(Math.max(p[0], 70), W - 70) + 'px';
                tip.style.top = Math.max(p[1] - 12, 40) + 'px';
                tip.style.opacity = 1;
            });
            hit.addEventListener('pointerleave', hide);
        }

        function refreshSales() {
            const view = $('salesView').value;
            const year = Number($('salesYear').value);
            const month = Number($('salesMonth').value);
            $('salesMonth').classList.toggle('is-hidden', view !== 'daily');
            $('salesYear').classList.toggle('is-hidden', view === 'yearly');

            series = buildSeries(view, year, month);
            const total = series.reduce((s, m) => s + m.revenue, 0);
            const count = series.reduce((s, m) => s + m.orders, 0);
            const sub = view === 'daily' ? 'Revenue per day · ' + MONTHS_LONG[month] + ' ' + year
                      : view === 'yearly' ? 'Revenue per year · all years'
                      : 'Revenue per month · ' + year;
            $('salesSub').textContent = sub;
            $('salesTotal').textContent = peso(total);
            $('salesNote').textContent = count + ' order' + (count === 1 ? '' : 's');
            renderChart();
        }

        // ------------------------------------------------------------------ Category revenue (filter + CSV)
        let catView = { rows: [], totalQty: 0, totalRev: 0, label: 'All time', slug: 'all-time' };

        function catFilter() {
            const period = $('catPeriod').value;
            const year = Number($('catYear').value);
            const month = Number($('catMonth').value);
            $('catYear').classList.toggle('is-hidden', period === 'all');
            $('catMonth').classList.toggle('is-hidden', period !== 'month');
            if (period === 'year') return { label: String(year), slug: String(year), test: (d) => d.getFullYear() === year };
            if (period === 'month') return {
                label: MONTHS_LONG[month] + ' ' + year,
                slug: year + '-' + String(month + 1).padStart(2, '0') + '-' + MONTHS_LONG[month].toLowerCase(),
                test: (d) => d.getFullYear() === year && d.getMonth() === month
            };
            return { label: 'All time', slug: 'all-time', test: () => true };
        }

        function renderCategoryTable() {
            const body = $('categoryRevenueBody');
            const f = catFilter();
            $('catChip').textContent = f.label;

            if (!itemsLoaded) {
                body.innerHTML = '<tr><td colspan="4" class="empty">Could not load category sales. Please refresh the page.</td></tr>';
                catView = { rows: [], totalQty: 0, totalRev: 0, label: f.label, slug: f.slug };
                return;
            }

            const map = new Map();
            items.filter(i => f.test(i.d)).forEach(i => {
                const e = map.get(i.category) || { count: 0, value: 0 };
                e.count += i.qty; e.value += i.revenue;
                map.set(i.category, e);
            });
            const rows = Array.from(map.entries()).map(([category, e]) => ({ category, count: e.count, value: e.value }))
                .sort((a, b) => b.value - a.value);
            const totalValue = rows.reduce((s, r) => s + r.value, 0);
            const totalCount = rows.reduce((s, r) => s + r.count, 0);
            rows.forEach(r => { r.percent = totalValue > 0 ? (r.value / totalValue) * 100 : 0; });
            catView = { rows, totalQty: totalCount, totalRev: totalValue, label: f.label, slug: f.slug };

            if (!rows.length) {
                body.innerHTML = '<tr><td colspan="4" class="empty">No category sales for ' + esc(f.label.toLowerCase() === 'all time' ? 'this store yet' : f.label) + '.</td></tr>';
                return;
            }
            body.innerHTML = rows.map(r => '<tr><td><strong>' + esc(r.category) + '</strong></td><td>' + r.count + '</td><td>' + peso(r.value) + '</td><td>' + r.percent.toFixed(1) + '%</td></tr>').join('')
                + '<tr class="row-total"><td>Total</td><td>' + totalCount + '</td><td>' + peso(totalValue) + '</td><td>100%</td></tr>';
        }

        function csvCell(v) {
            let t = String(v ?? '');
            if (/^[=+\-@\t\r]/.test(t)) t = "'" + t;          // stop spreadsheet formula injection
            return /[",\n\r]/.test(t) ? '"' + t.replace(/"/g, '""') + '"' : t;
        }

        function downloadCategoryCsv() {
            if (!itemsLoaded) { if (window.ukayToast) ukayToast('Category sales are not loaded yet.', {type:'error'}); return; }
            if (!catView.rows.length) { if (window.ukayToast) ukayToast('Nothing to download for ' + catView.label + '.', {type:'error'}); return; }
            const today = new Date();
            const stamp = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
            const lines = [
                ['Category Revenue Report'],
                ['Filter', catView.label],
                ['Generated', stamp],
                [],
                ['Category', 'Items Sold', 'Revenue Generated (PHP)', '% of Total Revenue']
            ];
            catView.rows.forEach(r => lines.push([r.category, r.count, r.value.toFixed(2), r.percent.toFixed(1) + '%']));
            lines.push(['Total', catView.totalQty, catView.totalRev.toFixed(2), '100%']);
            const csv = '\uFEFF' + lines.map(l => l.map(csvCell).join(',')).join('\r\n');

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'category-revenue_' + catView.slug + '.csv';
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            if (window.ukayToast) ukayToast('Downloaded category revenue for ' + catView.label + '.', {type:'success'});
        }

        // ------------------------------------------------------------------ Load
        async function loadAnalytics() {
            const [ordersRaw, itemsRaw] = await Promise.all([getJson('/api/admin/orders'), getJson('/api/admin/sales-items')]);
            orders = prepOrders(ordersRaw);
            itemsLoaded = Array.isArray(itemsRaw);
            items = prepItems(itemsRaw);

            fillYears($('salesYear'), false); fillMonths($('salesMonth'));
            fillYears($('catYear'), false);   fillMonths($('catMonth'));

            renderMetrics();
            refreshSales();
            renderCategoryTable();
        }

        ['salesView', 'salesYear', 'salesMonth'].forEach(id => $(id).addEventListener('change', refreshSales));
        ['catPeriod', 'catYear', 'catMonth'].forEach(id => $(id).addEventListener('change', renderCategoryTable));
        $('catCsv').addEventListener('click', downloadCategoryCsv);

        let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(renderChart, 80); });
        if (window.ResizeObserver) new ResizeObserver(() => { clearTimeout(rt); rt = setTimeout(renderChart, 80); }).observe($('chartWrap'));

        Promise.resolve(ensureAdminAccess()).then((allowed) => {
            if (allowed) loadAnalytics().catch((error) => console.error('Unable to load analytics:', error));
        });
    </script>

<?php admin_scripts(); ?>
</body>
</html>