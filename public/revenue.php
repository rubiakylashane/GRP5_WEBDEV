<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics & Revenue | Admin | Uky Uky</title>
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

        /* ---- Analytics glow-up: hero, KPI trends, donuts, rings, bars ---- */
        @keyframes an-up { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        @keyframes an-draw { to { stroke-dashoffset: 0; } }
        @keyframes an-fade { from { opacity: 0; } to { opacity: 1; } }
        .ukp-main > * { animation: an-up .5s ease both; }
        .ukp-main > *:nth-child(3) { animation-delay: .05s; } .ukp-main > *:nth-child(4) { animation-delay: .1s; }
        .ukp-main > *:nth-child(5) { animation-delay: .15s; } .ukp-main > *:nth-child(6) { animation-delay: .2s; }
        .ukp-main > *:nth-child(7) { animation-delay: .25s; } .ukp-main > *:nth-child(8) { animation-delay: .3s; }

        .an-hero { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: 24px; align-items: center; padding: 28px 32px; margin: 0 0 18px; border-radius: 18px; color: #fff; position: relative; overflow: hidden;
            background: radial-gradient(520px 260px at 95% -10%, rgba(251,206,96,.32), transparent 70%), radial-gradient(380px 220px at -5% 115%, rgba(244,122,85,.2), transparent 70%), linear-gradient(135deg, #262626, #121212);
            box-shadow: 0 14px 34px rgba(20,16,6,.28); }
        .an-eyebrow { font-size: 12px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: var(--gold); }
        .an-eyebrow i { margin-right: 6px; }
        .an-big { font-size: clamp(34px, 5vw, 52px); font-weight: 800; letter-spacing: -.02em; line-height: 1.1; margin: 8px 0 6px; }
        .an-hero-sub { color: rgba(255,255,255,.65); font-size: 13px; }
        .an-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }
        .an-chips span { display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 999px; background: rgba(255,255,255,.09); border: 1px solid rgba(255,255,255,.14); font-size: 12px; font-weight: 600; }
        .an-chips i { color: var(--gold); }
        .an-rings { display: flex; align-items: center; justify-content: center; gap: 22px; flex-wrap: wrap; }
        .an-rings svg { width: 168px; height: 168px; flex: none; }
        .rg { transition: stroke-dasharray 1.1s cubic-bezier(.2,.8,.2,1); }
        .an-ring-legend { list-style: none; margin: 0; padding: 0; display: grid; gap: 12px; min-width: 150px; }
        .an-ring-legend li { display: grid; grid-template-columns: 10px 1fr auto; gap: 10px; align-items: center; font-size: 13px; font-weight: 600; }
        .an-ring-legend i { width: 10px; height: 10px; border-radius: 50%; }
        .an-ring-legend small { display: block; font-size: 11px; font-weight: 500; color: rgba(255,255,255,.55); }
        .an-ring-legend b { font-size: 18px; font-weight: 800; }

        .stat-card.k { flex-wrap: wrap; position: relative; transition: transform .2s, box-shadow .2s; }
        .stat-card.k:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(58,46,25,.14); }
        .k-foot { flex: 1 0 100%; display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; margin-top: 2px; }
        .stat-trend { font-size: 11.5px; color: var(--muted); }
        .stat-trend .up, .stat-trend .down, .stat-trend .flat { font-weight: 800; }
        .stat-trend .up { color: #2f8f5b; } .stat-trend .down { color: #c0392b; } .stat-trend .flat { color: var(--muted); }
        .spark { width: 90px; height: 30px; flex: none; overflow: visible; }
        .sp-line { stroke-dasharray: 1; stroke-dashoffset: 1; animation: an-draw 1.1s ease .2s forwards; }

        .sales-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
        .seg { display: inline-flex; padding: 3px; border-radius: 999px; background: var(--hover, #f4f1e4); border: 1px solid var(--line); }
        .seg button { border: 0; background: transparent; padding: 6px 16px; border-radius: 999px; font: 700 12px inherit; font-family: inherit; color: var(--muted); cursor: pointer; transition: background .15s, color .15s; }
        .seg button.on { background: #1d1d1d; color: var(--gold); }
        .chart-wrap svg.anim .ln { stroke-dasharray: 1; stroke-dashoffset: 1; animation: an-draw 1.1s ease forwards; }
        .chart-wrap svg.anim .ar, .chart-wrap svg.anim .dt { animation: an-fade 1.2s ease both; }

        .an-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 18px; }
        .an-grid > .panel { margin: 0; }
        .an-pad { padding: 20px 22px; }
        .an-none { padding: 34px 10px; text-align: center; color: var(--muted); font-size: 13px; font-weight: 600; }
        .an-none i { display: block; font-size: 26px; margin-bottom: 8px; opacity: .45; }

        .cat-body { display: grid; grid-template-columns: minmax(280px, 360px) minmax(0, 1fr); }
        .cat-body > .dn { padding: 22px; border-right: 1px solid var(--line); }
        .ukp-main .panel .cat-body table { min-width: 0; }
        .pct { display: flex; align-items: center; gap: 10px; min-width: 120px; }
        .pct i { display: block; height: 7px; border-radius: 99px; background: linear-gradient(90deg, #fbce60, #e3a21a); flex: none; max-width: 90px; }
        .pct span { font-weight: 700; font-size: 12.5px; }

        .dn { display: flex; flex-direction: column; align-items: center; gap: 18px; }
        .dn-chart { position: relative; width: 190px; height: 190px; flex: none; }
        .dn-chart svg { width: 100%; height: 100%; display: block; }
        .dn-arc { transition: stroke-dasharray .9s cubic-bezier(.2,.8,.2,1), opacity .2s, stroke-width .2s; cursor: pointer; }
        .dn-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; pointer-events: none; padding: 0 44px; }
        .dn-center b { font-size: 19px; font-weight: 800; line-height: 1.15; overflow-wrap: anywhere; }
        .dn-center span { font-size: 11px; font-weight: 600; color: var(--muted); margin-top: 3px; }
        .dn.hv .dn-arc:not(.on) { opacity: .3; } .dn-arc.on { stroke-width: 31; }
        .dn-legend { list-style: none; margin: 0; padding: 0; width: 100%; display: grid; gap: 4px; }
        .dn-legend li { display: grid; grid-template-columns: 10px 1fr auto auto; gap: 10px; align-items: center; padding: 6px 10px; border-radius: 9px; font-size: 13px; font-weight: 600; cursor: default; transition: background .15s, opacity .15s; }
        .dn-legend li i { width: 10px; height: 10px; border-radius: 3px; }
        .dn-legend li em { font-style: normal; font-weight: 800; }
        .dn-legend li small { min-width: 44px; text-align: right; }
        .dn.hv .dn-legend li:not(.on) { opacity: .45; } .dn-legend li.on { background: var(--gold-soft); }

        .tp-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 16px; }
        .tp-list li { display: grid; grid-template-columns: 30px minmax(0, 1fr) auto; gap: 14px; align-items: center; }
        .tp-rank { width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center; font-weight: 800; font-size: 13px; background: var(--hover, #f4f1e4); color: var(--muted); }
        .tp-rank.r1 { background: #1d1d1d; color: var(--gold); } .tp-rank.r2 { background: var(--gold); color: #1d1d1d; } .tp-rank.r3 { background: var(--gold-soft); color: #7a5a00; }
        .tp-name { font-size: 13.5px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 6px; }
        .tp-bar { height: 8px; border-radius: 99px; background: #f4f1e4; overflow: hidden; }
        .tp-bar i { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #fbce60, #e3a21a); transition: width 1s cubic-bezier(.2,.8,.2,1); }
        .tp-val { text-align: right; } .tp-val b { display: block; font-size: 14px; font-weight: 800; } .tp-val small { font-size: 11px; }

        .wk { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; align-items: end; }
        .wk-col { display: flex; flex-direction: column; align-items: center; gap: 6px; }
        .wk-n { font-size: 12px; font-weight: 800; }
        .wk-track { width: 100%; height: 170px; display: flex; align-items: flex-end; border-radius: 10px; background: #f8f5ea; overflow: hidden; }
        .wk-track i { display: block; width: 100%; height: 0; border-radius: 10px 10px 0 0; background: linear-gradient(180deg, #f6d88a, #e3a21a); transition: height .9s cubic-bezier(.2,.8,.2,1), filter .15s; }
        .wk-col:hover .wk-track i { filter: brightness(.92); }
        .wk-col.top .wk-track i { background: linear-gradient(180deg, #333, #121212); }
        .wk-l { font-size: 11.5px; font-weight: 700; color: var(--muted); }
        .wk-col.top .wk-l { color: #000; }

        @media (max-width: 1020px) { .cat-body { grid-template-columns: 1fr; } .cat-body > .dn { border-right: 0; border-bottom: 1px solid var(--line); } }
        @media (max-width: 1020px) { .an-grid, .an-hero { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .an-hero { padding: 22px 18px; } .an-rings svg { width: 140px; height: 140px; } .wk-track { height: 130px; } .wk { gap: 6px; } }
        @media (prefers-reduced-motion: reduce) { .ukp-main > *, .sp-line, .chart-wrap svg.anim * { animation: none !important; } .sp-line { stroke-dashoffset: 0; } .rg, .dn-arc, .tp-bar i, .wk-track i { transition: none; } }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell">

    <?php admin_open('analytics'); ?>
        <h1>Analytics</h1>
        <p>Revenue, sales and category performance at a glance. Revenue counts delivered orders only.</p>

        <section class="an-hero" aria-label="Revenue summary">
            <div>
                <div class="an-eyebrow"><i class="fa-solid fa-sack-dollar" aria-hidden="true"></i>All-time revenue</div>
                <div class="an-big" id="heroRevenue">&#8369;0</div>
                <div class="an-hero-sub" id="heroSub">Loading your numbers...</div>
                <div class="an-chips" id="heroChips"></div>
            </div>
            <div class="an-rings">
                <svg viewBox="0 0 160 160" id="ringSvg" role="img" aria-label="Order performance rings"></svg>
                <ul class="an-ring-legend" id="ringLegend"></ul>
            </div>
        </section>

        <div class="summary cols-4" aria-label="Key metrics">
            <div class="stat-card k"><div class="stat-icon"><i class="fa-solid fa-peso-sign" aria-hidden="true"></i></div><div><div class="stat-label">Revenue this month</div><div class="stat-value" id="metricRevenue">&#8369;0</div></div><div class="k-foot"><span class="stat-trend" id="trRevenue"></span><svg class="spark" id="spRevenue" viewBox="0 0 90 30" aria-hidden="true"></svg></div></div>
            <div class="stat-card k"><div class="stat-icon available"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></div><div><div class="stat-label">Items sold this month</div><div class="stat-value" id="metricSold">0</div></div><div class="k-foot"><span class="stat-trend" id="trSold"></span><svg class="spark" id="spSold" viewBox="0 0 90 30" aria-hidden="true"></svg></div></div>
            <div class="stat-card k"><div class="stat-icon draft"><i class="fa-solid fa-tag" aria-hidden="true"></i></div><div><div class="stat-label">Average order value</div><div class="stat-value" id="metricAverage">&#8369;0</div></div><div class="k-foot"><span class="stat-trend" id="trAverage"></span><svg class="spark" id="spAverage" viewBox="0 0 90 30" aria-hidden="true"></svg></div></div>
            <div class="stat-card k"><div class="stat-icon sold"><i class="fa-solid fa-receipt" aria-hidden="true"></i></div><div><div class="stat-label">Orders this month</div><div class="stat-value" id="metricOrders">0</div></div><div class="k-foot"><span class="stat-trend" id="trOrders"></span><svg class="spark" id="spOrders" viewBox="0 0 90 30" aria-hidden="true"></svg></div></div>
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
                <div class="sales-top">
                    <div>
                        <div class="sec-sub" id="salesSub">Revenue per month</div>
                        <div class="sales-total"><span id="salesTotal">&#8369;0</span><small id="salesNote"></small></div>
                    </div>
                    <div class="seg" role="group" aria-label="Chart metric" id="metricSeg"><button type="button" class="on" data-m="revenue">Revenue</button><button type="button" data-m="orders">Orders</button></div>
                </div>
                <div class="chart-wrap" id="chartWrap">
                    <svg id="salesSvg" role="img" aria-label="Sales chart"></svg>
                    <div class="chart-empty" id="chartEmpty">No sales for this period.</div>
                    <div class="chart-tip" id="chartTip"></div>
                </div>
            </div>
        </section>

        <section class="panel" style="margin-bottom: 18px;">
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
            <div class="cat-body">
                <div class="dn" id="catDonut"></div>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Category</th><th>Items Sold</th><th>Revenue Generated</th><th>% of Total Revenue</th></tr></thead>
                        <tbody id="categoryRevenueBody"><tr><td colspan="4" class="empty">Loading...</td></tr></tbody>
                    </table>
                </div>
            </div>
            <div class="cat-note">Category revenue counts item prices only (shipping fees are not included) and counts delivered orders only. The CSV contains exactly what the selected filter shows.</div>
        </section>

        <div class="an-grid">
            <section class="panel">
                <div class="panel-head"><strong>Top Selling Products <span class="filter-chip" id="tpChip">All time</span></strong></div>
                <div class="an-pad" id="topProducts"><div class="an-none">Loading...</div></div>
                <div class="cat-note" style="padding-top:0">Follows the Category Revenue filter above. Ranked by revenue.</div>
            </section>
            <section class="panel">
                <div class="panel-head"><strong>Orders by Weekday</strong><span class="count" id="wkNote"></span></div>
                <div class="an-pad" id="weekdayChart"><div class="an-none">Loading...</div></div>
            </section>
        </div>

        <div class="an-grid">
            <section class="panel">
                <div class="panel-head"><strong>Order Status Mix</strong><span class="count">All orders</span></div>
                <div class="an-pad dn" id="statusDonut"></div>
            </section>
            <section class="panel">
                <div class="panel-head"><strong>Payment Methods</strong><span class="count">Excludes cancelled</span></div>
                <div class="an-pad dn" id="payDonut"></div>
            </section>
        </div>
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

        // Long lists come in chunks; keep asking until a short chunk arrives so nothing is cut off.
        async function getAll(url, size) {
            const rows = [];
            for (let offset = 0; ; offset += size) {
                const part = await getJson(url + '?limit=' + size + '&offset=' + offset);
                if (!Array.isArray(part)) return null;
                rows.push(...part);
                if (part.length < size) break;
            }
            return rows;
        }

        // ------------------------------------------------------------------ Data
        const NOW = new Date();
        let orders = [];   // paid / active orders  [{d: Date, amount}]
        let items = [];    // sold line items       [{d: Date, category, qty, revenue}]
        let itemsLoaded = false;

        function prepOrders(list) {
            return (Array.isArray(list) ? list : [])
                .filter(o => up(o.orderStatus || o.status) === 'DELIVERED')   // revenue = delivered orders only
                .map(o => ({ d: new Date(o.orderDate), amount: Number(o.totalAmount) || 0 }))
                .filter(o => !isNaN(o.d));
        }
        function prepItems(list) {
            return (Array.isArray(list) ? list : [])
                .map(i => ({
                    d: new Date(i.orderDate),
                    category: (String(i.category || 'Uncategorized').trim()) || 'Uncategorized',
                    name: String(i.productName || '').trim(),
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

        // ------------------------------------------------------------------ Helpers for the visuals
        const PALETTE = ['#fbce60', '#1d1d1d', '#e3a21a', '#f47a55', '#8fa37a', '#b9852b', '#c9c2a6'];
        const STATUS_COLORS = { PENDING: '#e6d9a8', PACKED: '#b9852b', SHIPPED: '#fbce60', DELIVERED: '#1d1d1d', CANCELLED: '#f47a55' };
        const REDUCED = !!(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches);
        const cap = (s) => String(s).charAt(0).toUpperCase() + String(s).slice(1).toLowerCase();
        const raf2 = (fn) => requestAnimationFrame(() => requestAnimationFrame(fn));
        let allOrders = [];       // every order, any status [{d, status, method, voucher}]
        let salesMetric = 'revenue';
        let animateChart = true;

        function prepAll(list) {
            return (Array.isArray(list) ? list : []).map(o => ({
                d: new Date(o.orderDate), status: up(o.orderStatus || o.status),
                method: String(o.paymentMethod || 'Other').trim() || 'Other', voucher: !!o.voucherCode
            })).filter(o => !isNaN(o.d));
        }

        function countTo(el, to, fmt) {
            if (REDUCED || !to) { el.textContent = fmt(to); return; }
            const t0 = performance.now(), dur = 900;
            const step = (t) => {
                const p = Math.min(1, (t - t0) / dur);
                el.textContent = fmt(to * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step); else el.textContent = fmt(to);
            };
            requestAnimationFrame(step);
        }

        // ------------------------------------------------------------------ Top metrics (+ trend vs last month, 6-month sparkline)
        function monthStats() {
            const out = [];
            for (let k = 5; k >= 0; k--) {
                const ref = new Date(NOW.getFullYear(), NOW.getMonth() - k, 1);
                const inM = (d) => d.getFullYear() === ref.getFullYear() && d.getMonth() === ref.getMonth();
                const mo = orders.filter(o => inM(o.d));
                const revenue = mo.reduce((s, o) => s + o.amount, 0);
                out.push({ revenue, orders: mo.length, sold: items.filter(i => inM(i.d)).reduce((s, i) => s + i.qty, 0), aov: mo.length ? revenue / mo.length : 0 });
            }
            return out;
        }

        function spark(id, arr) {
            const W = 90, H = 30, max = Math.max(...arr, 1);
            const pts = arr.map((v, i) => [+(i * W / (arr.length - 1)).toFixed(1), +(H - 3 - (v / max) * (H - 8)).toFixed(1)]);
            const line = smoothPath(pts, H), last = pts[pts.length - 1];
            $(id).innerHTML = '<defs><linearGradient id="' + id + 'G" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f2b73a" stop-opacity=".4"/><stop offset="1" stop-color="#f2b73a" stop-opacity="0"/></linearGradient></defs>'
                + '<path d="' + line + ' L' + W + ',' + H + ' L0,' + H + 'Z" fill="url(#' + id + 'G)"/>'
                + '<path class="sp-line" pathLength="1" d="' + line + '" fill="none" stroke="#e3a21a" stroke-width="2" stroke-linecap="round"/>'
                + '<circle cx="' + last[0] + '" cy="' + last[1] + '" r="2.8" fill="#1d1d1d"/>';
        }

        function trend(id, cur, prev) {
            const el = $(id);
            if (!prev && !cur) { el.innerHTML = '<span class="flat">No data yet</span>'; return; }
            if (!prev) { el.innerHTML = '<span class="up"><i class="fa-solid fa-caret-up"></i> New</span> this month'; return; }
            const p = (cur - prev) / prev * 100, cls = p > 0.05 ? 'up' : p < -0.05 ? 'down' : 'flat';
            el.innerHTML = '<span class="' + cls + '"><i class="fa-solid fa-caret-' + (p < 0 ? 'down' : 'up') + '"></i> ' + Math.abs(p).toFixed(1) + '%</span> vs last month';
        }

        function renderMetrics() {
            const s = monthStats(), c = s[s.length - 1], p = s[s.length - 2], whole = (v) => String(Math.round(v));
            countTo($('metricRevenue'), c.revenue, peso); countTo($('metricSold'), c.sold, whole);
            countTo($('metricAverage'), c.aov, peso);     countTo($('metricOrders'), c.orders, whole);
            trend('trRevenue', c.revenue, p.revenue); trend('trSold', c.sold, p.sold);
            trend('trAverage', c.aov, p.aov);         trend('trOrders', c.orders, p.orders);
            spark('spRevenue', s.map(x => x.revenue)); spark('spSold', s.map(x => x.sold));
            spark('spAverage', s.map(x => x.aov));     spark('spOrders', s.map(x => x.orders));
        }

        // ------------------------------------------------------------------ Hero + progress rings
        function rings(list) {
            const R = [68, 54, 40];
            $('ringSvg').innerHTML = list.map((r, i) => '<circle cx="80" cy="80" r="' + R[i] + '" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="11"/>'
                + '<circle class="rg" data-p="' + r.pct + '" cx="80" cy="80" r="' + R[i] + '" fill="none" stroke="' + r.color + '" stroke-width="11" stroke-linecap="round" pathLength="100" stroke-dasharray="0 100" stroke-opacity="0" transform="rotate(-90 80 80)"/>').join('');
            $('ringLegend').innerHTML = list.map(r => '<li><i style="background:' + r.color + '"></i><span>' + esc(r.label) + '<small>' + esc(r.sub) + '</small></span><b>' + Math.round(r.pct) + '%</b></li>').join('');
            raf2(() => $('ringSvg').querySelectorAll('.rg').forEach(c => {
                const p = Number(c.dataset.p);
                c.style.strokeDasharray = Math.min(100, p) + ' 100'; c.style.strokeOpacity = p > 0 ? 1 : 0;
            }));
        }

        function renderHero() {
            const total = orders.reduce((s, o) => s + o.amount, 0), n = orders.length;
            countTo($('heroRevenue'), total, peso);
            const chips = [];
            if (n) {
                const first = new Date(Math.min(...orders.map(o => o.d)));
                $('heroSub').textContent = 'From ' + n + ' delivered order' + (n === 1 ? '' : 's') + ' since ' + MONTHS[first.getMonth()] + ' ' + first.getFullYear();
                const byMonth = new Map();
                orders.forEach(o => { const k = o.d.getFullYear() * 12 + o.d.getMonth(); byMonth.set(k, (byMonth.get(k) || 0) + o.amount); });
                const [bk, bv] = Array.from(byMonth.entries()).sort((a, b) => b[1] - a[1])[0];
                chips.push('<span><i class="fa-solid fa-crown"></i>Best month: ' + MONTHS[bk % 12] + ' ' + Math.floor(bk / 12) + ' &middot; ' + peso(bv) + '</span>');
                chips.push('<span><i class="fa-solid fa-receipt"></i>Avg ' + peso(total / n) + ' / order</span>');
            } else {
                $('heroSub').textContent = 'No delivered orders yet. Revenue appears here once orders are delivered.';
            }
            if (itemsLoaded) chips.push('<span><i class="fa-solid fa-bag-shopping"></i>' + items.reduce((s, i) => s + i.qty, 0) + ' items sold</span>');
            $('heroChips').innerHTML = chips.join('');

            const t = allOrders.length || 1, pc = (k) => k / t * 100;
            const del = allOrders.filter(o => o.status === 'DELIVERED').length, can = allOrders.filter(o => o.status === 'CANCELLED').length, vou = allOrders.filter(o => o.voucher).length;
            rings([
                { label: 'Delivered', sub: del + ' of ' + allOrders.length + ' orders', pct: pc(del), color: '#fbce60' },
                { label: 'Voucher used', sub: vou + ' order' + (vou === 1 ? '' : 's'), pct: pc(vou), color: '#ffffff' },
                { label: 'Cancelled', sub: can + ' order' + (can === 1 ? '' : 's'), pct: pc(can), color: '#f47a55' }
            ]);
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
            const isRev = salesMetric === 'revenue', val = (m) => m[salesMetric];
            const padL = isRev ? 46 : 34, padR = 14, padT = 26, padB = 26;
            const iw = W - padL - padR, ih = H - padT - padB;
            const peak = Math.max(...series.map(val));
            const maxV = isRev ? niceMax(peak) : Math.max(4, Math.ceil(peak / 4) * 4);
            const hasData = peak > 0;
            $('chartEmpty').style.display = hasData ? 'none' : 'flex';
            const x = (i) => padL + (series.length === 1 ? iw / 2 : (i * iw) / (series.length - 1));
            const y = (v) => padT + ih - (v / maxV) * ih;
            const baseY = padT + ih;
            const pts = series.map((m, i) => [Math.round(x(i) * 10) / 10, Math.round(y(val(m)) * 10) / 10]);
            svg.setAttribute('class', animateChart ? 'anim' : '');
            animateChart = false;

            let g = '<defs><linearGradient id="gArea" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f2b73a" stop-opacity=".45"/><stop offset="1" stop-color="#f2b73a" stop-opacity="0"/></linearGradient></defs>';
            for (let k = 0; k <= 4; k++) {
                const v = (maxV / 4) * k, yy = y(v);
                g += '<line x1="' + padL + '" x2="' + (W - padR) + '" y1="' + yy + '" y2="' + yy + '" stroke="' + (k === 0 ? '#d8d0b6' : '#eee8d6') + '" stroke-dasharray="' + (k === 0 ? '0' : '4 4') + '"/>';
                g += '<text x="' + (padL - 8) + '" y="' + (yy + 4) + '" text-anchor="end" font-size="11" fill="#8b8570">' + (isRev && v >= 1000 ? (v / 1000) + 'k' : v) + '</text>';
            }
            const step = Math.max(1, Math.ceil(series.length / Math.max(2, Math.floor(iw / 44))));
            series.forEach((m, i) => {
                if (i % step === 0) g += '<text x="' + x(i) + '" y="' + (H - 6) + '" text-anchor="middle" font-size="11" fill="#8b8570">' + esc(m.label) + '</text>';
            });
            if (hasData) {
                if (pts.length > 1) {
                    const line = smoothPath(pts, baseY);
                    g += '<path class="ar" d="' + line + ' L' + pts[pts.length - 1][0] + ',' + baseY + ' L' + pts[0][0] + ',' + baseY + ' Z" fill="url(#gArea)"/>';
                    g += '<path class="ln" pathLength="1" d="' + line + '" fill="none" stroke="#e3a21a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>';
                }
                const dotR = series.length > 20 ? 2.5 : 3.5;
                pts.forEach((p, i) => { if (val(series[i]) > 0) g += '<circle class="dt" cx="' + p[0] + '" cy="' + p[1] + '" r="' + dotR + '" fill="#fff" stroke="#e3a21a" stroke-width="2"/>'; });
                // peak badge
                const pi = series.findIndex(m => val(m) === peak), txt = 'Peak ' + (isRev ? peso(peak) : peak), bw = txt.length * 6.4 + 18;
                const bx = Math.min(Math.max(pts[pi][0] - bw / 2, padL), W - padR - bw), by = Math.max(pts[pi][1] - 34, 2);
                g += '<g class="dt"><rect x="' + bx + '" y="' + by + '" width="' + bw + '" height="21" rx="10.5" fill="#1d1d1d"/><text x="' + (bx + bw / 2) + '" y="' + (by + 14.5) + '" text-anchor="middle" font-size="11" font-weight="700" fill="#fbce60">' + esc(txt) + '</text></g>';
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
            $('salesSub').textContent = salesMetric === 'orders' ? sub.replace('Revenue', 'Orders') : sub;
            $('salesTotal').textContent = peso(total);
            $('salesNote').textContent = count + ' order' + (count === 1 ? '' : 's');
            animateChart = true;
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
                renderCatExtras(f);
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
                renderCatExtras(f);
                return;
            }
            body.innerHTML = rows.map(r => '<tr><td><strong>' + esc(r.category) + '</strong></td><td>' + r.count + '</td><td>' + peso(r.value) + '</td><td><div class="pct"><i style="width:' + Math.max(2, r.percent * .9).toFixed(1) + 'px"></i><span>' + r.percent.toFixed(1) + '%</span></div></td></tr>').join('')
                + '<tr class="row-total"><td>Total</td><td>' + totalCount + '</td><td>' + peso(totalValue) + '</td><td>100%</td></tr>';
            renderCatExtras(f);
        }

        // ------------------------------------------------------------------ Donut (category share, order status, payment methods)
        function donut(id, segs, o) {
            const root = $(id), fmt = o.fmt || ((v) => String(v)), total = segs.reduce((s, x) => s + x.value, 0);
            root.classList.remove('hv');
            if (!total) { root.innerHTML = '<div class="an-none"><i class="fa-regular fa-chart-bar"></i>' + esc(o.empty || 'No data yet.') + '</div>'; return; }
            let acc = 0;
            const arcs = segs.map((s, i) => {
                const len = s.value / total * 100, gap = segs.length > 1 ? Math.min(.8, len / 3) : 0;
                const c = '<circle class="dn-arc" data-i="' + i + '" data-len="' + (len - gap) + '" cx="90" cy="90" r="66" fill="none" stroke="' + s.color + '" stroke-width="26" pathLength="100" stroke-dasharray="0 100" stroke-dashoffset="' + (-acc) + '" transform="rotate(-90 90 90)"/>';
                acc += len; return c;
            }).join('');
            root.innerHTML = '<div class="dn-chart"><svg viewBox="0 0 180 180" role="img" aria-label="' + esc(o.label || 'Donut chart') + '"><circle cx="90" cy="90" r="66" fill="none" stroke="#f4f1e4" stroke-width="26"/>' + arcs + '</svg><div class="dn-center"><b></b><span></span></div></div>'
                + '<ul class="dn-legend">' + segs.map((s, i) => '<li data-i="' + i + '"><i style="background:' + s.color + '"></i><span>' + esc(s.label) + '</span><em>' + esc(fmt(s.value)) + '</em><small>' + (s.value / total * 100).toFixed(1) + '%</small></li>').join('') + '</ul>';
            const cb = root.querySelector('.dn-center b'), cs = root.querySelector('.dn-center span');
            const reset = () => { root.classList.remove('hv'); root.querySelectorAll('.on').forEach(e => e.classList.remove('on')); cb.textContent = o.centerVal; cs.textContent = o.centerLbl; };
            const hover = (i) => { reset(); root.classList.add('hv'); root.querySelectorAll('[data-i="' + i + '"]').forEach(e => e.classList.add('on')); cb.textContent = (segs[i].value / total * 100).toFixed(1) + '%'; cs.textContent = segs[i].label; };
            root.querySelectorAll('[data-i]').forEach(e => { e.addEventListener('pointerenter', () => hover(e.dataset.i)); e.addEventListener('pointerleave', reset); });
            reset();
            raf2(() => root.querySelectorAll('.dn-arc').forEach(c => { const l = Number(c.dataset.len); c.style.strokeDasharray = l + ' ' + (100 - l); }));
        }

        function renderCatExtras(f) {
            const rows = catView.rows;
            const segs = rows.slice(0, 6).map((r, i) => ({ label: r.category, value: r.value, color: PALETTE[i] }));
            if (rows.length > 6) segs.push({ label: 'Others', value: rows.slice(6).reduce((s, r) => s + r.value, 0), color: PALETTE[6] });
            donut('catDonut', segs, { fmt: peso, centerVal: peso(catView.totalRev), centerLbl: 'Total revenue', label: 'Revenue share by category', empty: itemsLoaded ? 'No category sales for this period.' : 'Could not load category sales.' });
            renderTopProducts(f);
        }

        function renderTopProducts(f) {
            const box = $('topProducts');
            $('tpChip').textContent = f.label;
            const none = (t) => { box.innerHTML = '<div class="an-none"><i class="fa-regular fa-star"></i>' + t + '</div>'; };
            if (!itemsLoaded) { none('Could not load product sales.'); return; }
            const m = new Map();
            items.filter(i => i.name && f.test(i.d)).forEach(i => { const e = m.get(i.name) || { qty: 0, rev: 0 }; e.qty += i.qty; e.rev += i.revenue; m.set(i.name, e); });
            const top = Array.from(m.entries()).map(([name, e]) => ({ name, qty: e.qty, rev: e.rev })).sort((a, b) => b.rev - a.rev || b.qty - a.qty).slice(0, 5);
            if (!top.length) { none('No product sales for this period.'); return; }
            const max = top[0].rev || 1;
            box.innerHTML = '<ol class="tp-list">' + top.map((p, i) => '<li><span class="tp-rank r' + (i + 1) + '">' + (i + 1) + '</span><div><div class="tp-name" title="' + esc(p.name) + '">' + esc(p.name) + '</div><div class="tp-bar"><i data-w="' + (p.rev / max * 100) + '" style="width:0"></i></div></div><div class="tp-val"><b>' + peso(p.rev) + '</b><small>' + p.qty + ' sold</small></div></li>').join('') + '</ol>';
            raf2(() => box.querySelectorAll('.tp-bar i').forEach(b => { b.style.width = b.dataset.w + '%'; }));
        }

        function renderWeekday() {
            const box = $('weekdayChart'), cnt = [0, 0, 0, 0, 0, 0, 0], rev = [0, 0, 0, 0, 0, 0, 0];
            const short = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'], full = ['Sundays', 'Mondays', 'Tuesdays', 'Wednesdays', 'Thursdays', 'Fridays', 'Saturdays'];
            orders.forEach(o => { const k = o.d.getDay(); cnt[k]++; rev[k] += o.amount; });
            const max = Math.max(...cnt), top = cnt.indexOf(max);
            if (!max) { box.innerHTML = '<div class="an-none"><i class="fa-regular fa-calendar"></i>No delivered orders yet.</div>'; $('wkNote').textContent = ''; return; }
            $('wkNote').textContent = 'Busiest: ' + full[top];
            box.innerHTML = '<div class="wk">' + [1, 2, 3, 4, 5, 6, 0].map(k => '<div class="wk-col' + (k === top ? ' top' : '') + '" title="' + short[k] + ': ' + cnt[k] + ' order' + (cnt[k] === 1 ? '' : 's') + ' &middot; ' + peso(rev[k]) + '"><span class="wk-n">' + cnt[k] + '</span><div class="wk-track"><i data-h="' + (cnt[k] / max * 100) + '"></i></div><span class="wk-l">' + short[k] + '</span></div>').join('') + '</div>';
            raf2(() => box.querySelectorAll('.wk-track i').forEach(b => { b.style.height = b.dataset.h + '%'; }));
        }

        function renderMix() {
            const cnt = {}, order = ['PENDING', 'PACKED', 'SHIPPED', 'DELIVERED', 'CANCELLED'];
            allOrders.forEach(o => { cnt[o.status] = (cnt[o.status] || 0) + 1; });
            const segs = order.filter(s => cnt[s]).map(s => ({ label: cap(s), value: cnt[s], color: STATUS_COLORS[s] }));
            Object.keys(cnt).filter(s => order.indexOf(s) < 0).forEach(s => segs.push({ label: cap(s), value: cnt[s], color: '#c9c2a6' }));
            donut('statusDonut', segs, { centerVal: String(allOrders.length), centerLbl: 'Total orders', label: 'Orders by status', empty: 'No orders yet.' });
            const pm = {};
            allOrders.filter(o => o.status !== 'CANCELLED').forEach(o => { pm[o.method] = (pm[o.method] || 0) + 1; });
            const ps = Object.entries(pm).sort((a, b) => b[1] - a[1]).map(([k, v], i) => ({ label: k, value: v, color: PALETTE[i % PALETTE.length] }));
            donut('payDonut', ps, { centerVal: String(ps.reduce((s, p) => s + p.value, 0)), centerLbl: 'Orders (not cancelled)', label: 'Orders by payment method', empty: 'No orders yet.' });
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
            const [ordersRaw, itemsRaw] = await Promise.all([getAll('/api/admin/orders', 500), getAll('/api/admin/sales-items', 5000)]);
            orders = prepOrders(ordersRaw);
            allOrders = prepAll(ordersRaw);
            itemsLoaded = Array.isArray(itemsRaw);
            items = prepItems(itemsRaw);

            fillYears($('salesYear'), false); fillMonths($('salesMonth'));
            fillYears($('catYear'), false);   fillMonths($('catMonth'));

            renderMetrics();
            renderHero();
            refreshSales();
            renderCategoryTable();
            renderWeekday();
            renderMix();
        }

        ['salesView', 'salesYear', 'salesMonth'].forEach(id => $(id).addEventListener('change', refreshSales));
        ['catPeriod', 'catYear', 'catMonth'].forEach(id => $(id).addEventListener('change', renderCategoryTable));
        $('catCsv').addEventListener('click', downloadCategoryCsv);
        $('metricSeg').addEventListener('click', (e) => {
            const b = e.target.closest('button[data-m]');
            if (!b || b.dataset.m === salesMetric) return;
            salesMetric = b.dataset.m;
            $('metricSeg').querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b));
            animateChart = true;
            refreshSales();
        });

        let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(renderChart, 80); });
        if (window.ResizeObserver) new ResizeObserver(() => { clearTimeout(rt); rt = setTimeout(renderChart, 80); }).observe($('chartWrap'));

        Promise.resolve(ensureAdminAccess()).then((allowed) => {
            if (allowed) loadAnalytics().catch((error) => console.error('Unable to load analytics:', error));
        });
    </script>

<?php admin_scripts(); ?>
</body>
</html>