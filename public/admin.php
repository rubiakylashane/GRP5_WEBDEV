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

        /* ---- Dashboard glow-up ---- */
        @keyframes an-up { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        @keyframes an-draw { to { stroke-dashoffset: 0; } }
        @keyframes an-fade { from { opacity: 0; } to { opacity: 1; } }
        .dash > * { animation: an-up .5s ease both; }
        .dash > *:nth-child(2) { animation-delay: .05s; } .dash > *:nth-child(3) { animation-delay: .1s; } .dash > *:nth-child(4) { animation-delay: .15s; } .dash > *:nth-child(5) { animation-delay: .2s; } .dash > *:nth-child(6) { animation-delay: .25s; }

        .d-hero { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: 24px; align-items: center; padding: 28px 32px; border-radius: 18px; color: #fff; position: relative; overflow: hidden;
            background: radial-gradient(520px 260px at 95% -10%, rgba(251,206,96,.32), transparent 70%), radial-gradient(380px 220px at -5% 115%, rgba(244,122,85,.2), transparent 70%), linear-gradient(135deg, #262626, #121212);
            box-shadow: 0 14px 34px rgba(20,16,6,.28); }
        .d-eyebrow { font-size: 12px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: var(--gold); }
        .d-eyebrow i { margin-right: 6px; }
        .d-hi { font-size: clamp(26px, 3.6vw, 38px); font-weight: 800; letter-spacing: -.02em; line-height: 1.15; margin: 8px 0 6px; overflow-wrap: anywhere; }
        .d-sub { color: rgba(255,255,255,.65); font-size: 13px; }
        .d-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }
        .d-chips a, .d-chips span { display: inline-flex; align-items: center; gap: 8px; padding: 7px 13px; border-radius: 999px; background: rgba(255,255,255,.09); border: 1px solid rgba(255,255,255,.16); font-size: 12.5px; font-weight: 600; color: #fff; text-decoration: none; transition: background .15s, transform .15s; }
        .d-chips a:hover { background: rgba(251,206,96,.22); transform: translateY(-2px); }
        .d-chips b { background: var(--gold); color: #1d1d1d; border-radius: 999px; min-width: 22px; padding: 1px 7px; text-align: center; font-weight: 800; }
        .d-chips i { color: var(--gold); }
        .d-ring { display: flex; align-items: center; justify-content: center; gap: 22px; flex-wrap: wrap; }
        .d-ring-w { position: relative; width: 150px; height: 150px; flex: none; }
        .d-ring-w svg { width: 100%; height: 100%; display: block; }
        .d-ring-c { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .d-ring-c b { font-size: 28px; font-weight: 800; line-height: 1; } .d-ring-c span { font-size: 11px; color: rgba(255,255,255,.6); font-weight: 600; margin-top: 4px; }
        .rg { transition: stroke-dasharray 1.1s cubic-bezier(.2,.8,.2,1); }
        .d-legend { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; min-width: 130px; }
        .d-legend li { display: grid; grid-template-columns: 10px 1fr auto; gap: 10px; align-items: center; font-size: 13px; font-weight: 600; }
        .d-legend i { width: 10px; height: 10px; border-radius: 50%; } .d-legend b { font-weight: 800; font-size: 15px; }

        .stat-card.k { flex-wrap: wrap; }
        .k-foot { flex: 1 0 100%; display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; min-height: 30px; }
        .stat-trend { font-size: 11.5px; color: var(--muted); align-self: center; }
        .stat-trend .up, .stat-trend .down, .stat-trend .flat { font-weight: 800; }
        .stat-trend .up { color: #2f8f5b; } .stat-trend .down { color: #c0392b; }
        .spark { width: 90px; height: 30px; flex: none; overflow: visible; }
        .sp-line { stroke-dasharray: 1; stroke-dashoffset: 1; animation: an-draw 1.1s ease .2s forwards; }
        .chart-wrap svg.anim .ln { stroke-dasharray: 1; stroke-dashoffset: 1; animation: an-draw 1.1s ease forwards; }
        .chart-wrap svg.anim .ar, .chart-wrap svg.anim .dt { animation: an-fade 1.2s ease both; }

        .dn { display: flex; flex-direction: column; align-items: center; gap: 14px; }
        .dn-chart { position: relative; width: 150px; height: 150px; flex: none; }
        .dn-chart svg { width: 100%; height: 100%; display: block; }
        .dn-arc { transition: stroke-dasharray .9s cubic-bezier(.2,.8,.2,1); }
        .dn-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .dn-center b { font-size: 24px; font-weight: 800; line-height: 1; } .dn-center span { font-size: 11px; color: var(--ad-muted); font-weight: 600; margin-top: 3px; }
        .dn-legend { list-style: none; margin: 0; padding: 0; width: 100%; display: grid; gap: 7px; }
        .dn-legend li { display: grid; grid-template-columns: 10px 1fr auto; gap: 9px; align-items: center; font-size: 12.5px; font-weight: 600; }
        .dn-legend i { width: 10px; height: 10px; border-radius: 3px; } .dn-legend em { font-style: normal; color: var(--ad-muted); }

        .mini { display: flex; gap: 3px; height: 8px; border-radius: 99px; overflow: hidden; background: #f1ecda; margin: -4px 0 14px; }
        .mini i { display: block; flex: 0 0 auto; width: 0; border-radius: 99px; transition: width 1s cubic-bezier(.2,.8,.2,1); }

        .d-grid { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: 18px; }
        .d-card { padding: 22px 24px; min-width: 0; }
        .d-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; }
        .d-head h2 { margin: 0; font-size: 13px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .d-head a, .d-head span { font-size: 12.5px; font-weight: 700; color: var(--ad-muted); text-decoration: none; } .d-head a:hover { color: #000; }
        .rec { list-style: none; margin: 0; padding: 0; }
        .rec li { display: grid; grid-template-columns: 38px minmax(0, 1fr) auto auto; gap: 12px; align-items: center; padding: 11px 0; border-top: 1px solid var(--line); }
        .rec li:first-child { border-top: 0; }
        .rc-av { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; background: #1d1d1d; color: var(--gold); font-weight: 800; }
        .rec b { display: block; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rec small { font-size: 11.5px; }
        .st { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 999px; background: var(--hover); border: 1px solid var(--line); }
        .st i { width: 8px; height: 8px; border-radius: 50%; }
        .rc-amt { font-size: 13.5px; font-weight: 800; text-align: right; min-width: 70px; }
        .d-none { padding: 26px 0; text-align: center; color: var(--ad-muted); font-size: 13px; }
        .wk7 { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; align-items: end; }
        .wk7 > div { display: flex; flex-direction: column; align-items: center; gap: 6px; }
        .wk7 .n { font-size: 12px; font-weight: 800; } .wk7 .l { font-size: 11.5px; font-weight: 700; color: var(--ad-muted); }
        .wk7 .tr { width: 100%; height: 150px; display: flex; align-items: flex-end; border-radius: 10px; background: #f8f5ea; overflow: hidden; }
        .wk7 .tr i { display: block; width: 100%; height: 0; border-radius: 10px 10px 0 0; background: linear-gradient(180deg, #f6d88a, #e3a21a); transition: height .9s cubic-bezier(.2,.8,.2,1); }
        .wk7 .today .tr i { background: linear-gradient(180deg, #333, #121212); } .wk7 .today .l { color: #000; }

        @media (max-width: 1000px) { .d-hero, .d-grid { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .d-hero { padding: 22px 18px; } .d-card { padding: 18px 16px; } .rec li { grid-template-columns: 34px minmax(0, 1fr) auto; } .rec .st { display: none; } .wk7 .tr { height: 110px; } }
        @media (prefers-reduced-motion: reduce) { .dash > *, .sp-line, .chart-wrap svg.anim * { animation: none !important; } .sp-line { stroke-dashoffset: 0; } .rg, .dn-arc, .mini i, .wk7 .tr i { transition: none; } }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell admin-dashboard">
    <?php admin_open('dashboard'); ?>
        <h1>Dashboard</h1>
        <p>A quick look at how the store is doing. Click any box to open it.</p>
    <div class="dash">
        <section class="d-hero" aria-label="Welcome">
            <div>
                <div class="d-eyebrow"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span id="dToday"></span></div>
                <div class="d-hi" id="dHi">Welcome back</div>
                <div class="d-sub" id="dHeroSub">Here is how the store is doing today.</div>
                <div class="d-chips" id="dAttn"></div>
            </div>
            <div class="d-ring">
                <div class="d-ring-w"><svg viewBox="0 0 160 160" id="dRingSvg" role="img" aria-label="Share of products available"></svg><div class="d-ring-c"><b id="dRingPct">-</b><span>available</span></div></div>
                <ul class="d-legend" id="dRingLegend"></ul>
            </div>
        </section>
        <section class="summary cols-4" aria-label="Key numbers">
            <a class="stat-card stat-link k" href="revenue.php" aria-label="Total Revenue - open analytics"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11H4"/><path d="M20 7H4"/><path d="M7 21V4a1 1 0 0 1 1-1h4a1 1 0 0 1 0 12H7"/></svg></div><div><div class="stat-label">Total Revenue</div><div class="stat-value" id="kRevenue">-</div></div><div class="k-foot"><span class="stat-trend" id="dTrRev"></span><svg class="spark" id="dSpRev" viewBox="0 0 90 30" aria-hidden="true"></svg></div></a>
            <a class="stat-card stat-link k" href="adminorders.php" aria-label="Total Orders - open orders"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/></svg></div><div><div class="stat-label">Total Orders</div><div class="stat-value" id="kOrders">-</div></div><div class="k-foot"><span class="stat-trend" id="dTrOrd"></span><svg class="spark" id="dSpOrd" viewBox="0 0 90 30" aria-hidden="true"></svg></div></a>
            <a class="stat-card stat-link k" href="adminproducts.php?status=SOLD" aria-label="Items Sold - open sold products"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><div><div class="stat-label">Items Sold</div><div class="stat-value" id="kSold">-</div></div><div class="k-foot"><span class="stat-trend" id="dSoldNote"></span></div></a>
            <a class="stat-card stat-link k" href="admincustomers.php" aria-label="Customers - open user records"><div class="stat-icon"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><div class="stat-label">Customers</div><div class="stat-value" id="kCustomers">-</div></div><div class="k-foot"><span class="stat-trend" id="dCustNote"></span></div></a>
        </section>

        <a class="box sales" href="revenue.php" aria-label="Sales overview - open analytics">
            <div class="sales-main">
                <div class="sec-head"><h2>Sales Overview</h2><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="sec-sub">Delivered-order revenue per month, last 12 months</div>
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
                <div class="dn" id="catDonut"><div class="cat-empty">Loading...</div></div>
            </div>
        </a>

        <div class="d-grid">
            <section class="box d-card" aria-label="Recent orders">
                <div class="d-head"><h2>Recent Orders</h2><a href="adminorders.php">View all <i class="fa-solid fa-arrow-right"></i></a></div>
                <ul class="rec" id="recentOrders"><li class="d-none">Loading...</li></ul>
            </section>
            <section class="box d-card" aria-label="Orders in the last 7 days">
                <div class="d-head"><h2>Last 7 Days</h2><span id="weekTotal"></span></div>
                <div class="wk7" id="week7"></div>
            </section>
        </div>

        <section class="cards" aria-label="Category overview">
            <a class="box ov" href="adminproducts.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg></div><div><div class="ov-title">Products</div><div class="ov-sub">Catalog listings</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="pTotal">-</span><span class="ov-lbl">products</span></div>
                <div class="mini" id="mProd"></div>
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
                <div class="mini" id="mCust"></div>
                <div class="ov-stats"><span class="pill good"><b id="cActive">-</b> active</span><span class="pill bad"><b id="cOff">-</b> deactivated</span></div>
            </a>
            <a class="box ov" href="adminorders.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></div><div><div class="ov-title">Orders</div><div class="ov-sub">Packing, shipping &amp; delivery</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="oPending">-</span><span class="ov-lbl">pending</span></div>
                <div class="mini" id="mOrd"></div>
                <div class="ov-stats"><span class="pill warn"><b id="oPacked">-</b> packed</span><span class="pill"><b id="oShipped">-</b> shipped</span><span class="pill good"><b id="oDelivered">-</b> delivered</span></div>
            </a>
            <a class="box ov" href="adminmessages.php">
                <div class="ov-top"><div class="ov-ico"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></div><div><div class="ov-title">Messages</div><div class="ov-sub">Customer inbox</div></div><i class="fa-solid fa-arrow-right go-arrow"></i></div>
                <div class="ov-main"><span class="ov-num" id="mNew">-</span><span class="ov-lbl">new</span></div>
                <div class="mini" id="mMsg"></div>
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
                if (up(o.orderStatus || o.status) !== 'DELIVERED') return;   // revenue = delivered orders only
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
            const padL = 46, padR = 12, padT = 26, padB = 26;
            const iw = W - padL - padR, ih = H - padT - padB;
            const maxV = niceMax(Math.max(...monthly.map(m => m.revenue)));
            const hasData = monthly.some(m => m.revenue > 0);
            $('chartEmpty').style.display = hasData ? 'none' : 'flex';
            const x = (i) => padL + (monthly.length === 1 ? iw / 2 : (i * iw) / (monthly.length - 1));
            const y = (v) => padT + ih - (v / maxV) * ih;
            const baseY = padT + ih;
            const pts = monthly.map((m, i) => [Math.round(x(i) * 10) / 10, Math.round(y(m.revenue) * 10) / 10]);
            svg.setAttribute('class', animChart ? 'anim' : ''); animChart = false;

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
                g += '<path class="ar" d="' + line + ' L' + pts[pts.length - 1][0] + ',' + baseY + ' L' + pts[0][0] + ',' + baseY + ' Z" fill="url(#gArea)"/>';
                g += '<path class="ln" pathLength="1" d="' + line + '" fill="none" stroke="#e3a21a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>';
                pts.forEach((p, i) => { if (monthly[i].revenue > 0) g += '<circle class="dt" cx="' + p[0] + '" cy="' + p[1] + '" r="3.5" fill="#fff" stroke="#e3a21a" stroke-width="2"/>'; });
                const peak = Math.max(...monthly.map(m => m.revenue)), pi = monthly.findIndex(m => m.revenue === peak), txt = 'Peak ' + peso(peak), bw = txt.length * 6.4 + 18;
                const bx = Math.min(Math.max(pts[pi][0] - bw / 2, padL), W - padR - bw), by = Math.max(pts[pi][1] - 34, 2);
                g += '<g class="dt"><rect x="' + bx + '" y="' + by + '" width="' + bw + '" height="21" rx="10.5" fill="#1d1d1d"/><text x="' + (bx + bw / 2) + '" y="' + (by + 14.5) + '" text-anchor="middle" font-size="11" font-weight="700" fill="#fbce60">' + esc(txt) + '</text></g>';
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

        // ------------------------------------------------------------------ Glow-up helpers
        const REDUCED = !!(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches);
        const esc = (v) => String(v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const raf2 = (fn) => requestAnimationFrame(() => requestAnimationFrame(fn));
        const ST_COLORS = { PENDING: '#e6d9a8', PACKED: '#b9852b', SHIPPED: '#fbce60', DELIVERED: '#1d1d1d', CANCELLED: '#f47a55' };
        const stored = (k) => { try { return sessionStorage.getItem(k); } catch (_) { return null; } };

        function countTo(el, to, fmt) {
            if (!el) return;
            if (REDUCED || !to) { el.textContent = fmt(to); return; }
            const t0 = performance.now();
            const step = (t) => { const p = Math.min(1, (t - t0) / 900); el.textContent = fmt(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); else el.textContent = fmt(to); };
            requestAnimationFrame(step);
        }
        function spark(id, arr) {
            const W = 90, H = 30, max = Math.max(...arr, 1);
            const pts = arr.map((v, i) => [+(i * W / (arr.length - 1)).toFixed(1), +(H - 3 - (v / max) * (H - 8)).toFixed(1)]);
            const line = smoothPath(pts, H), last = pts[pts.length - 1];
            $(id).innerHTML = '<defs><linearGradient id="' + id + 'G" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f2b73a" stop-opacity=".4"/><stop offset="1" stop-color="#f2b73a" stop-opacity="0"/></linearGradient></defs><path d="' + line + ' L' + W + ',' + H + ' L0,' + H + 'Z" fill="url(#' + id + 'G)"/><path class="sp-line" pathLength="1" d="' + line + '" fill="none" stroke="#e3a21a" stroke-width="2" stroke-linecap="round"/><circle cx="' + last[0] + '" cy="' + last[1] + '" r="2.8" fill="#1d1d1d"/>';
        }
        function trend(id, cur, prev) {
            const el = $(id);
            if (!prev && !cur) { el.textContent = 'No data yet'; return; }
            if (!prev) { el.innerHTML = '<span class="up"><i class="fa-solid fa-caret-up"></i> New</span> this month'; return; }
            const p = (cur - prev) / prev * 100;
            el.innerHTML = '<span class="' + (p > 0.05 ? 'up' : p < -0.05 ? 'down' : '') + '"><i class="fa-solid fa-caret-' + (p < 0 ? 'down' : 'up') + '"></i> ' + Math.abs(p).toFixed(1) + '%</span> vs last month';
        }
        function stack(id, parts) {
            const box = $(id); if (!box) return;
            const total = parts.reduce((s, p) => s + p.v, 0);
            box.innerHTML = total ? parts.filter(p => p.v > 0).map(p => '<i title="' + esc(p.t) + '" style="background:' + p.c + '" data-w="' + (p.v / total * 100) + '"></i>').join('') : '';
            raf2(() => box.querySelectorAll('i').forEach(i => { i.style.width = 'calc(' + i.dataset.w + '% - 2px)'; }));
        }

        // Hero: greeting, things that need attention, availability ring
        function renderHero(st, P) {
            const now = new Date(), h = now.getHours();
            $('dToday').textContent = now.toLocaleDateString('en-PH', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
            const first = String(stored('currentUserFullName') || '').trim().split(/\s+/)[0];
            $('dHi').textContent = (h < 12 ? 'Good morning' : h < 18 ? 'Good afternoon' : 'Good evening') + (first ? ', ' + first : '');
            const items = [];
            if (st) {
                if (st.pendingOrders > 0) items.push(['adminorders.php', 'fa-box', st.pendingOrders, 'pending order' + (st.pendingOrders === 1 ? '' : 's')]);
                if (st.newMessages > 0) items.push(['adminmessages.php', 'fa-envelope', st.newMessages, 'new message' + (st.newMessages === 1 ? '' : 's')]);
                if (st.pendingReviews > 0) items.push(['adminreviews.php', 'fa-star', st.pendingReviews, 'review' + (st.pendingReviews === 1 ? '' : 's') + ' to check']);
            }
            $('dAttn').innerHTML = !st ? '' : items.length ? items.map(i => '<a href="' + i[0] + '"><i class="fa-solid ' + i[1] + '"></i><b>' + i[2] + '</b> ' + i[3] + '</a>').join('') : '<span><i class="fa-solid fa-circle-check"></i> You are all caught up</span>';
            $('dHeroSub').textContent = items.length ? 'A few things are waiting for you:' : 'Nothing is waiting for you right now.';

            const live = P.filter(p => up(p.status) !== 'DELETED'), cnt = (s) => live.filter(p => up(p.status) === s).length;
            const av = cnt('AVAILABLE'), dr = cnt('DRAFT'), so = cnt('SOLD'), tot = live.length, pct = tot ? av / tot * 100 : 0;
            $('dRingSvg').innerHTML = '<circle cx="80" cy="80" r="64" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="14"/><circle class="rg" cx="80" cy="80" r="64" fill="none" stroke="#fbce60" stroke-width="14" stroke-linecap="round" pathLength="100" stroke-dasharray="0 100" stroke-opacity="' + (pct > 0 ? 1 : 0) + '" transform="rotate(-90 80 80)"/>';
            raf2(() => { const c = $('dRingSvg').querySelector('.rg'); if (c) c.style.strokeDasharray = Math.min(100, pct) + ' 100'; });
            countTo($('dRingPct'), pct, (v) => Math.round(v) + '%');
            $('dRingLegend').innerHTML = [['Available', av, '#fbce60'], ['Draft', dr, '#ffffff'], ['Sold', so, '#f47a55']].map(r => '<li><i style="background:' + r[2] + '"></i><span>' + r[0] + '</span><b>' + r[1] + '</b></li>').join('');
        }

        // KPI footers: trend + sparkline
        function renderKpis(orders, P, st) {
            const rev = monthly.map(m => m.revenue), now = new Date(), cnts = [];
            for (let i = 5; i >= 0; i--) {
                const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
                cnts.push((orders || []).filter(o => { const t = new Date(o.orderDate); return up(o.orderStatus || o.status) !== 'CANCELLED' && t.getFullYear() === d.getFullYear() && t.getMonth() === d.getMonth(); }).length);
            }
            const r6 = rev.slice(-6);
            trend('dTrRev', r6[5], r6[4]); spark('dSpRev', r6);
            trend('dTrOrd', cnts[5], cnts[4]); spark('dSpOrd', cnts);
            const live = P.filter(p => up(p.status) !== 'DELETED');
            $('dSoldNote').textContent = live.length ? 'of ' + live.length + ' products' : '';
            $('dCustNote').textContent = st ? Math.max(0, (st.customers || 0) - (st.deactivated || 0)) + ' active accounts' : '';
        }

        // Category share donut (replaces the old bars)
        const CAT_COLORS = ['#fbce60', '#1d1d1d', '#e3a21a', '#f47a55', '#8fa37a', '#b9852b', '#c9c2a6'];
        function renderCategoryDonut(products) {
            const root = $('catDonut');
            const live = (products || []).filter(p => up(p.status) !== 'DELETED');
            const map = new Map();
            live.forEach(p => { const c = (p.category || 'Uncategorized').trim() || 'Uncategorized'; map.set(c, (map.get(c) || 0) + 1); });
            let rows = Array.from(map.entries()).sort((a, b) => b[1] - a[1]);
            if (!rows.length) { root.innerHTML = '<div class="cat-empty">No products yet.</div>'; return; }
            if (rows.length > 6) rows = rows.slice(0, 5).concat([['Others', rows.slice(5).reduce((s, r) => s + r[1], 0)]]);
            const total = rows.reduce((s, r) => s + r[1], 0); let acc = 0;
            const arcs = rows.map((r, i) => { const len = r[1] / total * 100, gap = rows.length > 1 ? Math.min(.8, len / 3) : 0; const c = '<circle class="dn-arc" data-len="' + (len - gap) + '" cx="90" cy="90" r="66" fill="none" stroke="' + CAT_COLORS[i] + '" stroke-width="26" pathLength="100" stroke-dasharray="0 100" stroke-dashoffset="' + (-acc) + '" transform="rotate(-90 90 90)"/>'; acc += len; return c; }).join('');
            root.innerHTML = '<div class="dn-chart"><svg viewBox="0 0 180 180" role="img" aria-label="Products by category"><circle cx="90" cy="90" r="66" fill="none" stroke="#f4f1e4" stroke-width="26"/>' + arcs + '</svg><div class="dn-center"><b>' + total + '</b><span>items</span></div></div><ul class="dn-legend">' + rows.map((r, i) => '<li><i style="background:' + CAT_COLORS[i] + '"></i><span>' + esc(r[0]) + '</span><em>' + r[1] + '</em></li>').join('') + '</ul>';
            raf2(() => root.querySelectorAll('.dn-arc').forEach(c => { const l = Number(c.dataset.len); c.style.strokeDasharray = l + ' ' + (100 - l); }));
        }

        function renderRecent(orders) {
            const box = $('recentOrders');
            if (!Array.isArray(orders)) { box.innerHTML = '<li class="d-none">Could not load orders.</li>'; return; }
            const top = orders.slice(0, 5);
            if (!top.length) { box.innerHTML = '<li class="d-none">No orders yet.</li>'; return; }
            box.innerHTML = top.map(o => {
                const s = up(o.orderStatus || o.status), name = String(o.buyerName || 'Customer');
                return '<li><span class="rc-av">' + esc(name.charAt(0).toUpperCase()) + '</span><div><b>' + esc(name) + '</b><small>#' + esc(o.orderId) + ' &middot; ' + esc(timeAgo(o.orderDate)) + '</small></div><span class="st"><i style="background:' + (ST_COLORS[s] || '#c9c2a6') + '"></i>' + esc(s.charAt(0) + s.slice(1).toLowerCase()) + '</span><span class="rc-amt">' + peso(o.totalAmount) + '</span></li>';
            }).join('');
        }

        function renderWeek(orders) {
            const box = $('week7'), days = [], now = new Date();
            for (let i = 6; i >= 0; i--) { const d = new Date(now.getFullYear(), now.getMonth(), now.getDate() - i); days.push({ d, n: 0, rev: 0 }); }
            (Array.isArray(orders) ? orders : []).forEach(o => {
                if (up(o.orderStatus || o.status) === 'CANCELLED') return;
                const t = new Date(o.orderDate); if (isNaN(t)) return;
                const day = days.find(x => x.d.toDateString() === t.toDateString());
                if (day) { day.n++; day.rev += Number(o.totalAmount) || 0; }
            });
            const max = Math.max(...days.map(x => x.n), 1), total = days.reduce((s, x) => s + x.n, 0);
            $('weekTotal').textContent = total + ' order' + (total === 1 ? '' : 's') + ' placed';
            box.innerHTML = days.map((x, i) => '<div class="' + (i === 6 ? 'today' : '') + '" title="' + esc(x.d.toLocaleDateString('en-PH', { month: 'short', day: 'numeric' })) + ': ' + x.n + ' order(s) &middot; ' + peso(x.rev) + '"><span class="n">' + x.n + '</span><div class="tr"><i data-h="' + (x.n / max * 100) + '"></i></div><span class="l">' + x.d.toLocaleDateString('en', { weekday: 'short' }) + '</span></div>').join('');
            raf2(() => box.querySelectorAll('.tr i').forEach(b => { b.style.height = b.dataset.h + '%'; }));
        }

        function renderStacks(st, P, orders, messages) {
            const live = P.filter(p => up(p.status) !== 'DELETED'), cnt = (s) => live.filter(p => up(p.status) === s).length;
            stack('mProd', [{ v: cnt('AVAILABLE'), c: '#fbce60', t: 'Available' }, { v: cnt('DRAFT'), c: '#c9c2a6', t: 'Draft' }, { v: cnt('SOLD'), c: '#1d1d1d', t: 'Sold' }]);
            if (Array.isArray(orders)) {
                const oc = (x) => orders.filter(o => up(o.orderStatus || o.status) === x).length;
                stack('mOrd', [{ v: oc('PENDING'), c: '#e6d9a8', t: 'Pending' }, { v: oc('PACKED'), c: '#b9852b', t: 'Packed' }, { v: oc('SHIPPED'), c: '#fbce60', t: 'Shipped' }, { v: oc('DELIVERED'), c: '#1d1d1d', t: 'Delivered' }]);
            }
            if (st) { const c = st.customers || 0, off = st.deactivated || 0; stack('mCust', [{ v: Math.max(0, c - off), c: '#fbce60', t: 'Active' }, { v: off, c: '#f47a55', t: 'Deactivated' }]); }
            if (Array.isArray(messages)) {
                const n = messages.filter(m => up(m.status) === 'NEW').length, r = messages.filter(m => up(m.status) === 'REPLIED').length;
                stack('mMsg', [{ v: n, c: '#f47a55', t: 'New' }, { v: r, c: '#fbce60', t: 'Replied' }, { v: Math.max(0, messages.length - n - r), c: '#e6d9a8', t: 'Other' }]);
            }
        }

        let animChart = true;

        // Long lists come in chunks of 500; keep asking until a short chunk arrives so nothing is cut off.
        async function getAll(url, size) {
            size = size || 500;
            const rows = [];
            for (let offset = 0; ; offset += size) {
                const part = await getJson(url + '?limit=' + size + '&offset=' + offset);
                if (!Array.isArray(part)) return null;
                rows.push(...part);
                if (part.length < size) break;
            }
            return rows;
        }

        // ------------------------------------------------------------------ Load everything
        async function loadDashboard() {
            const [st, products, orders, messages, logs, cats] = await Promise.all([
                getJson('/api/admin/stats'), getJson('/api/products/admin'), getAll('/api/admin/orders'),
                getAll('/api/admin/messages'), getJson('/api/admin/audit-logs'), getJson('/api/admin/categories')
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
            renderCategoryDonut(P);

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
                const all = orders.filter(o => up(o.orderStatus || o.status) === 'DELIVERED').reduce((s, o) => s + (Number(o.totalAmount) || 0), 0);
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

            try { renderHero(st, P); renderKpis(orders, P, st); renderRecent(orders); renderWeek(orders); renderStacks(st, P, orders, messages); } catch (e) { console.error('Dashboard extras failed:', e); }
        }

        monthly = buildMonthly([]);
        let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(renderChart, 80); });
        if (window.ResizeObserver) new ResizeObserver(() => { clearTimeout(rt); rt = setTimeout(renderChart, 80); }).observe($('chartWrap'));
        if (token && role === 'admin') loadDashboard();
    </script>
<?php admin_scripts(); ?>
</body>
</html>