<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html>
  <head>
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
      @media (max-width: 640px) {
        .filter-row { flex-wrap: nowrap; justify-content: flex-start; overflow-x: auto; padding-bottom: 6px; -webkit-overflow-scrolling: touch; }
        .filter-chip { flex: 0 0 auto; padding: 11px 18px; }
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
    <!-- Navbar -->
    <header class="navbar" style="background-color: rgba(36, 36, 36, 0.50); backdrop-filter: blur(8px); position: fixed; top: 0; left: 0; width: 100%; z-index: 9999;">    
        <div class="nav-left">
            <img src="./images/logo.png" alt="Ukay Ukay" class="brand-logo" style="height: 36px; width: auto;">
        </div>
        <div class="nav-right">
            <button class="icon-btn home-trigger" onclick="window.location.href='./index.php'"><i class="fa-solid fa-house"></i></button>
            <button class="icon-btn profile-trigger" onclick="window.location.href='./ordermanagement.php'"><i class="fa-regular fa-user"></i></button>
            <button class="icon-btn cart-trigger" onclick="window.location.href='./shoppingcart.php'"><i class="fa-solid fa-bag-shopping"></i></button>
            <a href="./contact.php" class="icon-btn contact-trigger" aria-label="Contact us"><i class="fa-regular fa-envelope"></i></a>
        </div>
    </header>      
      
    <!-- Search Section -->
    <section class="hero-search-section" style="margin-top: 90px;">
      <h1 class="discover" id="discoveryTitle">DISCOVER</h1>
      <div class="search-bar">
        <div class="frame2">
          <input class="search" id="discoverySearch" placeholder="Search items..." type="text" />
          <i class="fa-solid fa-magnifying-glass search-icon" aria-hidden="true" style="cursor:pointer;" onclick="runSearch()"></i>
        </div>
      </div>
            <p id="searchResultsMeta" style="margin-top:10px;text-align:center;color:#444;font-size:13px;font-family:'Inter', sans-serif;"></p>
            <p id="searchResultsHint" style="margin-top:6px;text-align:center;color:#777;font-size:12px;font-family:'Inter', sans-serif;"></p>
      <!-- Category filter chips -->
      <div class="filter-bar">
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
            const recent = newestFirst(list).filter(function(p) { return addedTime(p) >= cutoff; });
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
                        
                        <div class="item-hover-overlay" style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.15);opacity:0;transition:opacity 0.3s;display:flex;flex-direction:column;justify-content:space-between;padding:12px;box-sizing:border-box;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <div style="background:#1a1a1a;color:#fff;font-size:10px;font-weight:700;padding:6px 10px;text-transform:uppercase;">${name}</div>
                                <div style="background:#fff;width:28px;height:28px;border-radius:50%;display:flex;justify-content:center;align-items:center;font-size:13px;box-shadow:0 2px 6px rgba(0,0,0,0.1);"><i class="fa-solid fa-magnifying-glass"></i></div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;box-shadow:0 4px 10px rgba(0,0,0,0.15);">
                                <div style="background:#1a1a1a;color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;padding:8px;">₱${price}</div>
                                <button class="btn-add-cart-action" data-product-id="${pid}" data-product-name="${name}" style="background:#fff;color:#000;border:1px solid #1a1a1a;font-size:10px;font-weight:700;text-transform:uppercase;cursor:pointer;padding:8px;">ADD TO CART</button>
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
                const cat = (p.category || '').trim().toLowerCase();
                if (cat) counts[cat] = (counts[cat] || 0) + 100;            // categories first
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
                        (p.category || '').toLowerCase().includes(query);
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
    </script>
  <script src="./js/back-button.js" data-target=".hero-search-section" data-fallback="./index.php"></script>
<script src="./js/notifications.js"></script>
</body>
</html>