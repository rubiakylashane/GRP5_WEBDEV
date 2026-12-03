<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html>
  <head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <title>Discover Products | Ukay Ukay</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="initial-scale=1, width=device-width" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/homepage.css">
    <link rel="stylesheet" href="./css/discoverypage.css">
    <link rel="stylesheet" href="./css/discoveryglobal.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;600;700&display=swap" rel="stylesheet" />
      <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
    <style>
      .navbar .brand-logo { height: 36px; width: auto; }
      /* Filter buttons: same flat, square, uppercase style as the shop's other buttons (btn-primary / btn-dark) */
      .filter-bar { width: 100%; max-width: 1000px; margin: 22px auto 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
      .filter-row { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
      .filter-chip { padding: 12px 24px; border: 1px solid #000; background: #fff; color: #000; font: inherit; font-size: 12px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; white-space: nowrap; cursor: pointer; border-radius: 0; transition: all 0.2s ease; }
      .filter-chip:hover { background: #000; color: #fff; transform: translateY(-1px); }
      .filter-chip.active { background: #fbce60; border-color: #fbce60; color: #000; }
      .filter-chip.active:hover { background: #f5c44c; border-color: #f5c44c; color: #000; }
      .filter-chip.chip-new { background: #000; color: #fff; }
      .filter-chip.chip-new:hover { background: #fbce60; border-color: #fbce60; color: #000; }
      .filter-chip.chip-new.active { background: #fbce60; border-color: #fbce60; color: #000; }
      .new-badge { position: absolute; top: 10px; left: 10px; z-index: 2; background: #fbce60; color: #000; font-size: 10px; font-weight: 800; letter-spacing: 0.08em; padding: 5px 9px; pointer-events: none; }
      .hero-search-section { margin-top: 90px; }

      /* ---------- Customer reviews (overall, whole shop) ---------- */
      .reviews-section { max-width: 980px; margin: 40px auto 0; padding: 36px 0 70px; border-top: 1px solid #e5e2d3; box-sizing: border-box; font-family: 'Inter', sans-serif; color: #111; }
      .reviews-section h2 { font-size: 24px; font-weight: 800; margin: 0 0 6px; text-align: center; letter-spacing: .02em; }
      .rv-summary { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 22px; color: #555; font-size: 14px; }
      .rv-summary b { font-size: 22px; color: #111; }
      .rv-star-on { color: #f2b705; } .rv-star-off { color: #d9d6c9; }
      .rv-item { border-top: 1px solid #e5e2d3; padding: 18px 0; display: flex; gap: 14px; }
      .rv-item.mine { background: #fffbea; margin: 0 -12px; padding: 18px 12px; border-radius: 8px; border-top-color: transparent; }
      .rv-thumb { flex: 0 0 56px; width: 56px; height: 56px; object-fit: cover; border-radius: 6px; border: 1px solid #eee; background: #f4f2e6; }
      .rv-body { min-width: 0; flex: 1; }
      .rv-head { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 12px; font-size: 14px; }
      .rv-verified { color: #2e7d32; font-size: 12px; font-weight: 600; }
      .rv-muted { color: #777; font-size: 12px; }
      .rv-product { display: inline-block; margin-top: 2px; font-size: 12px; font-weight: 700; color: #6b5200; text-decoration: underline; }
      .rv-text { margin: 8px 0 0; font-size: 14px; line-height: 1.65; white-space: pre-wrap; overflow-wrap: anywhere; }
      .rv-actions { margin-top: 8px; font-size: 12px; display: flex; gap: 10px; }
      .rv-actions a, .rv-link { color: #6b5200; font-weight: 700; background: none; border: 0; padding: 0; cursor: pointer; font-size: 12px; text-decoration: underline; font-family: inherit; }
      .rv-empty { color: #777; padding: 18px 0; text-align: center; }
      .rv-more-wrap { text-align: center; margin-top: 10px; }
      .rv-more { padding: 12px 28px; border: 1px solid #000; background: #fff; color: #000; font: inherit; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; cursor: pointer; transition: all .2s; }
      .rv-more:hover { background: #000; color: #fff; }
      .rv-more:disabled { opacity: .5; cursor: default; }
      .rv-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); display: none; align-items: center; justify-content: center; padding: 16px; z-index: 10000; }
      .rv-overlay.open { display: flex; }
      .rv-dialog { background: #fff; border-radius: 12px; padding: 22px; width: 100%; max-width: 420px; font-family: 'Inter', sans-serif; }
      .rv-dialog h3 { margin: 0 0 4px; font-size: 18px; }
      .rv-dialog p { font-size: 13px; color: #777; margin: 0 0 14px; }
      .rv-dialog label { display: block; font-size: 12px; font-weight: 700; margin: 10px 0 6px; }
      .rv-dialog select, .rv-dialog textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; font-family: inherit; box-sizing: border-box; }
      .rv-dialog-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
      .rv-btn { border: 1px solid #cfcab6; background: #fff; color: #111; padding: 10px 18px; border-radius: 6px; font-weight: 700; font-size: 13px; cursor: pointer; }
      .rv-btn-primary { background: #fbce60; border-color: #fbce60; }
      @media (max-width: 980px) { .reviews-section { margin-left: 24px; margin-right: 24px; } }
      @media (max-width: 640px) { .reviews-section { margin: 28px 16px 0; padding: 28px 0 50px; } .rv-thumb { flex-basis: 46px; width: 46px; height: 46px; } }

      /* Product card overlay (desktop = shown on hover) */
      .item-hover-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.15); opacity: 0; transition: opacity 0.3s; display: flex; flex-direction: column; justify-content: space-between; padding: 12px; box-sizing: border-box; }
      .ov-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
      .ov-name { background: #1a1a1a; color: #fff; font-size: 10px; font-weight: 700; padding: 6px 10px; text-transform: uppercase; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
      .ov-zoom { flex: 0 0 auto; background: #fff; width: 28px; height: 28px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 13px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
      .ov-bottom { display: grid; grid-template-columns: 1fr 1fr; box-shadow: 0 4px 10px rgba(0,0,0,0.15); }
      .ov-price { background: #1a1a1a; color: #fff; font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: center; padding: 8px; }
      .btn-add-cart-action { background: #fff; color: #000; border: 1px solid #1a1a1a; font-size: 10px; font-weight: 700; text-transform: uppercase; cursor: pointer; padding: 8px; }

      /* ---------- Mobile ---------- */
      /* Page / category title (DISCOVER, TOPS, NEW ARRIVALS...) is centered on every screen size */
      .hero-search-section .discover { max-width: none; text-align: center; }

      /* Filter button (only used on phones; desktop keeps the always-visible chips) */
      .filter-toggle { display: none; }
      @media (max-width: 640px) {
        .filter-toggle { position: relative; flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 44px; margin: 0 -14px 0 4px; padding: 0; border: 0; border-left: 1px solid #000; background: #fff; color: #000; font-size: 16px; cursor: pointer; }
        .filter-toggle[aria-expanded="true"] { background: #000; color: #fff; }
        .filter-dot { position: absolute; top: 9px; right: 8px; width: 9px; height: 9px; border-radius: 50%; background: #fbce60; border: 1px solid #000; }
        .filter-dot[hidden] { display: none; }
        .filter-bar { display: none; }
        .filter-bar.open { display: block; animation: filterIn .16s ease-out; }
        @keyframes filterIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
      }

      @media (max-width: 640px) {
        /* header block sits right under the navbar (same 90px header as the homepage) */
        .navbar .brand-logo { height: 36px; width: auto; }
        .hero-search-section { margin-top: 90px; padding: 12px 14px 4px !important; gap: 0 !important; }
        .hero-search-section .discover { max-width: none !important; text-align: center; font-size: 24px; line-height: 34px; padding: 0 44px !important; box-sizing: border-box; }
        .hero-search-section #globalBackBtn { top: 12px !important; left: 8px !important; }
        .search-bar { height: auto; max-width: 100%; margin-top: 10px; }
        .frame2 { width: 100%; height: 44px; padding: 0 14px; flex-wrap: nowrap; box-shadow: 2px 3px 0 rgba(0,0,0,0.18); }
        .hero-search-section .search { min-width: 0; }
        #searchResultsMeta { margin-top: 8px !important; font-size: 12px !important; }
        #searchResultsHint[data-kind="popular"] { display: none; }   /* the chips below already cover the categories */
        #searchResultsHint { margin-top: 2px !important; font-size: 11px !important; }

        /* category filter: wraps into a tidy 3-column grid, no sideways scrolling */
        .filter-bar { margin-top: 12px; }
        .filter-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .filter-chip { min-width: 0; padding: 12px 2px; font-size: 11px; letter-spacing: 0.03em; text-align: center; white-space: nowrap; transform: none !important; }
        .filter-chip.chip-new { grid-column: span 2; }

        .section-container { padding: 0; }

        /* product cards: compact, always-visible info strip at the bottom */
        .new-badge { top: 6px; left: 6px; font-size: 9px; padding: 4px 7px; }
        .item-hover-overlay { background: transparent; padding: 0; justify-content: flex-end; }
        .ov-top { display: block; }
        .ov-zoom { display: none; }
        .ov-name { font-size: 10px; padding: 6px 8px; letter-spacing: 0.02em; }
        .ov-bottom { box-shadow: none; }
        .ov-price { font-size: 11px; padding: 0 6px; min-height: 36px; }
        .btn-add-cart-action { font-size: 10px; padding: 0 4px; min-height: 36px; line-height: 1.1; }
      }
      @media (max-width: 340px) {
        .filter-row { gap: 6px; }
        .filter-chip { font-size: 10px; letter-spacing: 0.01em; }
      }

      /* Force aligned product grid */
#dynamicMasonryContainer {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    grid-auto-flow: row !important;
    gap: 24px !important;
    width: 100% !important;
    max-width: 1240px !important;
    margin: 0 auto !important;
    padding: 30px 24px 50px !important;
    box-sizing: border-box;
    align-items: start !important;
    column-count: auto !important;
}

#dynamicMasonryContainer > .discovery-product-card {
    grid-column: auto !important;
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    aspect-ratio: 4 / 5;
    position: relative;
    min-width: 0;
    overflow: hidden;
    cursor: pointer;
    background: #f3f3f3;
}

.discovery-product-image {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover;
    display: block;
}

@media (max-width: 1024px) {
    #dynamicMasonryContainer {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 18px !important;
    }
}

@media (max-width: 640px) {
    #dynamicMasonryContainer {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px !important;
        padding: 20px 14px !important;
    }
}
      #dynamicMasonryContainer > div:not(.discovery-product-card) { grid-column: 1 / -1; box-sizing: border-box; }
      #dynamicMasonryContainer .item-hover-overlay { z-index: 1; }
      @media (hover: none) { #dynamicMasonryContainer .item-hover-overlay { opacity: 1 !important; } }
      @media (max-width: 640px) { .hero-search-section .search { min-width: 0; } }
    </style>
</head>
  <body>
    <!-- Navbar (same header as the homepage) -->
    <header class="navbar" style="background-color: rgba(36, 36, 36, 0.50); backdrop-filter: blur(8px);">
        <div class="nav-left" style="position: relative; display: flex; align-items: center; gap: 30px;">
            <div class="search-container" id="searchContainer">
                <button class="icon-btn" id="searchToggleBtn" type="button">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <input type="text" id="searchInputField" class="search-input" placeholder="Search items...">
            </div>

            <img src="./images/logo.png" alt="Ukay Ukay" class="brand-logo">
        </div>
        <div class="nav-right">
            <button class="icon-btn home-trigger" aria-label="Home" onclick="window.location.href='./index.php'"><i class="fa-solid fa-house"></i></button>
            <button data-nav-cart class="icon-btn cart-trigger"><i class="fa-solid fa-bag-shopping"></i></button>
            <a data-nav-profile href="./ordermanagement.php" class="icon-btn profile-trigger" aria-label="Order Management"><i class="fa-regular fa-user"></i></a>
        </div>
    </header>      
      
    <!-- Search Section -->
    <section class="hero-search-section">
      <h1 class="discover" id="discoveryTitle">DISCOVER</h1>
      <div class="search-bar">
        <div class="frame2">
          <input class="search" id="discoverySearch" placeholder="Search items..." type="text" />
          <i class="fa-solid fa-magnifying-glass search-icon" aria-hidden="true" style="cursor:pointer;" onclick="runSearch()"></i>
          <button type="button" class="filter-toggle" id="filterToggle" aria-label="Filter by category" aria-expanded="false" aria-controls="filterBar">
            <i class="fa-solid fa-sliders" aria-hidden="true"></i>
            <span class="filter-dot" id="filterDot" hidden></span>
          </button>
        </div>
      </div>
            <p id="searchResultsMeta" style="margin-top:10px;text-align:center;color:#444;font-size:13px;font-family:'Inter', sans-serif;"></p>
            <p id="searchResultsHint" style="margin-top:6px;text-align:center;color:#777;font-size:12px;font-family:'Inter', sans-serif;"></p>
      <!-- Category filter chips -->
      <div class="filter-bar" id="filterBar">
        <div class="filter-row" id="categoryChips"></div>
      </div>
    </section>

    <!-- Dynamic Masonry Grid -->
    <section class="section-container">
        <div id="dynamicMasonryContainer" class="masonry-grid">
            <div class="loading-placeholder" style="width: 100%; text-align: center; padding: 60px 20px; color: #666; font-family: 'Inter', sans-serif;">
                <i class="fa-solid fa-circle-notch fa-spin" style="font-size: 24px; margin-bottom: 15px; color: #111;"></i>
                <p>Loading curated vintage pieces...</p>
            </div>
        </div>
    </section>


    <!-- Customer reviews (overall): 3 shown, the rest only after "Show more" -->
    <section class="reviews-section" id="reviews" aria-labelledby="reviewsTitle">
      <h2 id="reviewsTitle">Customer Reviews</h2>
      <div class="rv-summary" id="rvSummary">Loading reviews…</div>
      <div id="rvList"></div>
      <div class="rv-more-wrap"><button type="button" class="rv-more" id="rvMore" hidden>Show more reviews</button></div>
    </section>

    <div class="rv-overlay" id="rvReportOverlay" role="dialog" aria-modal="true" aria-labelledby="rvReportTitle">
      <div class="rv-dialog">
        <h3 id="rvReportTitle">Report this review</h3>
        <p>Tell us what is wrong with it. Our team will take a look.</p>
        <label for="rvReportReason">Reason</label>
        <select id="rvReportReason"></select>
        <label for="rvReportDetails">More details (optional)</label>
        <textarea id="rvReportDetails" maxlength="255" rows="3"></textarea>
        <div class="rv-dialog-actions">
          <button type="button" class="rv-btn" id="rvReportCancel">Cancel</button>
          <button type="button" class="rv-btn rv-btn-primary" id="rvReportSend">Send report</button>
        </div>
      </div>
    </div>

    <footer style="background-color: #111111; color: #ffffff; padding: 60px 0; text-align: center; font-family: 'Inter', sans-serif;">
      <div style="display: flex; justify-content: center; gap: 40px; margin-bottom: 20px;">
        <b style="font-size: 14px; letter-spacing: 0.05em;">PRIVACY POLICY</b>
        <b style="font-size: 14px; letter-spacing: 0.05em;">ABOUT UKAY</b>
        <a href="./contact.php" style="color:#fff; text-decoration:none;"><b style="font-size: 14px; letter-spacing: 0.05em;">CONTACT US</b></a>
      </div>
      <div style="display: flex; justify-content: center; gap: 20px; font-size: 20px; margin-bottom: 20px;">
        <i class="fa-solid fa-globe"></i>
        <i class="fa-brands fa-instagram"></i>
      </div>
      <div style="font-size: 12px; color: #666666;">© Ukay 2026</div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/app.js"></script>
    <script>
        const userId = sessionStorage.getItem('currentUserId');
        const token = sessionStorage.getItem('authToken');
        const urlParams = new URLSearchParams(window.location.search);
        const categoryParam = urlParams.get('category') || '';
        const searchParam = (urlParams.get('search') || '').trim();

        function authHeader() { 
            return token ? { 'Authorization': 'Bearer ' + token } : {}; 
        }

        // Update login status display
        const fullName = sessionStorage.getItem('currentUserFullName');
        if (fullName) {
            const statusEl = document.getElementById('loginStatus');
            if (statusEl) statusEl.textContent = fullName;
        }

        // Show category title if filtered
        if (categoryParam) {
            document.getElementById('discoveryTitle').textContent = categoryParam.toUpperCase();
            document.getElementById('discoverySearch').placeholder = 'Search in ' + categoryParam + '...';
        }

        if (isNewViewEarly()) {
            const t = document.getElementById('discoveryTitle');
            t.textContent = 'NEW ARRIVALS';
            t.style.maxWidth = 'none';
            t.style.paddingLeft = '56px';          // keep clear of the back button
            t.style.boxSizing = 'border-box';
            document.getElementById('discoverySearch').placeholder = 'Search new arrivals...';
        }
        function isNewViewEarly() { return (urlParams.get('filter') || '').toLowerCase() === 'new'; }

        if (searchParam) {
            document.getElementById('discoverySearch').value = searchParam;
        }

        // Filter chips: ALL, NEW ARRIVALS | categories
        const filterParam = (urlParams.get('filter') || '').toLowerCase();
        const isNewView = filterParam === 'new';
        const chipsContainer = document.getElementById('categoryChips');
        const chipDefs = [
            { label: 'ALL', href: './discoverypage.php', active: !categoryParam && !isNewView },
            { label: 'NEW ARRIVALS', href: './discoverypage.php?filter=new', active: isNewView, cls: 'chip-new' },
            { label: 'TOPS',        cat: 'TOPS' },
            { label: 'BOTTOMS',     cat: 'BOTTOMS' },
            { label: 'OUTERWEAR',   cat: 'OUTERWEAR' },
            { label: 'BAGS',        cat: 'BAGS' },
            { label: 'ACCESSORIES', cat: 'ACCESSORIES' },
            { label: 'SHIRTS',      cat: 'SHIRTS' }
        ];
        chipDefs.forEach(function(d) {
            const href = d.href || ('./discoverypage.php?category=' + encodeURIComponent(d.cat));
            const active = d.active !== undefined ? d.active : (!isNewView && categoryParam.toUpperCase() === d.cat);
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'filter-chip' + (d.cls ? ' ' + d.cls : '') + (active ? ' active' : '');
            chip.textContent = d.label;
            chip.addEventListener('click', function() { window.location.href = href; });
            chipsContainer.appendChild(chip);
        });

        // Filter button (phones): opens/closes the category list; dot shows a filter is applied.
        (function () {
            const toggle = document.getElementById('filterToggle');
            const bar = document.getElementById('filterBar');
            const dot = document.getElementById('filterDot');
            if (!toggle || !bar) return;
            if (categoryParam || isNewView) dot.hidden = false;
            function setOpen(open) {
                bar.classList.toggle('open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            toggle.addEventListener('click', function () { setOpen(!bar.classList.contains('open')); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
            document.addEventListener('click', function (e) {
                if (!bar.contains(e.target) && !toggle.contains(e.target)) setOpen(false);
            });
        })();

        // New arrivals = products added within the last 7 days.
        const NEW_DAYS = 7;
        function addedTime(p) { const t = p && p.dateAdded ? new Date(p.dateAdded).getTime() : 0; return isNaN(t) ? 0 : t; }
        function newestFirst(list) {
            return list.slice().sort(function(a, b) {
                return (addedTime(b) - addedTime(a)) || (Number(b.productId || b.id || 0) - Number(a.productId || a.id || 0));
            });
        }
        let recentIds = new Set();
        function computeNew(list) {
            const cutoff = Date.now() - NEW_DAYS * 86400000;
            // Use the server's isNew flag (one rule for the whole site); fall back to the date only if it is missing.
            const recent = newestFirst(list).filter(function(p) { return typeof p.isNew === 'boolean' ? p.isNew : addedTime(p) >= cutoff; });
            recentIds = new Set(recent.map(function(p) { return p.productId || p.id; }));
            return recent;
        }

        let allProducts = [];

        function normalizeImg(path) {
            if (!path || typeof path !== 'string' || path.trim() === '') return './images/item1.jpg';
            if (/^https?:\/\//i.test(path.trim())) return path.trim();
            return './' + path.trim().replace(/^(?:\.\/|\/)+/, '');
        }

        function renderProducts(products) {
            const container = document.getElementById('dynamicMasonryContainer');
            if (!products || products.length === 0) {
                container.innerHTML = '<div style="text-align:center;padding:60px;color:#666;"><i class="fa-solid fa-box-open" style="font-size:48px;color:#ccc;margin-bottom:15px;display:block;"></i><p>No items found.</p></div>';
                return;
            }
            container.innerHTML = '';
            
            // Render products in an aligned responsive grid
            products.forEach(function(p) {
                    const pid = p.productId || p.id;
                    const img = normalizeImg(p.imagePath || p.imageUrl);
                    const name = p.itemName || 'Item';
                    const price = parseFloat(p.price || 0).toFixed(2);
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'discovery-product-card';
                    itemDiv.innerHTML = `
                        ${recentIds.has(pid) ? '<span class="new-badge">NEW</span>' : ''}
                        <img src="${img}" alt="${name}" class="discovery-product-image" onerror="this.onerror=null;this.src='./images/item1.jpg'">
                        
                        <div class="item-hover-overlay">
                            <div class="ov-top">
                                <div class="ov-name">${name}</div>
                                <div class="ov-zoom"><i class="fa-solid fa-magnifying-glass"></i></div>
                            </div>
                            <div class="ov-bottom">
                                <div class="ov-price">₱${price}</div>
                                <button class="btn-add-cart-action" data-product-id="${pid}" data-product-name="${name}">ADD TO CART</button>
                            </div>
                        </div>
                    `;
                    
                    // Interaction listeners
                    const overlay = itemDiv.querySelector('.item-hover-overlay');
                    itemDiv.addEventListener('mouseenter', () => overlay.style.opacity = '1');
                    itemDiv.addEventListener('mouseleave', () => overlay.style.opacity = '0');
                    
                    // Deep item details routing
                    itemDiv.addEventListener('click', function(e) {
                        if (e.target.closest('.btn-add-cart-action')) return;
                        window.location.href = './ItemDescription.php?productId=' + pid;
                    });
                    
                    // Add to cart execution
                    const cartBtn = itemDiv.querySelector('.btn-add-cart-action');
                    cartBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        if (!userId || !token) {
                            ukayToast('Please log in to add items to your cart.', { type: 'info' });
                            setTimeout(function () {
                                window.location.href = './login.php?next=' + encodeURIComponent(window.location.href);
                            }, 1200);
                            return;
                        }
                        
                        // Integrated headers payload prevents the 401/403 connection blocks
                        fetch('/api/cart/add?userId=' + encodeURIComponent(userId) + '&productId=' + encodeURIComponent(pid), {
                            method: 'POST', 
                            headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader())
                        })
                        .then(response => { 
                            if (!response.ok) return response.text().then(t => { throw new Error(t); });
                            ukayToast('Added ' + name + ' to your cart.', { type: 'success', action: { label: 'VIEW CART', href: './shoppingcart.php' } });
                        })
                        .catch(err => ukayToast('Cart addition failed: ' + (err.message || 'Please try again.'), { type: 'error' }));
                    });
                    
                    container.appendChild(itemDiv);
            });
        }

        // Suggested keywords = the categories and the most common words in the item names we actually have.
        const STOP_WORDS = new Set(['the','and','for','with','a','an','of','in','on','to','set','pcs','size']);
        function buildKeywords(list) {
            const counts = {};
            list.forEach(function(p) {
                (Array.isArray(p.categories) && p.categories.length ? p.categories : [p.category]).forEach(function(c) {
                    const cat = (c || '').trim().toLowerCase();
                    if (cat) counts[cat] = (counts[cat] || 0) + 100;        // categories first
                });
                (p.itemName || '').toLowerCase().split(/[^a-z0-9]+/).forEach(function(w) {
                    if (w.length >= 3 && !STOP_WORDS.has(w) && !/^\d+$/.test(w)) counts[w] = (counts[w] || 0) + 1;
                });
            });
            return Object.keys(counts).filter(function(w) { return !counts[w + 's']; })   // 'bag' is covered by 'bags'
                .sort(function(a, b) { return counts[b] - counts[a] || a.localeCompare(b); }).slice(0, 8);
        }

        function renderKeywordHint(prefix) {
            const hint = document.getElementById('searchResultsHint');
            if (!hint) return;
            const words = buildKeywords(allProducts);
            hint.textContent = '';
            hint.dataset.kind = /^no matches/i.test(prefix) ? 'nomatch' : 'popular';
            if (!words.length) return;
            hint.appendChild(document.createTextNode(prefix));
            words.forEach(function(w, i) {
                const a = document.createElement('a');
                a.href = '#';
                a.textContent = w;
                a.style.cssText = 'color:#000;font-weight:700;text-decoration:underline;';
                a.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('discoverySearch').value = w;
                    runSearch();
                });
                hint.appendChild(a);
                if (i < words.length - 1) hint.appendChild(document.createTextNode(', '));
            });
        }

        function runSearch() {
            const meta = document.getElementById('searchResultsMeta');
            const hint = document.getElementById('searchResultsHint');
            const query = document.getElementById('discoverySearch').value.trim().toLowerCase();
            if (!query) {
                if (meta) meta.textContent = (isNewView ? 'Showing ' + allProducts.length + ' new arrivals' : 'Showing all ' + allProducts.length + ' items');
                renderKeywordHint('Popular keywords: ');
                renderProducts(allProducts);
                return;
            }
            // Keywords come from item names and categories
            const filtered = allProducts.filter(function(p) {
                return (p.itemName || '').toLowerCase().includes(query) ||
                        (Array.isArray(p.categories) && p.categories.length ? p.categories : [p.category]).some(function(c) { return (c || '').toLowerCase().includes(query); });
            });
            if (meta) {
                const noun = filtered.length === 1 ? 'item' : 'items';
                meta.textContent = 'Showing ' + filtered.length + ' ' + noun + ' for "' + query + '"';
            }
            if (hint) {
                if (filtered.length === 0) renderKeywordHint('No matches. Try: ');
                else hint.textContent = '';
            }
            renderProducts(filtered);
        }

        document.getElementById('discoverySearch').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') runSearch();
        });

        // Load targeted data views based on parameters
        const apiUrl = categoryParam
            ? '/api/products?category=' + encodeURIComponent(categoryParam)
            : '/api/products';

        fetch(apiUrl)
            .then(r => r.ok ? r.json() : [])
            .then(products => {
                allProducts = newestFirst(products || []);
                const recent = computeNew(allProducts);
                if (isNewView) {
                    allProducts = recent;
                    }
                if (searchParam) {
                    runSearch();
                } else {
                    const meta = document.getElementById('searchResultsMeta');
                    const hint = document.getElementById('searchResultsHint');
                    if (meta) meta.textContent = (isNewView ? 'Showing ' + allProducts.length + ' new arrivals' : 'Showing all ' + allProducts.length + ' items');
                    renderKeywordHint('Popular keywords: ');
                    renderProducts(allProducts);
                }
            })
            .catch(() => {
                document.getElementById('dynamicMasonryContainer').innerHTML =
                    '<div style="text-align:center;padding:60px;color:#666;"><p>Could not load products. Please try again.</p></div>';
            });

        // ---------- Customer reviews (overall) ----------
        // Shows the 3 newest reviews; "Show more reviews" loads the next ones.
        (function () {
            const FIRST = 3, MORE = 5;
            const ROLE = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
            const listEl = document.getElementById('rvList');
            const moreBtn = document.getElementById('rvMore');
            let nextOffset = 0, reasons = {}, reportId = null, loading = false;

            function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
            function stars(n) { const f = Math.round(n); return '<span class="rv-star-on">' + '★'.repeat(f) + '</span><span class="rv-star-off">' + '★'.repeat(5 - f) + '</span>'; }
            function fmt(iso) { const d = new Date(iso); return isNaN(d) ? '' : d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' }); }

            function card(r) {
                const link = './ItemDescription.php?productId=' + encodeURIComponent(r.productId);
                let actions = '';
                if (r.isMine) actions = r.canEdit ? '<a href="./productreview.php?productId=' + encodeURIComponent(r.productId) + '">Edit</a>' : '<span class="rv-muted">Locked</span>';
                else if (ROLE === 'admin') actions = '<a href="./adminreviews.php">Moderate</a>';
                else if (ROLE === 'buyer') actions = '<button type="button" class="rv-link" data-report="' + r.reviewId + '">Report</button>';
                return '<article class="rv-item' + (r.isMine ? ' mine' : '') + '">' +
                    '<img class="rv-thumb" src="' + esc(normalizeImg(r.productImage)) + '" alt="" onerror="this.onerror=null;this.src=\'./images/item1.jpg\'">' +
                    '<div class="rv-body"><div class="rv-head"><span>' + stars(r.rating) + '</span>' +
                    '<strong>' + esc(r.isMine ? r.reviewer + ' (you)' : r.reviewer) + '</strong>' +
                    '<span class="rv-verified">✔ Verified purchase</span>' +
                    '<span class="rv-muted">' + esc(fmt(r.createdAt)) + (r.editedAt ? ' · edited' : '') + '</span></div>' +
                    '<a class="rv-product" href="' + link + '">' + esc(r.productName) + '</a>' +
                    '<p class="rv-text">' + esc(r.comment || '') + '</p>' +
                    (actions ? '<div class="rv-actions">' + actions + '</div>' : '') + '</div></article>';
            }

            function load(limit) {
                if (loading) return;
                loading = true; moreBtn.disabled = true;
                fetch('/api/reviews/all?limit=' + limit + '&offset=' + nextOffset, { headers: authHeader() })
                    .then(function (r) { return r.ok ? r.json() : Promise.reject(); })
                    .then(function (d) {
                        reasons = d.reportReasons || reasons;
                        const sum = d.summary || { count: 0, average: 0 };
                        document.getElementById('rvSummary').innerHTML = sum.count
                            ? '<b>' + Number(sum.average).toFixed(1) + '</b>' + stars(sum.average) + '<span>' + sum.count + (sum.count === 1 ? ' review' : ' reviews') + ' from verified buyers</span>'
                            : 'No reviews yet';
                        if (nextOffset === 0 && !d.reviews.length) listEl.innerHTML = '<p class="rv-empty">No reviews yet. Reviews appear here once customers rate their delivered items.</p>';
                        else listEl.insertAdjacentHTML('beforeend', d.reviews.map(card).join(''));
                        nextOffset = d.nextOffset;
                        moreBtn.hidden = !d.hasMore;
                    })
                    .catch(function () { document.getElementById('rvSummary').textContent = 'Reviews could not be loaded right now.'; })
                    .then(function () { loading = false; moreBtn.disabled = false; });
            }
            moreBtn.addEventListener('click', function () { load(MORE); });
            load(FIRST);

            // Report dialog
            const overlay = document.getElementById('rvReportOverlay');
            function closeReport() { overlay.classList.remove('open'); reportId = null; }
            document.addEventListener('click', function (e) {
                const b = e.target.closest('[data-report]');
                if (!b) return;
                reportId = b.getAttribute('data-report');
                document.getElementById('rvReportReason').innerHTML = '<option value="">Choose a reason…</option>' +
                    Object.keys(reasons).map(function (k) { return '<option value="' + esc(k) + '">' + esc(reasons[k]) + '</option>'; }).join('');
                document.getElementById('rvReportDetails').value = '';
                overlay.classList.add('open');
            });
            document.getElementById('rvReportCancel').addEventListener('click', closeReport);
            overlay.addEventListener('click', function (e) { if (e.target === overlay) closeReport(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeReport(); });
            document.getElementById('rvReportSend').addEventListener('click', function () {
                const reason = document.getElementById('rvReportReason').value;
                if (!reason) { ukayToast('Please choose a reason.', { type: 'error' }); return; }
                const btn = this; btn.disabled = true;
                fetch('/api/reviews/' + encodeURIComponent(reportId) + '/report', {
                    method: 'POST',
                    headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                    body: JSON.stringify({ reason: reason, details: document.getElementById('rvReportDetails').value })
                })
                    .then(function (r) { return r.ok ? r.json() : r.text().then(function (t) { throw new Error(t || 'Could not send report'); }); })
                    .then(function (res) { ukayToast(res.message || 'Report sent.', { type: 'success' }); closeReport(); })
                    .catch(function (err) { ukayToast(err.message, { type: 'error' }); })
                    .then(function () { btn.disabled = false; });
            });
        })();
    </script>
    <script>
      // Header search: same expanding search bar as the homepage
      document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('searchToggleBtn');
        const box = document.getElementById('searchContainer');
        const input = document.getElementById('searchInputField');
        if (!toggle || !box) return;
        function run() {
          const q = input.value.trim();
          if (q) window.location.href = './discoverypage.php?search=' + encodeURIComponent(q);
        }
        toggle.addEventListener('click', function (e) {
          e.preventDefault();
          if (box.classList.contains('active') && input.value.trim()) { run(); return; }
          box.classList.toggle('active');
          if (box.classList.contains('active')) input.focus();
        });
        input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); run(); } });
        document.addEventListener('click', function (e) { if (!box.contains(e.target)) box.classList.remove('active'); });
      });
    </script>
<script src="./js/cart-badge.js"></script>
  <script src="./js/back-button.js" data-target=".hero-search-section" data-fallback="./index.php"></script>
<script src="./js/notifications.js"></script>
</body>
</html>