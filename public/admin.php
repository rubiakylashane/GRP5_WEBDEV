<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin | Ukay Ukay</title>
    <style>
        /* ---- Dashboard ---- */
        .dash { display: flex; flex-direction: column; gap: 18px; }

        /* Shared look for the clickable boxes */
        .dash .box { background: #fff; border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 6px 18px rgba(58,46,25,.06); }
        a.box { color: inherit; text-decoration: none; }
        a.box { transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease; }
        a.box:hover, a.box:focus-visible { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(58,46,25,.14); border-color: #f2b73a; outline: none; }
        a.box:hover .go-arrow, a.box:focus-visible .go-arrow { transform: translateX(3px); color: #000; }
        /* Top number boxes are links (same hover as the other dashboard boxes) */
        a.stat-link { color: inherit; text-decoration: none; transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease; }
        a.stat-link:hover, a.stat-link:focus-visible { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(58,46,25,.14); border-color: #f2b73a; outline: none; }
        .go-arrow { margin-left: auto; color: #b3ab95; transition: transform .15s, color .15s; font-size: 14px; }

        /* Sales overview */
        .sales { flex: none; display: grid; grid-template-columns: minmax(0, 2.2fr) minmax(240px, 1fr); gap: 0; padding: 0; overflow: hidden; }
        .sales-main { padding: 26px 28px 20px; display: flex; flex-direction: column; min-width: 0; }
        .sales-side { padding: 26px 28px; border-left: 1px solid var(--ad-line); background: #fffdf6; display: flex; flex-direction: column; min-width: 0; }
        .sec-head { display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }
        .sec-head h2 { margin: 0; font-size: 13px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .sec-sub { color: var(--ad-muted); font-size: 12.5px; margin-bottom: 10px; }
        .sales-total { font-size: 30px; font-weight: 800; letter-spacing: -.01em; }
        .sales-total small { font-size: 12px; font-weight: 600; color: var(--ad-muted); letter-spacing: 0; margin-left: 6px; }
        .chart-wrap { position: relative; flex: none; height: 300px; margin-top: 14px; }
        .chart-wrap svg { position: absolute; inset: 0; width: 100%; height: 100%; display: block; overflow: visible; }
        .chart-tip { position: absolute; pointer-events: none; transform: translate(-50%, -100%); background: #1d1d1d; color: #fff; padding: 8px 11px; border-radius: 9px; font-size: 12px; line-height: 1.4; white-space: nowrap; opacity: 0; transition: opacity .12s; z-index: 5; box-shadow: 0 8px 20px rgba(0,0,0,.25); }
        .chart-tip b { color: #fbce60; }
        .chart-empty { position: absolute; inset: 0; display: none; align-items: center; justify-content: center; color: #8b8570; font-size: 13px; font-weight: 600; pointer-events: none; }
        .cat-list { display: flex; flex-direction: column; gap: 18px; margin-top: 12px; }
        .cat-row .top { display: flex; justify-content: space-between; gap: 8px; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
        .cat-row .top span:last-child { color: var(--ad-muted); font-weight: 600; }
        .cat-bar { height: 9px; border-radius: 6px; background: #efe9d6; overflow: hidden; }
        .cat-bar i { display: block; height: 100%; border-radius: 6px; width: 0; transition: width .6s ease; }
        .cat-empty { color: #8b8570; font-size: 13px; margin-top: 10px; }

        /* Category overview boxes */
        .cards { flex: none; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
        .ov { display: flex; flex-direction: column; padding: 24px 26px; min-height: 190px; }
        .ov-top { display: flex; align-items: center; gap: 12px; }
        .ov-ico { flex: 0 0 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; background: #1d1d1d; color: #fbce60; font-size: 16px; }
        .ov-title { font-size: 16px; font-weight: 800; line-height: 1.2; }
        .ov-sub { font-size: 12px; color: var(--ad-muted); }
        .ov-main { display: flex; align-items: baseline; gap: 8px; margin: 18px 0 16px; }
        .ov-num { font-size: 34px; font-weight: 800; line-height: 1; letter-spacing: -.01em; }
        .ov-lbl { font-size: 13px; color: var(--ad-muted); font-weight: 600; }
        .ov-stats { display: flex; flex-wrap: wrap; gap: 10px; margin-top: auto; }
        .pill { display: inline-flex; align-items: center; gap: 6px; background: var(--hover); border: 1px solid var(--line); border-radius: 999px; padding: 4px 11px; font-size: 12px; font-weight: 600; color: #4a4a4a; }
        .pill b { font-weight: 800; color: #000; } .pill.bad b { color: var(--danger); }
        .pill.warn { background: var(--gold-soft); border-color: #f3e2ac; } .pill.good { background: var(--gold); border-color: var(--gold-hover); } .pill.bad { background: var(--danger-soft); border-color: #f0c4c0; color: var(--danger); }
        .ov-note { margin-top: auto; font-size: 12.5px; color: #4a4a4a; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }

        @media (max-width: 1200px) { .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 1000px) {
            .sales { grid-template-columns: 1fr; }
            .sales-side { border-left: 0; border-top: 1px solid var(--ad-line); }
        }
        @media (max-width: 640px) {
            .dash { gap: 14px; }
            .chart-wrap { height: 240px; }
            .sales-total { font-size: 25px; }
            .sales-main, .sales-side { padding: 18px 16px; }

            /* Last 6 boxes: two columns on phones */
            .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .ov { padding: 14px 12px; min-height: 0; }
            .ov-top { gap: 8px; align-items: flex-start; }
            .ov-ico { flex: 0 0 30px; height: 30px; border-radius: 9px; }
            .ov-ico svg { width: 16px; height: 16px; }
            .ov-title { font-size: 14px; overflow-wrap: anywhere; }
            .ov-sub { font-size: 11px; line-height: 1.3; }
            .ov .go-arrow { display: none; }
            .ov-main { margin: 12px 0 10px; flex-wrap: wrap; gap: 2px 6px; }
            .ov-num { font-size: 26px; }
            .ov-lbl { font-size: 12px; }
            .ov-stats { gap: 6px; }
            .pill { padding: 3px 8px; font-size: 11px; gap: 4px; }
            .ov-note { font-size: 11.5px; }
        }
        @media (max-width: 360px) {
            .cards { gap: 8px; }
            .ov { padding: 12px 10px; }
            .ov-num { font-size: 22px; }
        }
        @media (prefers-reduced-motion: reduce) { a.box, .cat-bar i { transition: none; } }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell admin-dashboard">
    <?php admin_open('dashboard'); ?>
        <h1>Dashboard</h1>
        <p>A quick look at how the store is doing. Click any box to open it.</p>
    <div class="dash">
        <section class="summary cols-4" aria-label="Key numbers">
            <a class="stat-card stat-link" href="revenue.php" aria-label="Total Revenue - open analytics"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11H4"/><path d="M20 7H4"/><path d="M7 21V4a1 1 0 0 1 1-1h4a1 1 0 0 1 0 12H7"/></svg></div><div><div class="stat-label">Total Revenue</div><div class="stat-value" id="kRevenue">-</div></div></a>
            <a class="stat-card stat-link" href="adminorders.php" aria-label="Total Orders - open orders"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/></svg></div><div><div class="stat-label">Total Orders</div><div class="stat-value" id="kOrders">-</div></div></a>
            <a class="stat-card stat-link" href="adminproducts.php?status=SOLD" aria-label="Items Sold - open sold products"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><div><div class="stat-label">Items Sold</div><div class="stat-value" id="kSold">-</div></div></a>
            <a class="stat-card stat-link" href="admincustomers.php" aria-label="Customers - open user records"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><div class="stat-label">Customers</div><div class="stat-value" id="kCustomers">-</div></div></a>
        </section>

        <a class="box sales" href="revenue.php" aria-label="Sales overview - open analytics">
            <div class="sales-main">
                <div class="sec-head"><h2>Sales Overview</h2><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="sec-sub">Revenue per month, last 12 months</div>
                <div class="sales-total"><span id="salesTotal">&#8369;0</span><small id="salesNote">last 12 months</small></div>
                <div class="chart-wrap" id="chartWrap">
                    <svg id="salesSvg" role="img" aria-label="Monthly revenue chart"></svg>
                    <div class="chart-empty" id="chartEmpty">No sales yet - revenue will appear here.</div>
                    <div class="chart-tip" id="chartTip"></div>
                </div>
            </div>
            <div class="sales-side">
                <div class="sec-head"><h2>By Category</h2></div>
                <div class="sec-sub">Items in the catalog</div>
                <div class="cat-list" id="catList"><div class="cat-empty">Loading...</div></div>
            </div>
        </a>

        <section class="cards" aria-label="Category overview">
            <a class="box ov" href="adminproducts.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg></div><div><div class="ov-title">Products</div><div class="ov-sub">Catalog listings</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="pTotal">-</span><span class="ov-lbl">products</span></div>
                <div class="ov-stats"><span class="pill good"><b id="pAvail">-</b> available</span><span class="pill"><b id="pHidden">-</b> draft</span><span class="pill"><b id="pSoldP">-</b> sold</span></div>
            </a>
            <a class="box ov" href="admincategories.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.59 2.59A2 2 0 0 0 11.17 2H4a2 2 0 0 0-2 2v7.17a2 2 0 0 0 .59 1.42l8.7 8.7a2.43 2.43 0 0 0 3.42 0l6.58-6.58a2.43 2.43 0 0 0 0-3.42z"/><path d="M7.5 7.5h.01"/></svg></div><div><div class="ov-title">Categories</div><div class="ov-sub">Organize the catalog</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="catCount">-</span><span class="ov-lbl">categories</span></div>
                <div class="ov-stats"><span class="pill good"><b id="catInUse">-</b> in use</span><span class="pill"><b id="catEmpty">-</b> empty</span></div>
            </a>
            <a class="box ov" href="admincustomers.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><div class="ov-title">User Records</div><div class="ov-sub">Accounts &amp; access</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="cTotal">-</span><span class="ov-lbl">customers</span></div>
                <div class="ov-stats"><span class="pill good"><b id="cActive">-</b> active</span><span class="pill bad"><b id="cOff">-</b> deactivated</span></div>
            </a>
            <a class="box ov" href="adminorders.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></div><div><div class="ov-title">Orders</div><div class="ov-sub">Packing, shipping &amp; delivery</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="oPending">-</span><span class="ov-lbl">pending</span></div>
                <div class="ov-stats"><span class="pill warn"><b id="oPacked">-</b> packed</span><span class="pill"><b id="oShipped">-</b> shipped</span><span class="pill good"><b id="oDelivered">-</b> delivered</span></div>
            </a>
            <a class="box ov" href="adminmessages.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></div><div><div class="ov-title">Messages</div><div class="ov-sub">Customer inbox</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="mNew">-</span><span class="ov-lbl">new</span></div>
                <div class="ov-stats"><span class="pill"><b id="mTotal">-</b> total</span><span class="pill good"><b id="mReplied">-</b> replied</span></div>
            </a>
            <a class="box ov" href="adminauditlogs.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg></div><div><div class="ov-title">Audit Logs</div><div class="ov-sub">Admin activity</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="aTotal">-</span><span class="ov-lbl">actions logged</span></div>
                <div class="ov-note" id="aLatest">Latest: -</div>
            </a>
        </section>
    </div>
    <?php admin_close(); ?>

    <script>
        const token = sessionStorage.getItem('authToken');
        const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();

        if (!token || role !== 'admin') {
            if (window.ukayToast) ukayToast('Admin access required.', {type:'error'});
            window.location.href = './login.php?next=' + encodeURIComponent('./admin.php');
        }

        const $ = (id) => document.getElementById(id);
        const peso = (n) => '₱' + Number(n || 0).toLocaleString('en-PH', { maximumFractionDigits: 0 });
        const setText = (id, v) => { const el = $(id); if (el) el.textContent = String(v); };
        const up = (v) => String(v || '').toUpperCase();

        async function getJson(url) {
            try {
                const res = await fetch(url, { headers: { 'Authorization': 'Bearer ' + token } });
                if (!res.ok) return null;
                return await res.json();
            } catch (_) { return null; }
        }

        function timeAgo(iso) {
            const t = new Date(iso).getTime();
            if (!iso || isNaN(t)) return '';
            const s = Math.max(0, Math.floor((Date.now() - t) / 1000));
            if (s < 60) return 'just now';
            const m = Math.floor(s / 60); if (m < 60) return m + ' min ago';
            const h = Math.floor(m / 60); if (h < 24) return h + ' hr ago';
            const d = Math.floor(h / 24); if (d < 30) return d + ' day' + (d === 1 ? '' : 's') + ' ago';
            return new Date(t).toLocaleDateString();
        }

        // ------------------------------------------------------------------ Sales chart
        let monthly = [];          // [{label, key, revenue, orders}]
        function buildMonthly(orders) {
            const now = new Date();
            const months = [];
            for (let i = 11; i >= 0; i--) {
                const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
                months.push({ key: d.getFullYear() + '-' + d.getMonth(), label: d.toLocaleString('en', { month: 'short' }), year: d.getFullYear(), revenue: 0, orders: 0 });
            }
            const index = new Map(months.map((m, i) => [m.key, i]));
            (orders || []).forEach(o => {
                if (up(o.orderStatus || o.status) === 'CANCELLED') return;
                const d = new Date(o.orderDate);
                if (isNaN(d)) return;
                const i = index.get(d.getFullYear() + '-' + d.getMonth());
                if (i === undefined) return;
                months[i].revenue += Number(o.totalAmount) || 0;
                months[i].orders += 1;
            });
            return months;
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
            if (!W || !H || !monthly.length) return;
            const padL = 46, padR = 12, padT = 14, padB = 26;
            const iw = W - padL - padR, ih = H - padT - padB;
            const maxV = niceMax(Math.max(...monthly.map(m => m.revenue)));
            const hasData = monthly.some(m => m.revenue > 0);
            $('chartEmpty').style.display = hasData ? 'none' : 'flex';
            const x = (i) => padL + (monthly.length === 1 ? iw / 2 : (i * iw) / (monthly.length - 1));
            const y = (v) => padT + ih - (v / maxV) * ih;
            const baseY = padT + ih;
            const pts = monthly.map((m, i) => [Math.round(x(i) * 10) / 10, Math.round(y(m.revenue) * 10) / 10]);

            let g = '<defs><linearGradient id="gArea" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f2b73a" stop-opacity=".45"/><stop offset="1" stop-color="#f2b73a" stop-opacity="0"/></linearGradient></defs>';
            for (let k = 0; k <= 4; k++) {
                const v = (maxV / 4) * k, yy = y(v);
                g += '<line x1="' + padL + '" x2="' + (W - padR) + '" y1="' + yy + '" y2="' + yy + '" stroke="' + (k === 0 ? '#d8d0b6' : '#eee8d6') + '" stroke-dasharray="' + (k === 0 ? '0' : '4 4') + '"/>';
                g += '<text x="' + (padL - 8) + '" y="' + (yy + 4) + '" text-anchor="end" font-size="11" fill="#8b8570">' + (v >= 1000 ? (v / 1000) + 'k' : v) + '</text>';
            }
            monthly.forEach((m, i) => {
                const show = W > 560 || i % 2 === 1;
                if (show) g += '<text x="' + x(i) + '" y="' + (H - 6) + '" text-anchor="middle" font-size="11" fill="#8b8570">' + m.label + '</text>';
            });
            if (hasData) {
                const line = smoothPath(pts, baseY);
                g += '<path d="' + line + ' L' + pts[pts.length - 1][0] + ',' + baseY + ' L' + pts[0][0] + ',' + baseY + ' Z" fill="url(#gArea)"/>';
                g += '<path d="' + line + '" fill="none" stroke="#e3a21a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>';
                pts.forEach((p, i) => { if (monthly[i].revenue > 0) g += '<circle cx="' + p[0] + '" cy="' + p[1] + '" r="3.5" fill="#fff" stroke="#e3a21a" stroke-width="2"/>'; });
            }
            g += '<line id="guide" x1="0" x2="0" y1="' + padT + '" y2="' + baseY + '" stroke="#1d1d1d" stroke-opacity=".25" stroke-dasharray="3 3" style="display:none"/>';
            g += '<circle id="hoverDot" r="6" fill="#1d1d1d" stroke="#fbce60" stroke-width="3" style="display:none"/>';
            g += '<rect x="' + padL + '" y="' + padT + '" width="' + iw + '" height="' + ih + '" fill="transparent" id="hit"/>';
            svg.innerHTML = g;

            const guide = svg.querySelector('#guide'), dot = svg.querySelector('#hoverDot'), hit = svg.querySelector('#hit');
            const hide = () => { guide.style.display = 'none'; dot.style.display = 'none'; tip.style.opacity = 0; };
            hit.addEventListener('mousemove', (e) => {
                const r = svg.getBoundingClientRect();
                const px = e.clientX - r.left;
                let best = 0, bd = Infinity;
                pts.forEach((p, i) => { const dd = Math.abs(p[0] - px); if (dd < bd) { bd = dd; best = i; } });
                const m = monthly[best], p = pts[best];
                guide.setAttribute('x1', p[0]); guide.setAttribute('x2', p[0]); guide.style.display = '';
                dot.setAttribute('cx', p[0]); dot.setAttribute('cy', p[1]); dot.style.display = '';
                tip.innerHTML = '<b>' + m.label + ' ' + m.year + '</b><br>' + peso(m.revenue) + ' &middot; ' + m.orders + ' order' + (m.orders === 1 ? '' : 's');
                tip.style.left = Math.min(Math.max(p[0], 70), W - 70) + 'px';
                tip.style.top = Math.max(p[1] - 12, 40) + 'px';
                tip.style.opacity = 1;
            });
            hit.addEventListener('mouseleave', hide);
        }

        // ------------------------------------------------------------------ Category bars
        const CAT_COLORS = ['#f2b73a', '#1d1d1d', '#c98f1a', '#8a8a8a', '#e8d28a', '#5b5b5b'];
        function renderCategories(products) {
            const box = $('catList');
            const live = (products || []).filter(p => up(p.status) !== 'DELETED');
            const map = new Map();
            live.forEach(p => { const c = (p.category || 'Uncategorized').trim() || 'Uncategorized'; const e = map.get(c) || { n: 0, sold: 0 }; e.n++; if (up(p.status) === 'SOLD') e.sold++; map.set(c, e); });
            const rows = Array.from(map.entries()).sort((a, b) => b[1].n - a[1].n).slice(0, 6);
            if (!rows.length) { box.innerHTML = '<div class="cat-empty">No products yet.</div>'; return; }
            const max = Math.max(...rows.map(r => r[1].n));
            box.innerHTML = '';
            rows.forEach(([name, e], i) => {
                const row = document.createElement('div'); row.className = 'cat-row';
                const top = document.createElement('div'); top.className = 'top';
                const a = document.createElement('span'); a.textContent = name;
                const b = document.createElement('span'); b.textContent = e.n + (e.n === 1 ? ' item' : ' items') + (e.sold ? ' · ' + e.sold + ' sold' : '');
                top.append(a, b);
                const bar = document.createElement('div'); bar.className = 'cat-bar';
                const fill = document.createElement('i'); fill.style.background = CAT_COLORS[i % CAT_COLORS.length];
                bar.appendChild(fill); row.append(top, bar); box.appendChild(row);
                requestAnimationFrame(() => requestAnimationFrame(() => { fill.style.width = Math.max(6, (e.n / max) * 100) + '%'; }));
            });
        }

        // ------------------------------------------------------------------ Load everything
        async function loadDashboard() {
            const [st, products, orders, messages, logs, cats] = await Promise.all([
                getJson('/api/admin/stats'), getJson('/api/products/admin'), getJson('/api/admin/orders'),
                getJson('/api/admin/messages'), getJson('/api/admin/audit-logs'), getJson('/api/admin/categories')
            ]);

            // Products & inventory
            const P = Array.isArray(products) ? products : [];
            const count = (s) => P.filter(p => up(p.status) === s).length;
            const avail = count('AVAILABLE'), sold = count('SOLD'), draft = count('DRAFT');
            const total = Array.isArray(products) ? P.filter(p => up(p.status) !== 'DELETED').length : (st ? st.products : null);
            setText('pTotal', total ?? '-'); setText('pAvail', Array.isArray(products) ? avail : '-');
            setText('pHidden', Array.isArray(products) ? draft : '-'); setText('pSoldP', Array.isArray(products) ? sold : '-');
            if (Array.isArray(cats)) {
                setText('catCount', cats.length);
                setText('catInUse', cats.filter(c => c.total > 0).length);
                setText('catEmpty', cats.filter(c => c.total === 0).length);
            }
            setText('kSold', Array.isArray(products) ? sold : '-');
            renderCategories(P);

            // Customers
            if (st) {
                const cust = st.customers ?? 0, off = st.deactivated ?? 0;
                setText('cTotal', cust); setText('kCustomers', cust); setText('cOff', off); setText('cActive', Math.max(0, cust - off));
                setText('mNew', st.newMessages ?? 0);
                setText('oPending', st.pendingOrders ?? 0);
                setText('kOrders', st.orders ?? 0);
            }

            // Orders & revenue
            if (Array.isArray(orders)) {
                const oc = (s) => orders.filter(o => up(o.orderStatus || o.status) === s).length;
                setText('oPacked', oc('PACKED')); setText('oShipped', oc('SHIPPED')); setText('oDelivered', oc('DELIVERED'));
                monthly = buildMonthly(orders);
                const sum12 = monthly.reduce((s, m) => s + m.revenue, 0);
                setText('salesTotal', peso(sum12));
                const all = orders.filter(o => up(o.orderStatus || o.status) !== 'CANCELLED').reduce((s, o) => s + (Number(o.totalAmount) || 0), 0);
                setText('kRevenue', peso(st && st.revenue != null ? st.revenue : all));
            } else {
                monthly = buildMonthly([]);
                setText('kRevenue', st && st.revenue != null ? peso(st.revenue) : '-');
                setText('oPacked', '-'); setText('oShipped', '-'); setText('oDelivered', '-');
            }
            renderChart();

            // Messages
            if (Array.isArray(messages)) {
                setText('mTotal', messages.length);
                setText('mReplied', messages.filter(m => up(m.status) === 'REPLIED').length);
                if (!st) setText('mNew', messages.filter(m => up(m.status) === 'NEW').length);
            } else { setText('mTotal', '-'); setText('mReplied', '-'); }

            // Audit
            if (Array.isArray(logs)) {
                setText('aTotal', logs.length);
                const last = logs[0];
                setText('aLatest', last ? 'Latest: ' + last.action + (last.timestamp ? ' · ' + timeAgo(last.timestamp) : '') : 'No admin actions recorded yet.');
            } else { setText('aTotal', '-'); setText('aLatest', 'Latest: -'); }
        }

        monthly = buildMonthly([]);
        let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(renderChart, 80); });
        if (window.ResizeObserver) new ResizeObserver(() => { clearTimeout(rt); rt = setTimeout(renderChart, 80); }).observe($('chartWrap'));
        loadDashboard();
    </script>
<?php admin_scripts(); ?>
</body>
</html>