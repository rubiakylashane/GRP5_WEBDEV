<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <title>Discover Products | Ukay Ukay</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="initial-scale=1, width=device-width" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/homepage.css">
    <link rel="stylesheet" href="./css/discoveryglobal.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/product-card.css">
    <link rel="stylesheet" href="./css/site-polish.css">
    <link rel="stylesheet" href="./css/discoverypage.css">
    <script defer src="./js/password-visibility.js"></script>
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

            <a href="./index.php" class="brand-link" aria-label="Uky Uky - go to the homepage" title="Home"><img src="./images/logo.png" alt="Uky Uky" class="brand-logo"></a>
        </div>
        <div class="nav-right">
            <button class="icon-btn home-trigger" aria-label="Home" onclick="window.location.href='./index.php'"><i class="fa-solid fa-house"></i></button>
            <button data-nav-cart class="icon-btn cart-trigger"><i class="fa-solid fa-bag-shopping"></i></button>
            <a data-nav-profile href="./ordermanagement.php" class="icon-btn profile-trigger" aria-label="Order Management"><i class="fa-regular fa-user"></i></a>
        </div>
    </header>      
      
    <!-- Page header: title, search, category tabs -->
    <section class="dc-hero">
      <div class="dc-head">
        <h1 class="dc-title" id="discoveryTitle">DISCOVER</h1>
      </div>

      <div class="dc-search" role="search">
        <input class="dc-search-input" id="discoverySearch" placeholder="Search items..." type="text" autocomplete="off" aria-label="Search items" />
        <button type="button" class="dc-search-clear" id="searchClear" aria-label="Clear search" hidden><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        <button type="button" class="dc-search-btn" id="searchSubmit" aria-label="Search" onclick="runSearch()"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
      </div>

      <!-- Category tabs (built from the list in the script below) -->
      <nav class="dc-tabs" id="filterBar" aria-label="Categories">
        <div class="dc-tabs-row" id="categoryChips"></div>
      </nav>
    </section>

    <!-- Results -->
    <section class="dc-results">
      <div class="dc-toolbar">
        <p class="dc-count" id="searchResultsMeta" aria-live="polite"></p>
        <div class="dc-sort" id="resultsToolbar">
          <label for="sortSelect">SORT BY</label>
          <div class="dc-sort-wrap">
            <select id="sortSelect" aria-label="Sort items">
              <option value="newest">Newest first</option>
              <option value="price-asc">Price: low to high</option>
              <option value="price-desc">Price: high to low</option>
              <option value="name">Name: A to Z</option>
            </select>
            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
          </div>
        </div>
      </div>

      <!-- Products load here from the database (/api/products) -->
      <div id="dynamicMasonryContainer" class="dc-grid">
        <div class="grid-message loading-placeholder" style="text-align:center;padding:60px 20px;color:#666;">
          <i class="fa-solid fa-circle-notch fa-spin" style="font-size:24px;margin-bottom:15px;color:#111;"></i>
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

    <footer class="main-footer">
      <div class="footer-links">
        <a href="#">PRIVACY POLICY</a>
        <a href="./faqs.php">FAQS</a>
        <a href="./contact.php">CONTACT US</a>
      </div>
      <div class="footer-socials">
        <a href="#" aria-label="Website"><i class="fa-solid fa-globe"></i></a>
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
      </div>
      <p class="copyright">© Ukay 2026</p>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/app.js"></script>
    <script src="./js/product-card.js"></script>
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
        // Tabs come from the Categories page (database), so a category an admin adds shows up here.
        // If the list cannot be loaded, fall back to the original six so the page still works.
        const FALLBACK_CATEGORIES = ['Tops', 'Bottoms', 'Outerwear', 'Bags', 'Accessories', 'Shirts'];
        function buildChips(names) {
            chipsContainer.innerHTML = '';
            const chipDefs = [
                { label: 'ALL', href: './discoverypage.php', active: !categoryParam && !isNewView },
                { label: 'NEW ARRIVALS', href: './discoverypage.php?filter=new', active: isNewView, cls: 'chip-new' }
            ].concat(names.map(function(n) { return { label: String(n).toUpperCase(), cat: String(n).toUpperCase() }; }));
            chipDefs.forEach(function(d) {
                const href = d.href || ('./discoverypage.php?category=' + encodeURIComponent(d.cat));
                const active = d.active !== undefined ? d.active : (!isNewView && categoryParam.toUpperCase() === d.cat);
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'dc-tab' + (active ? ' is-active' : '');
                chip.textContent = d.label;
                if (active) chip.setAttribute('aria-current', 'page');
                chip.addEventListener('click', function() { window.location.href = href; });
                chipsContainer.appendChild(chip);
            });
            // make sure the active tab is visible when the tab row scrolls sideways (phones)
            const act = chipsContainer.querySelector('.is-active');
            if (act && chipsContainer.scrollWidth > chipsContainer.clientWidth) {
                chipsContainer.scrollLeft = Math.max(0, act.offsetLeft - 16);
            }
        }
        buildChips(FALLBACK_CATEGORIES);   // show something right away, then replace with the real list
        fetch(window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/')) + '/api/categories')
            .then(function(r) { return r.ok ? r.json() : Promise.reject(); })
            .then(function(list) {
                if (Array.isArray(list) && list.length) buildChips(list.map(function(c) { return c.name; }));
            })
            .catch(function() { /* keep the fallback tabs */ });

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

        // Sorting (Newest is the order the list already arrives in)
        let currentSort = 'newest';
        function sortList(list) {
            const l = list.slice();
            if (currentSort === 'price-asc')  l.sort(function(a, b) { return parseFloat(a.price || 0) - parseFloat(b.price || 0); });
            if (currentSort === 'price-desc') l.sort(function(a, b) { return parseFloat(b.price || 0) - parseFloat(a.price || 0); });
            if (currentSort === 'name')       l.sort(function(a, b) { return String(a.itemName || '').localeCompare(String(b.itemName || '')); });
            return l;
        }

        // Result count (left side of the toolbar)
        function setMeta(count, query) {
            const meta = document.getElementById('searchResultsMeta');
            if (!meta) return;
            const noun = isNewView ? (count === 1 ? 'new arrival' : 'new arrivals') : (count === 1 ? 'item' : 'items');
            meta.textContent = query ? count + ' ' + noun + ' for \u201c' + query + '\u201d' : count + ' ' + noun;
        }

        // Discover card: large image + NEW badge, name and price underneath.
        // Hover (or always on touch): quick view + ADD TO CART on the image.
        function buildCard(p) {
            const esc = UkayProductCard.esc;
            const pid = p.productId || p.id;
            const name = p.itemName || 'Item';
            const price = parseFloat(p.price || 0).toFixed(2);
            const open = function () { window.location.href = './ItemDescription.php?productId=' + encodeURIComponent(pid); };

            const card = document.createElement('article');
            card.className = 'dc-card';
            card.tabIndex = 0;
            card.setAttribute('role', 'link');
            card.setAttribute('aria-label', name + ', \u20b1' + price);
            card.innerHTML =
                '<div class="dc-media">' +
                    (recentIds.has(pid) ? '<span class="dc-badge">NEW</span>' : '') +
                    '<img src="' + esc(normalizeImg(p.imagePath || p.imageUrl)) + '" alt="' + esc(name) + '" class="dc-img" loading="lazy" onerror="this.onerror=null;this.src=\'./images/item1.jpg\'">' +
                    '<div class="dc-actions">' +
                        '<button type="button" class="dc-quick" aria-label="Quick view ' + esc(name) + '"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>' +
                        '<button type="button" class="btn-add-cart-action dc-add" data-product-id="' + esc(pid) + '" data-product-name="' + esc(name) + '">ADD TO CART</button>' +
                    '</div>' +
                '</div>' +
                '<div class="dc-info">' +
                    '<h3 class="dc-name">' + esc(name) + '</h3>' +
                    '<p class="dc-price">\u20b1' + price + '</p>' +
                '</div>';

            card.addEventListener('click', function (e) {
                if (e.target.closest('.dc-add')) return;
                open();
            });
            card.addEventListener('keydown', function (e) {
                if (e.target !== card) return;
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
            });
            card.querySelector('.dc-add').addEventListener('click', function (e) {
                e.stopPropagation();
                UkayProductCard.addToCart(pid, name);
            });
            return card;
        }

        function renderProducts(products) {
            const container = document.getElementById('dynamicMasonryContainer');
            container.removeAttribute('aria-busy');
            const toolbar = document.getElementById('resultsToolbar');
            if (toolbar) toolbar.hidden = !products || products.length < 2;
            if (!products || products.length === 0) {
                const hasQuery = document.getElementById('discoverySearch').value.trim() !== '';
                container.innerHTML = '<div class="grid-message empty-state"><i class="fa-solid fa-box-open" aria-hidden="true"></i><p>No items found.</p>' +
                    (hasQuery ? '<button type="button" class="btn-clear-search" id="emptyClear">CLEAR SEARCH</button>' : '<a class="btn-clear-search" href="./discoverypage.php">BROWSE ALL ITEMS</a>') + '</div>';
                const ec = document.getElementById('emptyClear');
                if (ec) ec.addEventListener('click', clearSearch);
                return;
            }
            container.innerHTML = '';
            sortList(products).forEach(function(p) { container.appendChild(buildCard(p)); });
        }

        // Clear (x) button inside the search box
        const searchInput = document.getElementById('discoverySearch');
        const searchClearBtn = document.getElementById('searchClear');
        function syncClear() { searchClearBtn.hidden = searchInput.value === ''; }
        function clearSearch() {
            searchInput.value = '';
            syncClear();
            if (searchParam) { window.location.href = window.location.pathname + window.location.search.replace(/([?&])search=[^&]*&?/, '$1').replace(/[?&]$/, ''); return; }
            runSearch();
            searchInput.focus();
        }
        searchInput.addEventListener('input', syncClear);
        searchClearBtn.addEventListener('click', clearSearch);
        syncClear();

        document.getElementById('sortSelect').addEventListener('change', function() {
            currentSort = this.value;
            runSearch();
        });

        // Skeleton cards while the products load
        UkayProductCard.skeletons(document.getElementById('dynamicMasonryContainer'), 8);

        function runSearch() {
            const query = document.getElementById('discoverySearch').value.trim().toLowerCase();
            if (!query) {
                setMeta(allProducts.length);
                renderProducts(allProducts);
                return;
            }
            // Keywords come from item names and categories
            const filtered = allProducts.filter(function(p) {
                return (p.itemName || '').toLowerCase().includes(query) ||
                        (Array.isArray(p.categories) && p.categories.length ? p.categories : [p.category]).some(function(c) { return (c || '').toLowerCase().includes(query); });
            });
            setMeta(filtered.length, query);
            renderProducts(filtered);
        }

        document.getElementById('discoverySearch').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') runSearch();
        });

        // Load targeted data views based on parameters
        const apiBase = window.location.pathname.substring(
    0,
    window.location.pathname.lastIndexOf('/')
);

const apiUrl = categoryParam
    ? apiBase + '/api/products?category=' + encodeURIComponent(categoryParam)
    : apiBase + '/api/products';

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
                    setMeta(allProducts.length);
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
  <script src="./js/back-button.js" data-target=".dc-head" data-fallback="./index.php"></script>
<script src="./js/notifications.js"></script>
<script src="./js/site-polish.js"></script>
<script src="./js/privacy-policy.js"></script>
</body>
</html>