<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Uky Uky</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; margin: 0; padding-top: 110px; background-color: #faf9ee; color: #333; }
        * { box-sizing: border-box; }
        .cart-container { max-width: 1200px; margin: 0 auto; display: flex; gap: 40px; padding: 20px; align-items: start; }
        .cart-list { flex: 2; }
        /* Back button sits in the left margin, beside the "SHOPPING CART" title */
        .cart-container { padding-left: 64px; }
        .cart-list { position: relative; }
        .cart-list #globalBackBtn { position: absolute; top: -3px; left: -44px; margin: 0; }
        @media (max-width: 1024px) {
            .cart-container { padding-left: 20px; }
            /* Back button sits on the same row, right beside the "SHOPPING CART" title */
            .cart-list { display: grid; grid-template-columns: auto minmax(0, 1fr); column-gap: 10px; align-items: center; }
            .cart-list > * { grid-column: 1 / -1; }
            .cart-list > #globalBackBtn { grid-column: 1; grid-row: 1; position: static; margin: 0 0 24px 0; align-self: center; }
            .cart-list > h1 { grid-column: 2; grid-row: 1; }
        }
        
        .order-summary { flex: 1; border: 1px solid #e5e5e5; padding: 30px; border-radius: 6px; background: white; margin-top: 60px; position: sticky; top: 130px; }
        
        .cart-item { display: flex; padding: 20px; align-items: center; gap: 20px; background: white; border: 1px solid #e5e5e5; border-radius: 6px; margin-bottom: 16px; }
        .cart-item img { width: 90px; height: 90px; object-fit: cover; background: #f5f5f5; border-radius: 4px; }
        .item-meta { flex: 1; }
        .item-title { font-weight: 700; font-size: 16px; margin: 0 0 6px 0; }
        .item-subtitle { font-size: 13px; color: #666; margin: 0 0 6px 0; }
        .item-price { font-weight: 700; color: #d4a32b; font-size: 15px; }
        
        .btn-remove { background: none; border: none; color: #c62828; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; padding: 0; }
        .btn-remove:hover { color: #8e1b1b; }

        /* Selection checklist */
        .cart-check { -webkit-appearance: none; appearance: none; flex: none; width: 22px; height: 22px; margin: 0; border: 2px solid #000; border-radius: 4px; background: #fff; cursor: pointer; transition: background-color .15s, border-color .15s; }
        .cart-check:hover { border-color: #c99a1f; }
        .cart-check:checked { background: #fbce60 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M3 8.5l3.2 3.2L13 5' fill='none' stroke='black' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center / 15px no-repeat; }
        .cart-check:indeterminate { background: #fbce60 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M3.5 8h9' fill='none' stroke='black' stroke-width='2.4' stroke-linecap='round'/%3E%3C/svg%3E") center / 14px no-repeat; }
        .cart-check:focus-visible { outline: 2px solid #4a90e2; outline-offset: 2px; }
        .cart-toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; background: white; border: 1px solid #e5e5e5; border-radius: 6px; padding: 14px 20px; margin-bottom: 16px; }
        .select-all { display: flex; align-items: center; gap: 14px; font-weight: 600; font-size: 14px; cursor: pointer; user-select: none; }
        .btn-delete-selected { background: none; border: 1px solid #c62828; color: #c62828; padding: 8px 14px; border-radius: 4px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background .15s, color .15s; }
        .btn-delete-selected:not(:disabled):hover { background: #c62828; color: #fff; }
        .btn-delete-selected:disabled { border-color: #ccc; color: #aaa; cursor: not-allowed; }
        .cart-item.selected { border-color: #fbce60; }
        .btn-checkout { width: 100%; padding: 15px; background: #fbce60; border: none; font-weight: 700; font-size: 14px; cursor: pointer; margin-top: 20px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.05em; }
        .btn-checkout:hover { background: #e0b034; }
        .btn-checkout:disabled { background: #ccc; cursor: not-allowed; }
        
        .loader { text-align: center; padding: 40px; color: #666; }

        /* ---------- RESPONSIVE ---------- */
        .cart-list, .item-meta { min-width: 0; }
        .cart-item img { flex: none; }
        .item-title { overflow-wrap: anywhere; }

        /* Tablet: stack cart list and order summary */
        @media (max-width: 900px) {
            .cart-container { flex-direction: column; align-items: stretch; gap: 20px; padding: 16px; }
            .cart-list { flex: none; width: 100%; }
            .order-summary { flex: none; width: 100%; margin-top: 0; position: static; padding: 22px; }
        }

        /* Mobile */
        @media (max-width: 600px) {
            body { padding-top: 80px; }
            .navbar { height: 64px !important; padding: 0 16px !important; }
            .navbar .nav-left { gap: 16px !important; }
            .navbar .nav-right { gap: 16px !important; }
            .navbar img { height: 28px !important; }
            .navbar button:not(.ukn-panel button) { font-size: 18px !important; }

            .cart-container { padding: 12px; gap: 16px; }
            .cart-list h1 { font-size: 20px !important; margin-bottom: 16px !important; }
            .cart-list > #globalBackBtn { margin-bottom: 16px; }
            .cart-list > #globalBackBtn .gbb-icon { width: 28px; height: 28px; }

            .cart-toolbar { flex-wrap: wrap; padding: 12px 14px; }
            .select-all { font-size: 13px; gap: 10px; }
            .btn-delete-selected { padding: 7px 10px; font-size: 12px; }

            /* checkbox | picture | details, with the price under the details */
            .cart-item { display: grid; grid-template-columns: 22px 72px minmax(0, 1fr); column-gap: 12px; row-gap: 6px; align-items: start; padding: 12px; margin-bottom: 12px; }
            .cart-item .cart-check { grid-row: 1 / span 2; margin-top: 2px; }
            .cart-item img { grid-row: 1 / span 2; width: 72px; height: 72px; }
            .item-meta { grid-column: 3; }
            .item-title { font-size: 14px; margin-bottom: 4px; }
            .item-subtitle { font-size: 12px; margin-bottom: 4px; }
            .item-price { grid-column: 3; font-size: 15px; }

            .order-summary { padding: 16px; }
            .btn-checkout { padding: 14px; font-size: 13px; }
        }

        /* Small phones */
        @media (max-width: 360px) {
            .cart-item { grid-template-columns: 20px 60px minmax(0, 1fr); column-gap: 10px; }
            .cart-item img { width: 60px; height: 60px; }
            .cart-toolbar { justify-content: flex-start; }
        }
    </style>
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar" style="background-color: rgba(36, 36, 36, 0.50); backdrop-filter: blur(8px); position: fixed; top: 0; left: 0; width: 100%; height: 90px; display: flex; justify-content: space-between; align-items: center; padding: 0 5%; box-sizing: border-box; z-index: 9999;">
        <div class="nav-left" style="display: flex; align-items: center; gap: 30px;">
            <button onclick="window.location.href='./discoverypage.php'" style="background:none; border:none; color:white; font-size:20px; cursor:pointer;"><i class="fa-solid fa-magnifying-glass"></i></button>
            <img src="./images/LOGO.png" style="height: 36px; width: auto; cursor:pointer;" onclick="window.location.href='./index.php'" alt="Logo">
        </div>
        <div class="nav-right" style="display: flex; align-items: center; gap: 24px;">
            <button onclick="window.location.href='./index.php'" style="color:white; background:none; border:none; font-size:20px; cursor:pointer;"><i class="fa-solid fa-house"></i></button>
            <button data-nav-cart onclick="window.location.href='./shoppingcart.php'" style="color:white; background:none; border:none; font-size:20px; cursor:pointer;"><i class="fa-solid fa-bag-shopping"></i></button>
            <button data-nav-profile onclick="window.location.href='./ordermanagement.php'" style="color:white; background:none; border:none; font-size:20px; cursor:pointer;"><i class="fa-regular fa-user"></i></button>
        </div>
    </header>

    <main class="cart-container">
        <section class="cart-list">
            <h1 style="font-size: 24px; letter-spacing: 0.05em; margin: 0 0 24px 0;">SHOPPING CART</h1>

            <div id="cartToolbar" class="cart-toolbar" style="display:none;">
                <label class="select-all">
                    <input type="checkbox" id="selectAll" class="cart-check" aria-label="Select all items">
                    <span id="selectAllLabel">Select all (0)</span>
                </label>
                <button type="button" id="deleteSelectedBtn" class="btn-delete-selected" disabled><i class="fa-regular fa-trash-can"></i> Delete selected</button>
            </div>

            <div id="cartItemsContainer">
                <div class="loader"><i class="fa-solid fa-circle-notch fa-spin"></i> Loading your cart...</div>
            </div>
            <div id="cartEmptyState" style="padding: 40px 20px; text-align:center; color:#666; background: white; border: 1px solid #e5e5e5; border-radius: 6px; display:none;">
                <i class="fa-solid fa-cart-shopping" style="font-size: 40px; color: #ccc; margin-bottom: 16px; display: block;"></i>
                Your cart is empty. Browse items to start shopping.
            </div>
        </section>

        <!-- ORDER SUMMARY -->
        <aside class="order-summary">
            <h2 style="font-size: 16px; letter-spacing: 0.05em; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">ORDER SUMMARY</h2>
            
            <div style="display: flex; justify-content: space-between; margin: 16px 0; font-size: 14px;">
                <span>Selected Items</span> <span id="cartItemsCount">0 of 0</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 14px; color: #666;">
                <span>Shipping Fee</span> <span>Calculated at checkout</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 16px; margin-top: 20px; padding-top: 16px; border-top: 2px solid #eee;">
                <span>ESTIMATED SUBTOTAL</span> <span id="cartEstimatedTotal">₱0.00</span>
            </div>

            <button id="checkoutButton" class="btn-checkout" type="button" disabled>PROCEED TO CHECKOUT</button>
            <p style="font-size: 11px; margin-top: 12px; color: #666; text-align: center;"><i class="fa-solid fa-lock"></i> Secure checkouts - Safe &amp; encrypted payments</p>
            
            <div style="margin-top: 24px; padding: 15px; border: 1px solid #e5e5e5; background: #fffdf6; border-radius: 4px;">
                <p style="font-weight:700; font-size:13px; margin-bottom: 6px;"><i class="fa-regular fa-bookmark"></i> SAVE MORE PIECES</p>
                <p style="font-size: 12px; color: #555; line-height: 1.4;">Items in your cart are not reserved. Checkout now before they are sold out to other thrifters.</p>
            </div>
        </aside>
    </main>

    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/app.js"></script>
    <script>
        const userId = sessionStorage.getItem('currentUserId');
        const token = sessionStorage.getItem('authToken');
        const fullName = sessionStorage.getItem('currentUserFullName');
        
        if (fullName) {
            /* login status label removed from header */
        }

        function authHeader() { 
            return token ? { 'Authorization': 'Bearer ' + token } : {}; 
        }

        let cartItems = [];
        const selectedIds = new Set();      // cart rows ticked for checkout / delete
        let selectionInitialised = false;

        function esc(v) {
            return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function loadCart() {
            if (!userId || !token) {
                window.location.href = './login.php?next=./shoppingcart.php';
                return;
            }

            fetch('/api/cart/user/' + encodeURIComponent(userId), {
                method: 'GET',
                headers: authHeader()
            })
            .then(response => {
                if (!response.ok) throw new Error('Failed to load');
                return response.json();
            })
            .then(data => {
                cartItems = data || [];
                if (!selectionInitialised) {            // everything starts ticked; untick what you don't want yet
                    cartItems.forEach(i => selectedIds.add(Number(i.cartId)));
                    selectionInitialised = true;
                }
                renderCart();
            })
            .catch(error => {
                console.error(error);
                document.getElementById('cartItemsContainer').innerHTML = '';
                document.getElementById('cartEmptyState').style.display = 'block';
            });
        }

        function renderCart() {
            const container = document.getElementById('cartItemsContainer');
            const emptyState = document.getElementById('cartEmptyState');
            const toolbar = document.getElementById('cartToolbar');

            // forget selections for rows that are no longer in the cart
            const present = new Set(cartItems.map(i => Number(i.cartId)));
            Array.from(selectedIds).forEach(id => { if (!present.has(id)) selectedIds.delete(id); });

            if (cartItems.length === 0) {
                container.innerHTML = '';
                emptyState.style.display = 'block';
                toolbar.style.display = 'none';
                updateSummary();
                return;
            }

            emptyState.style.display = 'none';
            toolbar.style.display = 'flex';

            let html = '';
            cartItems.forEach(item => {
                const product = item.product || {};
                const price = parseFloat(product.price || 0);
                const itemImg = product.imagePath || './images/item1.jpg';
                const name = product.itemName || 'Untitled Vintage Piece';
                const checked = selectedIds.has(Number(item.cartId));

                html += `
                    <div class="cart-item${checked ? ' selected' : ''}" id="cart-item-${item.cartId}" data-product-id="${esc(product.productId || '')}" style="cursor:pointer;" title="View item details">
                        <input type="checkbox" class="cart-check item-check" data-cart-id="${item.cartId}" aria-label="Select ${esc(name)}" ${checked ? 'checked' : ''}>
                        <img src="${esc(itemImg)}" alt="${esc(name)}" onerror="this.src='./images/item1.jpg'">
                        <div class="item-meta">
                            <h3 class="item-title">${esc(name)}</h3>
                            <p class="item-subtitle">Size: ${esc(product.size || 'N/A')} &middot; Condition: ${esc(product.itemCondition || 'N/A')}</p>
                            <button class="btn-remove" onclick="removeCartItem(${item.cartId})"><i class="fa-regular fa-trash-can"></i> Remove</button>
                        </div>
                        <div class="item-price">₱${price.toFixed(2)}</div>
                    </div>
                `;
            });

            container.innerHTML = html;
            updateSummary();
        }

        // Totals, select-all state and button labels follow the ticked items
        function updateSummary() {
            const selected = cartItems.filter(i => selectedIds.has(Number(i.cartId)));
            const total = selected.reduce((sum, i) => sum + parseFloat((i.product || {}).price || 0) * (i.quantity || 1), 0);
            const all = cartItems.length;

            document.getElementById('cartItemsCount').textContent = selected.length + ' of ' + all;
            document.getElementById('cartEstimatedTotal').textContent = '₱' + total.toFixed(2);

            // Label follows what is ticked: none -> "Select all (N)", some -> "X of N selected", every item -> "All N selected"
            const label = document.getElementById('selectAllLabel');
            if (selected.length === 0)        label.textContent = 'Select all (' + all + ')';
            else if (selected.length === all) label.textContent = all === 1 ? '1 item selected' : 'All ' + all + ' selected';
            else                              label.textContent = selected.length + ' of ' + all + ' selected';

            const selectAll = document.getElementById('selectAll');
            selectAll.checked = all > 0 && selected.length === all;
            selectAll.indeterminate = selected.length > 0 && selected.length < all;

            const del = document.getElementById('deleteSelectedBtn');
            del.disabled = selected.length === 0;
            del.innerHTML = '<i class="fa-regular fa-trash-can"></i> Delete selected' + (selected.length ? ' (' + selected.length + ')' : '');

            const checkoutBtn = document.getElementById('checkoutButton');
            checkoutBtn.disabled = selected.length === 0;
            checkoutBtn.textContent = selected.length ? 'PROCEED TO CHECKOUT (' + selected.length + ')' : 'PROCEED TO CHECKOUT';

            document.querySelectorAll('.cart-item').forEach(row => {
                const box = row.querySelector('.item-check');
                row.classList.toggle('selected', !!(box && box.checked));
            });
        }

        // Tick / untick one item
        document.getElementById('cartItemsContainer').addEventListener('change', function (e) {
            const box = e.target.closest('.item-check');
            if (!box) return;
            const id = Number(box.dataset.cartId);
            if (box.checked) selectedIds.add(id); else selectedIds.delete(id);
            updateSummary();
        });

        // Select all / none
        document.getElementById('selectAll').addEventListener('change', function () {
            const on = this.checked;
            cartItems.forEach(i => { if (on) selectedIds.add(Number(i.cartId)); else selectedIds.delete(Number(i.cartId)); });
            document.querySelectorAll('.item-check').forEach(box => { box.checked = on; });
            updateSummary();
        });

        // Delete everything that is ticked
        document.getElementById('deleteSelectedBtn').addEventListener('click', function () {
            const ids = Array.from(selectedIds);
            if (!ids.length) return;
            const n = ids.length;
            ukayConfirm('Remove ' + (n === 1 ? 'the selected item' : n + ' selected items') + ' from your cart?', {
                title: 'Delete selected?', confirmText: 'DELETE'
            }).then(function (yes) {
                if (!yes) return;
                Promise.all(ids.map(id =>
                    fetch('/api/cart/' + encodeURIComponent(id), { method: 'DELETE', headers: authHeader() })
                        .then(r => (r.ok ? id : null))
                        .catch(() => null)
                )).then(function (results) {
                    const removed = results.filter(id => id !== null);
                    cartItems = cartItems.filter(i => !removed.includes(Number(i.cartId)));
                    removed.forEach(id => selectedIds.delete(id));
                    renderCart();
                    if (removed.length === n) {
                        ukayToast(n === 1 ? 'Item removed from your cart.' : n + ' items removed from your cart.', { type: 'info' });
                    } else {
                        ukayToast('Some items could not be removed. Please try again.', { type: 'error' });
                    }
                });
            });
        });

        function removeCartItem(cartId) {
            ukayConfirm('Remove this item from your shopping cart?', { title: 'Remove item?', confirmText: 'REMOVE' }).then(function (yes) {
                if (!yes) return;
                fetch('/api/cart/' + encodeURIComponent(cartId), {
                    method: 'DELETE',
                    headers: authHeader()
                })
                .then(response => {
                    if (!response.ok) throw new Error('Deletion failed');
                    // Remove from local tracking state
                    cartItems = cartItems.filter(item => Number(item.cartId) !== Number(cartId));
                    selectedIds.delete(Number(cartId));
                    renderCart();
                    ukayToast('Item removed from your cart.', { type: 'info' });
                })
                .catch(error => {
                    ukayToast('Could not remove item. Please try again.', { type: 'error' });
                    console.error(error);
                });
            });
        }

        // Check out only the ticked items
        document.getElementById('checkoutButton').addEventListener('click', function(e) {
            e.stopPropagation();   // the page-wide handler would send everyone straight to checkout
            const ids = cartItems.filter(i => selectedIds.has(Number(i.cartId))).map(i => Number(i.cartId));
            if (!ids.length) {
                ukayToast('Select at least one item to check out.', { type: 'info' });
                return;
            }
            sessionStorage.setItem('checkoutCartIds', JSON.stringify(ids));
            window.location.href = './checkout.php';
        });

        // Click an item (image, name, price) to open its details
        document.addEventListener('click', function(e) {
            const row = e.target.closest('.cart-item');
            if (!row || e.target.closest('.btn-remove, .cart-check')) return;
            const pid = row.dataset.productId;
            if (pid) window.location.href = './ItemDescription.php?productId=' + encodeURIComponent(pid);
        });

        // Initialize execution on page render tracking
        document.addEventListener('DOMContentLoaded', loadCart);
    </script>
<script src="./js/back-button.js" data-target=".cart-list" data-fallback="./index.php"></script>
<script src="./js/cart-badge.js"></script>
<script src="./js/notifications.js"></script>
</body>
</html>