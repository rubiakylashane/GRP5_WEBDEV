<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Purchases</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; margin: 0; background-color: white; padding-top: 90px; }
        .layout { display: flex; min-height: calc(100vh - 90px); }
        .sidebar { width: 250px; background-color: #faf9ee; padding: 40px 20px; border-right: 1px solid #e5e5e5; box-sizing: border-box; }
        .profile-section { text-align: center; margin-bottom: 40px; }
        .profile-img { width: 80px; height: 80px; border-radius: 50%; border: 2px solid #333; display: flex; justify-content: center; align-items: center; font-size: 40px; margin: 0 auto 15px; background: white; }
        .profile-name { font-weight: 700; font-size: 16px; margin: 0 0 5px; }
        .profile-username { font-size: 12px; color: #666; margin: 0 0 15px; }
        .btn-edit-profile { background: white; border: 1px solid #ccc; padding: 8px 20px; font-size: 12px; font-weight: 600; cursor: pointer; border-radius: 4px; }
        .btn-edit-profile:hover { background: #f5f5f5; }

        /* Edit profile modal */
        .ep-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); display: none; align-items: center; justify-content: center; z-index: 10000; padding: 20px; }
        .ep-overlay.show { display: flex; }
        .ep-modal { background: #fff; width: 100%; max-width: 440px; max-height: 90vh; overflow-y: auto; border-radius: 8px; padding: 28px; box-sizing: border-box; box-shadow: 0 10px 40px rgba(0,0,0,.25); }
        .ep-modal h2 { margin: 0 0 4px; font-size: 20px; }
        .ep-modal .ep-sub { margin: 0 0 20px; font-size: 12px; color: #666; }
        .ep-field { margin-bottom: 14px; }
        .ep-field label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; }
        .ep-field input { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        .ep-field input:focus { outline: none; border-color: #fbce60; box-shadow: 0 0 0 2px #fff3c4; }
        .ep-hint { font-size: 11px; color: #888; margin-top: 4px; }
        .ep-error { background: #fdecea; color: #b3261e; font-size: 12px; padding: 8px 12px; border-radius: 4px; margin-bottom: 14px; display: none; }
        .ep-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .ep-btn { padding: 10px 20px; font-size: 13px; font-weight: 700; border-radius: 4px; cursor: pointer; border: 1px solid #ccc; background: #fff; }
        .ep-btn.primary { background: #fbce60; border-color: #fbce60; }
        .ep-btn:disabled { opacity: .6; cursor: not-allowed; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li { margin-bottom: 20px; }
        .sidebar-menu a { text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 15px; cursor: pointer; }
        .sidebar-menu a.active { color: #000; }
        .sidebar-menu a:hover { color: #f47a55; }
        .main-content { flex: 1; padding: 40px 50px; background: white; }
        .page-title { font-size: 28px; margin: 0 0 5px; }
        .page-subtitle { font-size: 14px; color: #666; margin: 0 0 30px; }
        .tabs { display: flex; border-bottom: 1px solid #e5e5e5; margin-bottom: 30px; }
        .tab { padding: 15px 30px; font-size: 14px; font-weight: 600; color: #333; cursor: pointer; text-align: center; flex: 1; }
        .tab.active { background-color: #fff9e6; border-bottom: 2px solid #fbce60; }
        .tab:hover { background-color: #faf9ee; }
        .order-card { border: 1px solid #e5e5e5; border-radius: 4px; margin-bottom: 20px; }
        .order-header { display: flex; justify-content: space-between; padding: 15px 20px; border-bottom: 1px solid #e5e5e5; font-size: 12px; font-weight: 700; }
        .order-status { color: #f47a55; }
        .order-body { display: flex; padding: 0; }
        .product-details { flex: 1; display: flex; padding: 20px; gap: 20px; border-right: 1px solid #e5e5e5; flex-wrap: wrap; }
        .product-img { width: 100px; height: 100px; object-fit: cover; background: #f5f5f5; }
        .product-info h3 { margin: 0 0 5px; font-size: 14px; }
        .product-info p { font-size: 12px; color: #666; margin: 0 0 5px; }
        .product-price { color: #f47a55; font-weight: 700; margin-top: 15px; }
        .tracking-details { flex: 1.2; padding: 20px; }
        .tracking-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; }
        .tracking-text { font-size: 12px; font-weight: 700; }
        .tracking-number { font-weight: normal; }
        .copy-btn { color: #f47a55; text-decoration: underline; cursor: pointer; margin-left: 10px; }
        .action-buttons { display: flex; gap: 10px; }
        .btn-outline { background: white; border: 1px solid #ccc; padding: 6px 15px; font-size: 12px; cursor: pointer; border-radius: 4px; }
        .btn-outline:hover { background: #f5f5f5; }
        .timeline { display: flex; justify-content: space-between; position: relative; margin-bottom: 20px; }
        .timeline::before { content: ''; position: absolute; top: 15px; left: 10%; right: 10%; height: 2px; background: #e5e5e5; z-index: 1; }
        .timeline-progress { position: absolute; top: 15px; left: 10%; height: 2px; background: #fbce60; z-index: 2; }
        .step { text-align: center; z-index: 3; background: white; width: 25%; }
        .step-icon { width: 30px; height: 30px; border-radius: 50%; background: #e5e5e5; color: white; display: flex; justify-content: center; align-items: center; margin: 0 auto 10px; font-size: 14px; }
        .step.active .step-icon { background: #fbce60; color: black; }
        .step-label { font-size: 10px; font-weight: 700; }
        .status-message { background-color: #faf9ee; padding: 10px 15px; font-size: 12px; border-radius: 4px; }
        .empty-state { text-align: center; padding: 60px 20px; color: #666; }
        .empty-state i { font-size: 48px; margin-bottom: 15px; color: #ccc; }
        .order-date { font-weight: 400; color: #777; }
        .order-status.status-delivered { color: #2e7d32; }
        .order-status.status-cancelled { color: #999; }
        .order-footer { padding: 12px 20px; border-top: 1px solid #e5e5e5; text-align: right; font-size: 13px; }
        .order-footer strong { font-size: 15px; margin-left: 6px; }
        .review-btn { background: #fbce60; border: none; padding: 6px 14px; font-size: 12px; font-weight: 700; cursor: pointer; border-radius: 4px; margin-top: 8px; }

        /* Navbar */
        header.navbar { background-color: rgba(36, 36, 36, 0.50); backdrop-filter: blur(8px); position: fixed; top: 0; left: 0; width: 100%; height: 90px; display: flex; justify-content: space-between; align-items: center; padding: 0 5%; box-sizing: border-box; z-index: 9999; }
        .nav-icon-btn { background:none; border:none; color:white; font-size:20px; cursor:pointer; }
        .toggle-container { display: flex; background-color: rgba(255,255,255,0.2); padding: 3px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.3); margin-right: 12px; }
        .toggle-btn-nav { background: none; color: rgba(255,255,255,0.7); border: none; padding: 6px 20px; font-size: 11px; font-weight: 800; border-radius: 20px; cursor: pointer; }
        .toggle-btn-nav.active { background-color: #ffffff; color: #000000; }
    </style>
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
</head>
<body>

    <header class="navbar">
        <div style="display: flex; align-items: center; gap: 30px;">
            <img src="./images/logo.png" style="height: 36px; width: auto; cursor:pointer;" alt="Logo" onclick="window.location.href='./index.php'">
        </div>
        <div data-notif-mount style="display: flex; align-items: center; gap: 24px;">
            <button class="nav-icon-btn" aria-label="Home" onclick="window.location.href='./index.php'"><i class="fa-solid fa-house"></i></button>
            <button class="nav-icon-btn" aria-label="My account" onclick="window.location.href='./ordermanagement.php'"><i class="fa-regular fa-user"></i></button>
            <button class="nav-icon-btn" aria-label="Cart" onclick="window.location.href='./shoppingcart.php'"><i class="fa-solid fa-bag-shopping"></i></button>
            <button class="nav-icon-btn" aria-label="Contact us" onclick="window.location.href='./contact.php'"><i class="fa-regular fa-envelope"></i></button>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <div class="profile-section">
                <div class="profile-img"><i class="fa-solid fa-user"></i></div>
                <h2 class="profile-name" id="sidebarName">Loading...</h2>
                <p class="profile-username" id="sidebarUsername">@user</p>
                <button type="button" class="btn-edit-profile" id="editProfileBtn"><i class="fa-solid fa-pen"></i> Edit Profile</button>
            </div>
            <ul class="sidebar-menu">
                <li><a class="active"><i class="fa-solid fa-receipt"></i> Orders</a></li>
                <li><a id="editProfileLink"><i class="fa-regular fa-user"></i> Edit Profile</a></li>
                <li><a onclick="window.location.href='./shoppingcart.php'"><i class="fa-solid fa-cart-shopping"></i> My Cart</a></li>
                <li><a onclick="window.location.href='./contact.php'"><i class="fa-regular fa-envelope"></i> Contact Support</a></li>
                <li><a id="logoutSidebarBtn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h1 class="page-title">My Purchases</h1>
            <p class="page-subtitle">Track and manage your orders</p>

            <div class="tabs">
                <div class="tab active" data-status="ALL">ALL</div>
                <div class="tab" data-status="PENDING">PENDING</div>
                <div class="tab" data-status="PACKED">PACKED</div>
                <div class="tab" data-status="SHIPPED">SHIPPED</div>
                <div class="tab" data-status="DELIVERED">DELIVERED</div>
                <div class="tab" data-status="CANCELLED">CANCELLED</div>
            </div>

            <div id="ordersContainer">
                <div class="empty-state"><i class="fa-solid fa-circle-notch fa-spin"></i><p>Loading your orders...</p></div>
            </div>
        </main>
    </div>

    <!-- Edit profile modal -->
    <div class="ep-overlay" id="epOverlay" role="dialog" aria-modal="true" aria-labelledby="epTitle">
        <form class="ep-modal" id="epForm" novalidate>
            <h2 id="epTitle">Edit Profile</h2>
            <p class="ep-sub">Update your account details.</p>
            <div class="ep-error" id="epError"></div>

            <div class="ep-field">
                <label for="epFullName">Full name *</label>
                <input type="text" id="epFullName" maxlength="150" required autocomplete="name">
            </div>
            <div class="ep-field">
                <label for="epEmail">Email *</label>
                <input type="email" id="epEmail" maxlength="150" required autocomplete="email">
            </div>
            <div class="ep-field">
                <label for="epContact">Contact number</label>
                <input type="text" id="epContact" maxlength="30" autocomplete="tel" placeholder="e.g. 0917 123 4567">
            </div>
            <div class="ep-field">
                <label for="epAddress">Address</label>
                <input type="text" id="epAddress" maxlength="255" autocomplete="street-address">
            </div>
            <div class="ep-field">
                <label for="epPassword">New password</label>
                <input type="password" id="epPassword" maxlength="72" autocomplete="new-password" placeholder="Leave blank to keep current">
                <div class="ep-hint">At least 8 characters, with a letter and a number.</div>
            </div>
            <div class="ep-field">
                <label for="epConfirm">Confirm new password</label>
                <input type="password" id="epConfirm" maxlength="72" autocomplete="new-password">
            </div>

            <div class="ep-actions">
                <button type="button" class="ep-btn" id="epCancel">Cancel</button>
                <button type="submit" class="ep-btn primary" id="epSave">Save Changes</button>
            </div>
        </form>
    </div>

    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/app.js"></script>
    <script>
        const userId = sessionStorage.getItem('currentUserId');
        const token = sessionStorage.getItem('authToken');

        if (!userId) {
            window.location.href = './login.php?next=./ordermanagement.php';
        }

        function authHeader() {
            return token ? { 'Authorization': 'Bearer ' + token } : {};
        }

        // Logout: handled by app.js / notify.js (asks for confirmation first)

        function esc(v) {
            return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }
        function money(n) { return '₱' + parseFloat(n || 0).toFixed(2); }
        function formatDate(iso) {
            const d = new Date(iso);
            return isNaN(d) ? '' : d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        // Profile (name shows once, in the sidebar)
        let currentProfile = null;
        const cachedName = sessionStorage.getItem('currentUserFullName');
        if (cachedName) {
            document.getElementById('sidebarName').textContent = cachedName;
            document.getElementById('sidebarUsername').textContent = '@' + (sessionStorage.getItem('currentUserEmail') || '').split('@')[0];
        }
        if (userId) {
            fetch('/api/profile/' + userId, { headers: authHeader() })
                .then(r => r.json())
                .then(user => {
                    currentProfile = user;
                    renderSidebar(user);
                })
                .catch(() => {});
        }

        // ---------- Edit profile ----------
        const epOverlay = document.getElementById('epOverlay');
        const epError = document.getElementById('epError');
        const epSave = document.getElementById('epSave');

        function renderSidebar(user) {
            document.getElementById('sidebarName').textContent = user.fullName || user.email || 'User';
            document.getElementById('sidebarUsername').textContent = '@' + (user.email || '').split('@')[0];
        }

        function showEpError(msg) {
            epError.textContent = msg;
            epError.style.display = msg ? 'block' : 'none';
        }

        function openEditProfile() {
            const u = currentProfile || {};
            document.getElementById('epFullName').value = u.fullName || cachedName || '';
            document.getElementById('epEmail').value = u.email || sessionStorage.getItem('currentUserEmail') || '';
            document.getElementById('epContact').value = u.contactNo || '';
            document.getElementById('epAddress').value = u.address || '';
            document.getElementById('epPassword').value = '';
            document.getElementById('epConfirm').value = '';
            showEpError('');
            epOverlay.classList.add('show');
            document.getElementById('epFullName').focus();
        }

        function closeEditProfile() {
            epOverlay.classList.remove('show');
        }

        document.getElementById('editProfileBtn').addEventListener('click', openEditProfile);
        document.getElementById('editProfileLink').addEventListener('click', openEditProfile);
        document.getElementById('epCancel').addEventListener('click', closeEditProfile);
        epOverlay.addEventListener('click', function (e) { if (e.target === epOverlay) closeEditProfile(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeEditProfile(); });

        document.getElementById('epForm').addEventListener('submit', function (e) {
            e.preventDefault();
            showEpError('');

            const fullName = document.getElementById('epFullName').value.trim();
            const email = document.getElementById('epEmail').value.trim();
            const contactNo = document.getElementById('epContact').value.trim();
            const address = document.getElementById('epAddress').value.trim();
            const password = document.getElementById('epPassword').value;
            const confirm = document.getElementById('epConfirm').value;

            // Client-side checks (the server validates again)
            if (!fullName) return showEpError('Full name is required.');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showEpError('Please enter a valid email address.');
            if (contactNo && !/^[0-9+\-\s()]{7,20}$/.test(contactNo)) return showEpError('Please enter a valid contact number.');
            if (password) {
                if (password.length < 8) return showEpError('Password must be at least 8 characters.');
                if (!/[A-Za-z]/.test(password) || !/\d/.test(password)) return showEpError('Password must contain at least one letter and one number.');
                if (password !== confirm) return showEpError('Passwords do not match.');
            }

            const payload = { fullName: fullName, email: email, contactNo: contactNo, address: address };
            if (password) payload.password = password;

            epSave.disabled = true;
            epSave.textContent = 'Saving...';
            fetch('/api/profile/' + userId, {
                method: 'PUT',
                headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                body: JSON.stringify(payload)
            })
                .then(r => r.text().then(text => {
                    // Success = JSON user; errors come back as plain text
                    if (!r.ok) throw new Error(text || 'Could not update your profile.');
                    return JSON.parse(text);
                }))
                .then(user => {
                    currentProfile = user;
                    sessionStorage.setItem('currentUserFullName', user.fullName || '');
                    sessionStorage.setItem('currentUserEmail', user.email || '');
                    renderSidebar(user);
                    closeEditProfile();
                    ukayToast('Profile updated.', { type: 'success' });
                })
                .catch(err => showEpError(err.message))
                .finally(() => {
                    epSave.disabled = false;
                    epSave.textContent = 'Save Changes';
                });
        });

        // Status helpers
        const STEPS = ['PENDING', 'PACKED', 'SHIPPED', 'DELIVERED'];
        const PROGRESS_WIDTH = ['0%', '27.5%', '52.5%', '77.5%'];   // reaches the centre of each step icon

        function normStatus(s) {
            s = String(s || 'PENDING').toUpperCase();
            return s === 'COMPLETED' ? 'DELIVERED' : s;
        }

        function getStatusMessage(status) {
            if (status === 'PENDING') return 'Your order is being prepared.';
            if (status === 'PACKED') return 'Your order has been packed and is ready for pickup.';
            if (status === 'SHIPPED') return 'Your order is on its way!';
            if (status === 'DELIVERED') return 'Your order has been delivered. Enjoy!';
            if (status === 'CANCELLED') return 'This order was cancelled.';
            return 'Order status: ' + status;
        }

        function getStepIcon(step) {
            if (step === 'PENDING') return '<i class="fa-solid fa-clipboard-list"></i>';
            if (step === 'PACKED') return '<i class="fa-solid fa-box-open"></i>';
            if (step === 'SHIPPED') return '<i class="fa-solid fa-truck"></i>';
            return '<i class="fa-solid fa-check"></i>';
        }

        // Tab filtering
        let allOrders = [];
        let activeTab = 'ALL';

        function filterOrders(orders, status) {
            if (status === 'ALL') return orders;
            return orders.filter(o => normStatus(o.orderStatus || o.status) === status);
        }

        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                activeTab = this.dataset.status;
                renderOrders(filterOrders(allOrders, activeTab));
            });
        });

        function renderOrders(orders) {
            const container = document.getElementById('ordersContainer');
            if (!orders || orders.length === 0) {
                const label = activeTab === 'ALL' ? 'No orders found.' : 'No ' + activeTab.toLowerCase() + ' orders.';
                container.innerHTML = '<div class="empty-state"><i class="fa-solid fa-bag-shopping"></i><p>' + label + '</p></div>';
                return;
            }

            container.innerHTML = '';
            orders.forEach(function (order) {
                const orderId = order.orderId || order.id;
                const status = normStatus(order.orderStatus || order.status);
                const cancelled = status === 'CANCELLED';
                const delivered = status === 'DELIVERED';
                const stepIdx = STEPS.indexOf(status);
                const placed = formatDate(order.orderDate);

                const trackingHtml = cancelled ? '' : `
                    <div class="tracking-header">
                        <div class="tracking-text">
                            Tracking Number<br>
                            <span class="tracking-number" id="track-${orderId}">Loading...</span>
                            <span class="copy-btn" id="copy-${orderId}" style="display:none" onclick="copyTracking('track-${orderId}')">Copy</span>
                        </div>
                    </div>
                    <div class="timeline">
                        <div class="timeline-progress" style="width:${PROGRESS_WIDTH[Math.max(stepIdx, 0)]}"></div>
                        ${STEPS.map((step, i) => `
                            <div class="step ${i <= stepIdx ? 'active' : ''}">
                                <div class="step-icon">${getStepIcon(step)}</div>
                                <div class="step-label">${step}</div>
                            </div>
                        `).join('')}
                    </div>`;

                const card = document.createElement('div');
                card.className = 'order-card';
                card.innerHTML = `
                    <div class="order-header">
                        <span>Order #${esc(orderId)}${placed ? ' <span class="order-date">· ' + esc(placed) + '</span>' : ''}</span>
                        <span class="order-status status-${status.toLowerCase()}">${esc(status)}</span>
                    </div>
                    <div class="order-body">
                        <div class="product-details" id="items-${orderId}">
                            <div style="color:#999; font-size:12px;">Loading items...</div>
                        </div>
                        <div class="tracking-details">
                            ${trackingHtml}
                            <div class="status-message">${esc(getStatusMessage(status))}</div>
                        </div>
                    </div>
                    ${order.totalAmount != null ? `<div class="order-footer">Order total <strong>${money(order.totalAmount)}</strong></div>` : ''}
                `;
                container.appendChild(card);

                // Order items
                fetch('/api/orders/' + orderId + '/items', { headers: authHeader() })
                    .then(r => r.json())
                    .then(items => {
                        const itemsDiv = document.getElementById('items-' + orderId);
                        if (!items || items.length === 0) {
                            itemsDiv.innerHTML = '<div style="color:#999; font-size:12px;">No items</div>';
                            return;
                        }
                        itemsDiv.innerHTML = '';
                        items.forEach(function (item) {
                            const product = item.product || {};
                            const imageUrl = product.imagePath || './images/item1.jpg';
                            const itemDiv = document.createElement('div');
                            itemDiv.style.cssText = 'display:flex;gap:15px;margin-bottom:15px;cursor:pointer;';
                            itemDiv.title = 'View item details';
                            itemDiv.addEventListener('click', function (e) {
                                if (e.target.closest('.review-btn') || !product.productId) return;
                                window.location.href = './ItemDescription.php?productId=' + encodeURIComponent(product.productId);
                            });
                            itemDiv.innerHTML = `
                                <img src="${esc(imageUrl)}" class="product-img" alt="${esc(product.itemName || 'Item')}" onerror="this.src='./images/item1.jpg'">
                                <div class="product-info">
                                    <h3>${esc(product.itemName || 'Product')}</h3>
                                    <p>Size: ${esc(product.size || '—')} · Condition: ${esc(product.itemCondition || '—')}</p>
                                    <p>Qty: ${esc(item.quantity || 1)}</p>
                                    <div class="product-price">${money(item.priceAtPurchase || product.price)}</div>
                                    ${delivered && product.productId ? `<button class="review-btn" onclick="window.location.href='./productreview.php?productId=${encodeURIComponent(product.productId)}&orderId=${encodeURIComponent(orderId)}'">Leave Review</button>` : ''}
                                </div>
                            `;
                            itemsDiv.appendChild(itemDiv);
                        });
                    })
                    .catch(() => {
                        const itemsDiv = document.getElementById('items-' + orderId);
                        if (itemsDiv) itemsDiv.innerHTML = '<div style="color:#999; font-size:12px;">Could not load items.</div>';
                    });

                // Shipment / tracking number
                if (cancelled) return;
                fetch('/api/shipments/order/' + orderId, { headers: authHeader() })
                    .then(r => r.json())
                    .then(shipments => {
                        const trackEl = document.getElementById('track-' + orderId);
                        const copyEl = document.getElementById('copy-' + orderId);
                        const number = shipments && shipments.length > 0 ? shipments[0].trackingNumber : '';
                        if (trackEl) trackEl.textContent = number || 'Not yet assigned';
                        if (copyEl && number) copyEl.style.display = '';   // only offer Copy when there is a number
                    })
                    .catch(() => {
                        const trackEl = document.getElementById('track-' + orderId);
                        if (trackEl) trackEl.textContent = 'Not available';
                    });
            });
        }

        function copyTracking(elemId) {
            const text = document.getElementById(elemId).textContent;
            navigator.clipboard.writeText(text)
                .then(() => ukayToast('Tracking number copied.', { type: 'success' }))
                .catch(() => ukayToast('Could not copy the tracking number.', { type: 'error' }));
        }

        // Load orders (API returns newest first)
        if (userId) {
            fetch('/api/orders/customer/' + userId, { headers: authHeader() })
                .then(r => {
                    if (!r.ok) throw new Error('Failed to load orders');
                    return r.json();
                })
                .then(orders => {
                    allOrders = orders || [];
                    renderOrders(filterOrders(allOrders, activeTab));
                })
                .catch(() => {
                    document.getElementById('ordersContainer').innerHTML =
                        '<div class="empty-state"><i class="fa-solid fa-circle-exclamation"></i><p>Could not load orders. Please try again.</p></div>';
                });
        }
    </script>
<script src="./js/back-button.js" data-target=".main-content" data-fallback="./index.php"></script>
<script src="./js/notifications.js"></script>
</body>
</html>