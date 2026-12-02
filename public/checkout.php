<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="initial-scale=1, width=device-width" />
    <title>Checkout - Ukay Ukay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #faf9ee; padding-top: 90px; }

        /* Navbar */
        header { background-color: rgba(36,36,36,0.50); backdrop-filter: blur(8px); position: fixed; top: 0; left: 0; width: 100%; height: 90px; display: flex; justify-content: space-between; align-items: center; padding: 0 5%; z-index: 9999; }
        .nav-btn { background:none; border:none; color:white; font-size:20px; cursor:pointer; }
        .toggle-wrap { display:flex; background-color:rgba(255,255,255,0.2); padding:3px; border-radius:30px; border:1px solid rgba(255,255,255,0.3); }
        .toggle-btn { background:none; color:rgba(255,255,255,0.7); border:none; padding:6px 20px; font-size:11px; font-weight:800; border-radius:20px; cursor:pointer; }
        .toggle-btn.active { background:#fff; color:#000; }

        /* Layout */
        .checkout-wrap { display:flex; gap:30px; max-width:1200px; margin:40px auto; padding:0 20px; align-items:flex-start; }
        .checkout-left { flex:2; display:flex; flex-direction:column; gap:24px; }
        .checkout-right { flex:1; position:sticky; top:110px; }

        /* Sections */
        .section-card { background:white; border:1px solid #e5e5e5; border-radius:6px; padding:24px; }
        .section-title { font-size:14px; font-weight:800; letter-spacing:0.05em; margin-bottom:16px; text-transform:uppercase; }

        /* Address */
        .address-row { display:flex; align-items:flex-start; gap:16px; }
        .address-row i { margin-top:3px; color:#666; }
        .address-info { flex:1; }
        .address-name { font-weight:700; font-size:15px; }
        .address-phone { font-size:13px; color:#555; margin:4px 0; }
        .address-full { font-size:13px; color:#555; }
        .address-select { margin-top:12px; width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; font-family:'Inter'; font-size:13px; }
        .address-form { margin-top:14px; display:none; flex-direction:column; gap:10px; }
        .address-form input { padding:10px; border:1px solid #ddd; border-radius:4px; font-family:'Inter'; font-size:13px; }
        .btn-sm { padding:8px 16px; border:none; border-radius:4px; font-size:12px; font-weight:700; cursor:pointer; }
        .btn-yellow { background:#fbce60; color:#000; }
        .btn-outline { background:white; border:1px solid #ccc; color:#333; }

        /* Items */
        .item-row { display:flex; gap:16px; padding:16px 0; border-top:1px solid #eee; align-items:flex-start; }
        .item-row:first-of-type { border-top:none; }
        .item-row img { width:90px; height:90px; object-fit:cover; background:#f5f5f5; flex-shrink:0; }
        .item-meta { flex:1; }
        .item-name { font-weight:700; font-size:14px; }
        .item-detail { font-size:12px; color:#666; margin-top:4px; }
        .item-price { color:#f47a55; font-weight:700; margin-top:8px; }
        .item-remove { background:none; border:none; color:#f47a55; font-size:12px; text-decoration:none; cursor:pointer; }

        /* Shipping */
        .shipping-option { display:flex; align-items:center; gap:12px; padding:12px; border:1px solid #e5e5e5; border-radius:4px; cursor:pointer; }
        .shipping-option input[type=radio] { accent-color:#fbce60; }
        .shipping-label { flex:1; }
        .shipping-fee { font-weight:700; }

        /* Payment */
        .payment-option { display:flex; align-items:center; gap:12px; padding:12px; border:1px solid #e5e5e5; border-radius:4px; cursor:pointer; margin-bottom:8px; }
        .payment-option input[type=radio] { accent-color:#fbce60; }
        .payment-name { flex:1; font-size:14px; font-weight:600; }

        /* Summary */
        .summary-line { display:flex; justify-content:space-between; font-size:14px; margin-bottom:12px; }
        .summary-total { display:flex; justify-content:space-between; font-size:16px; font-weight:800; margin-top:16px; padding-top:16px; border-top:2px solid #e5e5e5; }
        .btn-place-order { width:100%; padding:15px; background:#fbce60; border:none; font-weight:800; font-size:14px; cursor:pointer; margin-top:16px; border-radius:4px; letter-spacing:0.05em; }
        .btn-place-order:hover { background:#e0b034; }
        .btn-place-order:disabled { background:#ccc; cursor:not-allowed; }
        /* Voucher */
        .voucher-box { margin: 4px 0 14px; padding-top: 14px; border-top: 1px dashed #ddd; }
        .voucher-label { font-size:12px; font-weight:800; letter-spacing:0.05em; text-transform:uppercase; margin-bottom:8px; display:block; }
        .voucher-form { display:flex; gap:8px; }
        .voucher-form input { flex:1; min-width:0; padding:10px; border:1px solid #ddd; border-radius:4px; font-family:'Inter'; font-size:13px; text-transform:uppercase; letter-spacing:0.04em; }
        .voucher-form input:focus { outline:none; border-color:#fbce60; box-shadow:0 0 0 3px rgba(251,206,96,.35); }
        .voucher-form .btn-sm:disabled { opacity:.5; cursor:not-allowed; }
        .voucher-applied { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:10px 12px; border:1px solid #fbce60; background:#fff8e1; border-radius:4px; font-size:13px; }
        .voucher-msg { font-size:12px; margin-top:8px; min-height:0; }
        .voucher-msg.error { color:#c0392b; }
        .voucher-msg.ok { color:#2e7d32; }
        .discount-line { color:#2e7d32; font-weight:700; }
        .secure-note { display:flex; align-items:center; gap:8px; font-size:11px; color:#666; margin-top:10px; }

        .loader { text-align:center; padding:30px; color:#666; }
        .empty-cart { text-align:center; padding:40px; }

        /* Order success dialog */
        #orderSuccessDialog { position:fixed; inset:0; margin:auto; width:min(420px, calc(100% - 32px)); max-height:calc(100% - 32px); overflow:auto; border:0; border-radius:12px; padding:32px 24px; background:#faf9ee; color:#171717; text-align:center; box-shadow:0 16px 60px rgba(0,0,0,.25); }
        #orderSuccessDialog::backdrop { background:rgba(0,0,0,.6); }
        .order-success-icon { display:grid; place-items:center; width:68px; height:68px; margin:0 auto 20px; border-radius:50%; background:#fbce60; font-size:30px; }
        #orderSuccessDialog h2 { font-size:22px; line-height:1.3; margin-bottom:12px; }
        #orderSuccessDialog p { font-size:14px; line-height:1.6; color:#555; }
        .order-success-number { background:#efede2; padding:14px; margin:20px 0; border-radius:6px; overflow-wrap:anywhere; }
        .order-success-number span { display:block; font-size:11px; letter-spacing:1px; margin-bottom:6px; }
        .order-success-number strong { font-size:20px; }
        #orderSuccessDialog .order-success-link { display:block; padding:14px 10px; margin-top:10px; border:1px solid #171717; border-radius:4px; font-size:13px; font-weight:700; text-decoration:none; color:#171717; }
        #orderSuccessDialog .order-success-primary { background:#171717; color:white; }
        #orderSuccessDialog .order-success-link:focus-visible { outline:3px solid #b58100; outline-offset:3px; }
    </style>
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
</head>
<body>

    <!-- Navbar -->
    <header>
        <div style="display:flex;align-items:center;gap:20px;">
            <button class="nav-btn" onclick="window.location.href='./index.php'"><i class="fa-solid fa-magnifying-glass"></i></button>
            <img src="./images/logo.png" style="height:36px;cursor:pointer;" alt="Logo" onclick="window.location.href='./index.php'">
        </div>
        <div data-notif-mount style="display:flex;align-items:center;gap:20px;">
            <button class="nav-btn" onclick="window.location.href='./index.php'"><i class="fa-solid fa-house"></i></button>
            <button data-nav-cart class="nav-btn" onclick="window.location.href='./shoppingcart.php'"><i class="fa-solid fa-bag-shopping"></i></button>
            <button data-nav-profile class="nav-btn" onclick="window.location.href='./ordermanagement.php'"><i class="fa-regular fa-user"></i></button>
        </div>
    </header>

    <div class="checkout-wrap">

        <!-- LEFT COLUMN -->
        <div class="checkout-left">

            <!-- Shipping Address -->
            <div class="section-card">
                <div class="section-title"><i class="fa-solid fa-location-dot"></i> Shipping Address</div>
                <div id="addressDisplay">
                    <div class="loader"><i class="fa-solid fa-circle-notch fa-spin"></i> Loading address...</div>
                </div>
                <div id="newAddressForm" class="address-form">
                    <input type="text" id="addrName" placeholder="Full Name">
                    <input type="text" id="addrPhone" placeholder="Phone Number">
                    <input type="text" id="addrStreet" placeholder="Street, Barangay, City, Province">
                    <input type="text" id="addrZip" placeholder="ZIP Code">
                    <div style="display:flex;gap:8px;">
                        <button class="btn-sm btn-yellow" onclick="saveNewAddress()">Save Address</button>
                        <button class="btn-sm btn-outline" onclick="document.getElementById('newAddressForm').style.display='none'">Cancel</button>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="section-card">
                <div class="section-title"><i class="fa-solid fa-box"></i> Items You Checked Out</div>
                <div id="checkoutItems">
                    <div class="loader"><i class="fa-solid fa-circle-notch fa-spin"></i> Loading cart items...</div>
                </div>
            </div>

            <!-- Shipping Option -->
            <div class="section-card">
                <div class="section-title"><i class="fa-solid fa-truck"></i> Shipping Option</div>
                <label class="shipping-option">
                    <input type="radio" name="shipping" value="standard" checked>
                    <div class="shipping-label">
                        <div style="font-weight:700;">Standard Shipping</div>
                        <div style="font-size:12px;color:#666;">Ships within 1-2 days</div>
                    </div>
                    <div class="shipping-fee">₱49.00</div>
                </label>
                <label class="shipping-option" style="margin-top:8px;">
                    <input type="radio" name="shipping" value="express">
                    <div class="shipping-label">
                        <div style="font-weight:700;">Express Shipping</div>
                        <div style="font-size:12px;color:#666;">Ships same day</div>
                    </div>
                    <div class="shipping-fee">₱99.00</div>
                </label>
            </div>

            <!-- Payment Method -->
            <div class="section-card">
                <div class="section-title"><i class="fa-solid fa-credit-card"></i> Payment Method</div>
                <label class="payment-option">
                    <input type="radio" name="payment" value="GCash" id="payGcash">
                    <span class="payment-name">GCash</span>
                    <i class="fa-solid fa-mobile-screen" style="font-size:18px;color:#007aff;"></i>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="PayMaya" id="payMaya">
                    <span class="payment-name">PayMaya</span>
                    <i class="fa-solid fa-wallet" style="font-size:18px;color:#00a650;"></i>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="Card" id="payCard">
                    <span class="payment-name">Credit / Debit Card</span>
                    <i class="fa-solid fa-credit-card" style="font-size:18px;color:#555;"></i>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="Cash on Delivery" id="payCod" checked>
                    <span class="payment-name">Cash on Delivery</span>
                    <i class="fa-solid fa-money-bill-wave" style="font-size:18px;color:#4caf50;"></i>
                </label>
            </div>

        </div>

        <!-- RIGHT COLUMN: Summary -->
        <div class="checkout-right">
            <div class="section-card">
                <div class="section-title">Order Summary</div>
                <div class="summary-line"><span>Items (<span id="summaryCount">0</span>)</span><span id="summaryItems">₱0.00</span></div>
                <div class="summary-line"><span>Shipping</span><span id="summaryShipping">₱49.00</span></div>
                <div class="summary-line discount-line" id="discountLine" style="display:none;"><span>Voucher discount</span><span id="summaryDiscount">-₱0.00</span></div>
                <div class="voucher-box">
                    <label class="voucher-label" for="voucherInput"><i class="fa-solid fa-ticket"></i> Voucher code</label>
                    <div class="voucher-form" id="voucherForm">
                        <input type="text" id="voucherInput" placeholder="Enter code" maxlength="30" autocomplete="off">
                        <button type="button" class="btn-sm btn-yellow" id="voucherApplyBtn" onclick="applyVoucher()">APPLY</button>
                    </div>
                    <div class="voucher-applied" id="voucherApplied" style="display:none;">
                        <span><i class="fa-solid fa-circle-check" style="color:#2e7d32;"></i> <b id="voucherAppliedCode"></b> applied</span>
                        <button type="button" class="item-remove" onclick="removeVoucher()">Remove</button>
                    </div>
                    <div class="voucher-msg" id="voucherMsg" role="status"></div>
                </div>
                <div class="summary-total">
                    <span>ESTIMATED TOTAL</span><span id="summaryTotal">₱0.00</span>
                </div>
                <button id="placeOrderBtn" class="btn-place-order" onclick="placeOrder()">
                    <i class="fa-solid fa-bag-shopping"></i> PLACE ORDER
                </button>
                <div class="secure-note"><i class="fa-solid fa-lock"></i> Secure checkouts · Safe &amp; encrypted payments</div>
            </div>

            <div class="section-card" style="margin-top:16px;">
                <p style="font-weight:700;font-size:13px;"><i class="fa-regular fa-bookmark"></i> SAVE MORE PIECES</p>
                <p style="font-size:12px;color:#666;margin-top:8px;">Items in your cart are not reserved. Checkout now before they're gone.</p>
            </div>
        </div>

    </div>

    <dialog id="orderSuccessDialog" aria-labelledby="orderSuccessTitle" aria-describedby="orderSuccessDescription">
        <div class="order-success-icon" aria-hidden="true"><i class="fa-solid fa-check"></i></div>
        <h2 id="orderSuccessTitle">ORDER PLACED SUCCESSFULLY!</h2>
        <p id="orderSuccessDescription">Thank you for shopping with Ukay Ukay! Your order has been successfully placed.</p>
        <div class="order-success-number"><span>ORDER NUMBER</span><strong id="orderSuccessNumber"></strong></div>
        <a class="order-success-link order-success-primary" href="./ordermanagement.php" autofocus>VIEW MY ORDERS</a>
        <a class="order-success-link" href="./index.php">CONTINUE SHOPPING</a>
    </dialog>

    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/app.js"></script>
    <script>
        if (!sessionStorage.getItem('currentUserId')) {
            window.location.href = './login.php?next=./checkout.php';
        }

        const userId = sessionStorage.getItem('currentUserId');
        const token = sessionStorage.getItem('authToken');
        const fullName = sessionStorage.getItem('currentUserFullName');

        function authHeader() { return token ? { 'Authorization': 'Bearer ' + token } : {}; }

        let cartItems = [];
        let addresses = [];
        let selectedAddressId = null;
        let shippingFee = 49;
        let appliedVoucher = null;   // { code, discountAmount } - the amount always comes from the server

        // Update summary totals
        function updateSummary() {
            const subtotal = cartItems.reduce((sum, item) => {
                return sum + (parseFloat(item.product?.price || 0) * (item.quantity || 1));
            }, 0);
            // The voucher only discounts the items, never the shipping
            const discount = appliedVoucher ? Math.min(Number(appliedVoucher.discountAmount) || 0, subtotal) : 0;
            const total = subtotal - discount + shippingFee;
            document.getElementById('discountLine').style.display = discount > 0 ? 'flex' : 'none';
            document.getElementById('summaryDiscount').textContent = '-₱' + discount.toFixed(2);
            document.getElementById('summaryCount').textContent = cartItems.length;
            document.getElementById('summaryItems').textContent = '₱' + subtotal.toFixed(2);
            document.getElementById('summaryShipping').textContent = '₱' + shippingFee.toFixed(2);
            document.getElementById('summaryTotal').textContent = '₱' + Math.max(0, total).toFixed(2);
        }

        // ---------- Voucher ----------
        function setVoucherMsg(text, kind) {
            const el = document.getElementById('voucherMsg');
            el.textContent = text || '';
            el.className = 'voucher-msg' + (kind ? ' ' + kind : '');
        }

        function renderVoucher() {
            document.getElementById('voucherForm').style.display = appliedVoucher ? 'none' : 'flex';
            document.getElementById('voucherApplied').style.display = appliedVoucher ? 'flex' : 'none';
            document.getElementById('voucherAppliedCode').textContent = appliedVoucher ? appliedVoucher.code : '';
        }

        // Asks the server what this code is worth for the items shown on this page
        function validateVoucher(code) {
            return fetch('/api/vouchers/validate', {
                method: 'POST',
                headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                body: JSON.stringify({ code: code, cartIds: cartItems.map(i => Number(i.cartId)) })
            }).then(r => r.ok ? r.json() : r.text().then(t => { throw new Error(t || 'Could not apply this voucher.'); }));
        }

        function applyVoucher() {
            const input = document.getElementById('voucherInput');
            const btn = document.getElementById('voucherApplyBtn');
            const code = input.value.trim().toUpperCase();
            if (!code) { setVoucherMsg('Please enter a voucher code.', 'error'); return; }
            if (!cartItems.length) { setVoucherMsg('Your cart is empty.', 'error'); return; }
            btn.disabled = true;
            setVoucherMsg('Checking code...');
            validateVoucher(code)
                .then(v => {
                    appliedVoucher = { code: v.code, discountAmount: v.discountAmount };
                    input.value = '';
                    renderVoucher();
                    updateSummary();
                    setVoucherMsg('You save ₱' + Number(v.discountAmount).toFixed(2) + (v.description ? ' - ' + v.description : '.'), 'ok');
                })
                .catch(err => setVoucherMsg(err.message || 'Could not apply this voucher.', 'error'))
                .finally(() => { btn.disabled = false; });
        }

        function removeVoucher() {
            appliedVoucher = null;
            renderVoucher();
            updateSummary();
            setVoucherMsg('');
        }

        // The cart changed (item removed): the discount may be different now, so ask the server again
        function refreshVoucher() {
            if (!appliedVoucher) return;
            const code = appliedVoucher.code;
            if (!cartItems.length) { removeVoucher(); return; }
            validateVoucher(code)
                .then(v => { appliedVoucher = { code: v.code, discountAmount: v.discountAmount }; updateSummary(); setVoucherMsg('You save ₱' + Number(v.discountAmount).toFixed(2) + '.', 'ok'); })
                .catch(err => { removeVoucher(); setVoucherMsg(code + ' was removed: ' + (err.message || 'no longer valid.'), 'error'); });
        }

        document.getElementById('voucherInput').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); applyVoucher(); }
        });

        // Shipping option change
        document.querySelectorAll('input[name="shipping"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                shippingFee = this.value === 'express' ? 99 : 49;
                updateSummary();
            });
        });

        // Load addresses
        fetch('/api/addresses/user/' + userId, { headers: authHeader() })
            .then(r => r.ok ? r.json() : [])
            .then(data => {
                addresses = data || [];
                renderAddresses();
            })
            .catch(() => renderAddresses());

        function renderAddresses() {
            const container = document.getElementById('addressDisplay');
            if (!addresses || addresses.length === 0) {
                container.innerHTML = `
                    <p style="color:#666;font-size:13px;margin-bottom:12px;">No saved address found.</p>
                    <button class="btn-sm btn-yellow" onclick="showNewAddressForm()"><i class="fa-solid fa-plus"></i> Add Address</button>
                `;
                return;
            }
            const defaultAddr = addresses.find(a => a.isDefault) || addresses[0];
            selectedAddressId = defaultAddr.addressId || defaultAddr.id;

            let html = '';
            addresses.forEach(function(addr) {
                const isSelected = (addr.addressId || addr.id) === selectedAddressId;
                html += `
                    <div class="address-row" style="margin-bottom:12px;padding:10px;border:1px solid ${isSelected ? '#fbce60' : '#e5e5e5'};border-radius:4px;cursor:pointer;" onclick="selectAddress(${addr.addressId || addr.id})">
                        <i class="fa-solid fa-location-dot" style="margin-top:3px;color:${isSelected ? '#fbce60' : '#666'};"></i>
                        <div class="address-info">
                            <div class="address-name">${addr.recipientName || fullName || 'User'} ${isSelected ? '<span style="background:#fbce60;padding:2px 6px;font-size:10px;border-radius:3px;margin-left:6px;">Selected</span>' : ''}</div>
                            <div class="address-phone">${addr.phone || addr.contactNo || ''}</div>
                            <div class="address-full">${addr.streetAddress || addr.fullAddress || addr.address || ''}</div>
                        </div>
                    </div>
                `;
            });
            html += `<button class="btn-sm btn-outline" style="margin-top:8px;" onclick="showNewAddressForm()"><i class="fa-solid fa-plus"></i> Add New Address</button>`;
            container.innerHTML = html;
        }

        function selectAddress(id) {
            selectedAddressId = id;
            renderAddresses();
        }

        function showNewAddressForm() {
            document.getElementById('newAddressForm').style.display = 'flex';
        }

        function saveNewAddress() {
            const body = {
                userId: userId,
                recipientName: document.getElementById('addrName').value,
                phone: document.getElementById('addrPhone').value,
                streetAddress: document.getElementById('addrStreet').value,
                zipCode: document.getElementById('addrZip').value,
                isDefault: addresses.length === 0
            };
            if (!body.streetAddress) { alert('Please enter a street address.'); return; }
            fetch('/api/addresses/user/' + userId, {
                method: 'POST',
                headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                body: JSON.stringify(body)
            })
            .then(r => r.ok ? r.json() : Promise.reject('Failed to save address'))
            .then(addr => {
                addresses.push(addr);
                selectedAddressId = addr.addressId || addr.id;
                document.getElementById('newAddressForm').style.display = 'none';
                renderAddresses();
            })
            .catch(() => alert('Could not save address. Please try again.'));
        }

        // Load cart items
        fetch('/api/cart/user/' + userId, { headers: authHeader() })
            .then(r => r.ok ? r.json() : [])
            .then(data => {
                cartItems = data || [];
                // Only the items ticked in the cart (if the user came from there)
                try {
                    const picked = JSON.parse(sessionStorage.getItem('checkoutCartIds') || 'null');
                    if (Array.isArray(picked)) {
                        const keep = new Set(picked.map(Number));
                        cartItems = cartItems.filter(i => keep.has(Number(i.cartId)));
                    }
                } catch (e) {}
                renderCheckoutItems();
                updateSummary();
            })
            .catch(() => {
                document.getElementById('checkoutItems').innerHTML = '<div class="empty-cart">Could not load cart items.</div>';
            });

        function renderCheckoutItems() {
            const container = document.getElementById('checkoutItems');
            if (!cartItems || cartItems.length === 0) {
                container.innerHTML = '<div class="empty-cart"><i class="fa-solid fa-cart-shopping" style="font-size:32px;color:#ccc;"></i><p style="margin-top:10px;">Your cart is empty. <a href="./index.php">Continue shopping</a></p></div>';
                document.getElementById('placeOrderBtn').disabled = true;
                return;
            }
            let html = '';
            cartItems.forEach(function(item) {
                const product = item.product || {};
                const imageUrl = product.imagePath || './images/item1.jpg';
                const price = parseFloat(product.price || 0);
                html += `
                    <div class="item-row" data-product-id="${product.productId || ''}" style="cursor:pointer;" title="View item details">
                        <img src="${imageUrl}" alt="${product.itemName || 'Item'}" onerror="this.src='./images/item1.jpg'">
                        <div class="item-meta">
                            <div class="item-name">${product.itemName || 'Item'}</div>
                            <div class="item-detail">Size: ${product.size || '—'} · Condition: ${product.itemCondition || '—'}</div>
                            <div class="item-detail">Qty: ${item.quantity || 1}</div>
                            <div class="item-price">₱${price.toFixed(2)}</div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        }

        // Click an item to open its details
        document.addEventListener('click', function(e) {
            const row = e.target.closest('.item-row');
            if (!row || e.target.closest('.item-remove')) return;
            const pid = row.dataset.productId;
            if (pid) window.location.href = './ItemDescription.php?productId=' + encodeURIComponent(pid);
        });

        function removeFromCart(cartId) {
            ukayConfirm('Remove this item from your cart?', { title: 'Remove item?', confirmText: 'REMOVE' }).then(function (yes) {
                if (!yes) return;
                fetch('/api/cart/' + cartId, { method: 'DELETE', headers: authHeader() })
                    .then(r => {
                        if (!r.ok) throw new Error('Remove failed');
                        cartItems = cartItems.filter(i => i.cartId !== cartId);
                        renderCheckoutItems();
                        updateSummary();
                        refreshVoucher();
                        ukayToast('Item removed from your cart.', { type: 'info' });
                    })
                    .catch(() => ukayToast('Could not remove item. Please try again.', { type: 'error' }));
            });
        }

        // Place order
        function placeOrder() {
            if (!cartItems || cartItems.length === 0) { alert('Your cart is empty.'); return; }

            const paymentMethod = document.querySelector('input[name="payment"]:checked')?.value || 'Cash on Delivery';
            const shippingOption = document.querySelector('input[name="shipping"]:checked')?.value || 'standard';

            let shippingAddress = '';
            if (selectedAddressId && addresses.length > 0) {
                const addr = addresses.find(a => (a.addressId || a.id) === selectedAddressId);
                if (addr) {
                    shippingAddress = [addr.recipientName || '', addr.phone || '', addr.streetAddress || addr.fullAddress || addr.address || ''].filter(Boolean).join(', ');
                }
            }

            if (!shippingAddress) {
                const manualAddr = document.getElementById('addrStreet')?.value?.trim();
                if (manualAddr) {
                    shippingAddress = manualAddr;
                } else {
                    alert('Please select or add a shipping address.');
                    return;
                }
            }

            ukayConfirm('Your order will be placed with ' + paymentMethod + '. Do you want to continue?', {
                title: 'Place order?',
                confirmText: 'PLACE ORDER',
                cancelText: 'REVIEW ORDER'
            }).then(function (yes) {
                if (yes) submitOrder(shippingAddress, paymentMethod, shippingOption);
            });
        }

        function submitOrder(shippingAddress, paymentMethod, shippingOption) {
            const btn = document.getElementById('placeOrderBtn');
            btn.disabled = true;
            btn.textContent = 'Placing Order...';

            const payload = {
                shippingAddress: shippingAddress,
                paymentMethod: paymentMethod,
                shippingOption: shippingOption,
                cartIds: cartItems.map(i => Number(i.cartId))   // order exactly what is shown here
            };
            if (appliedVoucher) payload.voucherCode = appliedVoucher.code;   // the server re-checks it and works out the discount

            fetch('/api/orders/checkout/' + userId, {
                method: 'POST',
                headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                body: JSON.stringify(payload)
            })
            .then(r => {
                if (!r.ok) return r.text().then(t => { throw new Error(t || 'Order failed'); });
                return r.json();
            })
            .then(order => {
                sessionStorage.removeItem('checkoutCartIds');
                btn.textContent = 'ORDER PLACED';
                const orderNumber = order.orderId || order.id;
                document.getElementById('orderSuccessNumber').textContent = orderNumber ? '#' + orderNumber : 'See My Orders';
                const dialog = document.getElementById('orderSuccessDialog');
                dialog.addEventListener('cancel', function (event) {
                    event.preventDefault();
                    window.location.href = './ordermanagement.php';
                }, { once: true });
                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                } else {
                    window.location.href = './ordermanagement.php';
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> PLACE ORDER';
                alert('Could not place order: ' + (err.message || 'Please try again.'));
            });
        }
    </script>
<script src="./js/back-button.js" data-target=".checkout-wrap" data-offset="4px -14px 0 0" data-fallback="./shoppingcart.php"></script>
<script src="./js/cart-badge.js"></script>
<script src="./js/notifications.js"></script>
</body>
</html>