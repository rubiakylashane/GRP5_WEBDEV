<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="utf-8" />
    <meta name="viewport" content="initial-scale=1, width=device-width" />
    <title>Checkout | Uky Uky</title>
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
        .address-form input, .address-form select { padding:10px; border:1px solid #ddd; border-radius:4px; font-family:'Inter'; font-size:13px; background:#fff; }
        .address-form select:disabled { background:#f5f5f5; color:#999; cursor:not-allowed; }
        .address-form .field-bad { border-color:#d93025; }
        .address-form-error { color:#d93025; font-size:12px; font-weight:600; min-height:0; }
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
        .payment-option.selected { border-color:#fbce60; background:#fffaf0; }
        .pay-panel { display:grid; gap:14px; margin:-2px 0 12px; padding:16px; border:1px solid #fbce60; border-radius:4px; background:#fffdf7; }
        .pay-panel[hidden] { display:none; }
        .pay-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .pay-field { min-width:0; }
        .pay-field label { display:block; font-size:12px; font-weight:700; margin-bottom:6px; }
        .pay-field input { width:100%; padding:11px 12px; border:1px solid #ddd; border-radius:4px; font-family:'Inter'; font-size:14px; background:#fff; }
        .pay-field input:focus { outline:none; border-color:#fbce60; box-shadow:0 0 0 3px rgba(251,206,96,.35); }
        .pay-field.invalid input { border-color:#c0392b; box-shadow:0 0 0 3px rgba(192,57,43,.12); }
        .field-error { font-size:12px; color:#c0392b; margin-top:6px; }
        .field-error:empty { display:none; }
        .card-input-wrap { position:relative; }
        .card-input-wrap input { padding-right:84px; }
        .card-brand { position:absolute; right:12px; top:50%; transform:translateY(-50%); font-size:11px; font-weight:800; letter-spacing:.05em; color:#555; pointer-events:none; }
        .pay-hint { font-size:12px; color:#666; line-height:1.5; }
        .pay-hint i { margin-right:4px; }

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

        /* Order success dialog (matches the site's confirmation notices) */
        #orderSuccessDialog { position:fixed; inset:0; margin:auto; width:min(420px, calc(100% - 32px)); max-height:calc(100% - 32px); overflow:auto; border:0; border-radius:10px; padding:0; background:#fff; color:#111; text-align:left; box-shadow:0 24px 60px rgba(0,0,0,.32); font-family:Inter,Arial,sans-serif; }
        #orderSuccessDialog[open] { animation:orderSuccessIn .28s ease-out; }
        #orderSuccessDialog[open]::backdrop { animation:orderSuccessFade .28s ease-out; }
        #orderSuccessDialog::backdrop { background:rgba(0,0,0,.55); }
        @keyframes orderSuccessIn { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:none; } }
        @keyframes orderSuccessFade { from { opacity:0; } to { opacity:1; } }
        .order-success-bar { height:6px; background:#fbce60; }
        .order-success-body { padding:30px 32px 32px; }
        .order-success-eyebrow { margin:0 0 10px; font-size:11px; font-weight:800; letter-spacing:.16em; color:#8a6a00; }
        #orderSuccessDialog h2 { margin:0 0 10px; font-size:24px; font-weight:800; letter-spacing:.01em; line-height:1.25; }
        #orderSuccessDialog p.order-success-text { margin:0; font-size:14px; line-height:1.65; color:#555; }
        .order-success-number { margin:24px 0 26px; padding:16px 18px; background:#faf9ee; border:1px solid #ece7cf; border-left:4px solid #fbce60; border-radius:6px; overflow-wrap:anywhere; }
        .order-success-number span { display:block; margin-bottom:4px; font-size:10px; font-weight:800; letter-spacing:.14em; color:#777; }
        .order-success-number strong { font-size:22px; font-weight:800; letter-spacing:.04em; color:#111; }
        .order-success-actions { display:grid; gap:10px; }
        #orderSuccessDialog .order-success-link { display:block; padding:14px 16px; border:1px solid #000; border-radius:4px; background:#fff; color:#000; font:800 12px Inter,Arial,sans-serif; letter-spacing:.1em; text-align:center; text-decoration:none; cursor:pointer; transition:background .15s,color .15s,border-color .15s; }
        #orderSuccessDialog .order-success-link:hover { background:#f2f2f2; }
        #orderSuccessDialog .order-success-primary { background:#000; color:#fff; }
        #orderSuccessDialog .order-success-primary:hover, #orderSuccessDialog .order-success-primary:active { background:#fbce60; color:#000; }
        #orderSuccessDialog .order-success-link:focus-visible { outline:2px solid #fbce60; outline-offset:2px; }
        @media (max-width:420px) { .order-success-body { padding:24px 20px 24px; } #orderSuccessDialog h2 { font-size:21px; } }
        @media (prefers-reduced-motion:reduce) { #orderSuccessDialog[open], #orderSuccessDialog[open]::backdrop { animation:none; } }

        /* ---------- RESPONSIVE ---------- */
        .checkout-left, .checkout-right, .item-meta, .address-info, .shipping-label { min-width:0; }
        .item-name, .address-full, .address-name { overflow-wrap:anywhere; }
        .address-form input, .address-form select, .address-select { width:100%; }

        /* Tablet: stack the form sections and the order summary */
        @media (max-width: 900px) {
            .checkout-wrap { flex-direction:column; align-items:stretch; gap:20px; margin:24px auto; }
            .checkout-left { flex:none; width:100%; }
            .checkout-right { flex:none; width:100%; position:static; }
        }

        /* Mobile */
        @media (max-width: 600px) {
            body { padding-top:64px; }
            header { height:64px; padding:0 16px; }
            header > div { gap:14px !important; }
            header img { height:28px !important; }
            .nav-btn { font-size:18px; }

            .checkout-wrap { margin:16px auto 24px; padding:0 12px; gap:16px; }
            .checkout-left { gap:16px; }
            .section-card { padding:16px; }
            .section-title { font-size:13px; margin-bottom:12px; }

            .item-row { gap:12px; padding:12px 0; }
            .item-row img { width:72px; height:72px; }
            .item-name { font-size:13px; }
            .item-price { margin-top:6px; }

            .shipping-option, .payment-option { padding:12px 10px; gap:10px; }
            .shipping-label, .payment-name { font-size:13px; }

            /* 16px inputs stop iOS from zooming the page when a field is tapped */
            .address-form input, .address-form select, .address-select, .voucher-form input, .pay-field input { font-size:16px; }
            .pay-panel { padding:14px 12px; }
            .address-form > div { flex-wrap:wrap; }
            .btn-sm { padding:10px 16px; }

            .summary-total { font-size:15px; }
            .btn-place-order { padding:16px; font-size:13px; }
        }

        /* Small phones */
        @media (max-width: 360px) {
            .checkout-wrap { padding:0 8px; }
            .section-card { padding:14px 12px; }
            .item-row img { width:60px; height:60px; }
            .voucher-form { flex-direction:column; }
            .voucher-form .btn-sm { width:100%; }
            .voucher-applied { flex-wrap:wrap; }
        }
    </style>
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
</head>
<body>

    <!-- Navbar -->
    <header>
        <div style="display:flex;align-items:center;gap:20px;">
            <button class="nav-btn" onclick="window.location.href='./index.php'"><i class="fa-solid fa-magnifying-glass"></i></button>
            <img src="./images/LOGO.png" style="height:36px;cursor:pointer;" alt="Logo" onclick="window.location.href='./index.php'">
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
                    <input type="text" id="addrName" placeholder="Full Name" autocomplete="name">
                    <input type="text" id="addrPhone" placeholder="Contact Number (09XXXXXXXXX)" inputmode="numeric" maxlength="11" autocomplete="tel">
                    <input type="text" id="addrStreet" placeholder="House No. / Street, Subdivision" autocomplete="address-line1">
                    <select id="addrProvince"><option value="">Loading provinces...</option></select>
                    <select id="addrCity" disabled><option value="">Select province first</option></select>
                    <select id="addrBarangay" disabled><option value="">Select city / municipality first</option></select>
                    <input type="text" id="addrZip" placeholder="ZIP Code (4 digits)" inputmode="numeric" maxlength="4" autocomplete="postal-code">
                    <div id="addrFormError" class="address-form-error" role="alert"></div>
                    <div style="display:flex;gap:8px;">
                        <button class="btn-sm btn-yellow" onclick="saveNewAddress()">Save Address</button>
                        <button class="btn-sm btn-outline" onclick="document.getElementById('newAddressForm').style.display='none'; resetAddressForm();">Cancel</button>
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
                <div class="pay-panel" id="gcashPanel" hidden>
                    <div class="pay-field" data-field="gcash">
                        <label for="gcashNumber">GCash mobile number</label>
                        <input type="tel" id="gcashNumber" inputmode="numeric" autocomplete="tel-national" placeholder="0917 123 4567" maxlength="16" aria-describedby="gcashNumberErr">
                        <div class="field-error" id="gcashNumberErr" role="alert"></div>
                    </div>
                    <p class="pay-hint"><i class="fa-solid fa-circle-info"></i> Use the mobile number linked to your GCash account.</p>
                </div>

                <label class="payment-option">
                    <input type="radio" name="payment" value="Card" id="payCard">
                    <span class="payment-name">Credit / Debit Card</span>
                    <i class="fa-solid fa-credit-card" style="font-size:18px;color:#555;"></i>
                </label>
                <div class="pay-panel" id="cardPanel" hidden>
                    <div class="pay-field" data-field="cardNumber">
                        <label for="cardNumber">Card number</label>
                        <div class="card-input-wrap">
                            <input type="text" id="cardNumber" inputmode="numeric" autocomplete="cc-number" placeholder="1234 5678 9012 3456" maxlength="23" aria-describedby="cardNumberErr">
                            <span class="card-brand" id="cardBrandBadge" aria-live="polite"></span>
                        </div>
                        <div class="field-error" id="cardNumberErr" role="alert"></div>
                    </div>
                    <div class="pay-field" data-field="cardName">
                        <label for="cardName">Name on card</label>
                        <input type="text" id="cardName" autocomplete="cc-name" placeholder="JUAN DELA CRUZ" maxlength="60" aria-describedby="cardNameErr">
                        <div class="field-error" id="cardNameErr" role="alert"></div>
                    </div>
                    <div class="pay-row">
                        <div class="pay-field" data-field="cardExpiry">
                            <label for="cardExpiry">Expiry (MM/YY)</label>
                            <input type="text" id="cardExpiry" inputmode="numeric" autocomplete="cc-exp" placeholder="MM/YY" maxlength="5" aria-describedby="cardExpiryErr">
                            <div class="field-error" id="cardExpiryErr" role="alert"></div>
                        </div>
                        <div class="pay-field" data-field="cardCvv">
                            <label for="cardCvv">CVV</label>
                            <input type="password" id="cardCvv" inputmode="numeric" autocomplete="cc-csc" placeholder="123" maxlength="4" aria-describedby="cardCvvErr">
                            <div class="field-error" id="cardCvvErr" role="alert"></div>
                        </div>
                    </div>
                    <p class="pay-hint"><i class="fa-solid fa-lock"></i> Your card number and CVV are only checked on this device. They are never saved or sent to our server.</p>
                </div>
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
        <div class="order-success-bar" aria-hidden="true"></div>
        <div class="order-success-body">
            <p class="order-success-eyebrow">ORDER CONFIRMATION</p>
            <h2 id="orderSuccessTitle">Order Placed Successfully</h2>
            <p class="order-success-text" id="orderSuccessDescription">Thank you for your purchase. Your order has been received and is now being processed. Please keep the order number below for your reference.</p>
            <div class="order-success-number"><span>ORDER NUMBER</span><strong id="orderSuccessNumber"></strong></div>
            <div class="order-success-actions">
                <a class="order-success-link order-success-primary" href="./ordermanagement.php" autofocus>VIEW MY ORDERS</a>
                <a class="order-success-link" href="./index.php">CONTINUE SHOPPING</a>
            </div>
        </div>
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

        // Direct checkout (CHECKOUT on the item page): ?buyNow=<productId>. Only that one item is ordered and
        // nothing is added to the cart. Without it, this page works on the cart as before.
        const buyNowProductId = parseInt(new URLSearchParams(window.location.search).get('buyNow'), 10) || 0;
        function selectionPayload() {
            return buyNowProductId ? { buyNow: { productId: buyNowProductId } }
                                   : { cartIds: cartItems.map(i => Number(i.cartId)) };
        }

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
                body: JSON.stringify(Object.assign({ code: code }, selectionPayload()))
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

        /* ---- Address form: Province -> City / Municipality -> Barangay (same data source as the registration page) ----
           Official Philippine Standard Geographic Code (PSGC) API. If it can't be reached, the affected
           dropdowns turn into normal text boxes so an address can still be added. */
        const PSGC_API = 'https://psgc.gitlab.io/api';
        const NCR_CODE = '130000000';
        const psgcCache = {};
        const ADDR_IDS = { province: 'addrProvince', city: 'addrCity', barangay: 'addrBarangay' };
        const ADDR_TEXT = {
            province: ['Select province', 'Province'],
            city: ['Select city / municipality', 'City / Municipality'],
            barangay: ['Select barangay', 'Barangay']
        };
        let provincesLoaded = false;

        function addrEl(key) { return document.getElementById(ADDR_IDS[key]); }

        async function psgcGet(path) {
            if (psgcCache[path]) return psgcCache[path];
            const res = await fetch(PSGC_API + path);
            if (!res.ok) throw new Error('PSGC ' + res.status);
            const data = await res.json();
            if (!Array.isArray(data) || !data.length) throw new Error('PSGC empty');
            psgcCache[path] = data;
            return data;
        }

        function lockAddrSelect(key, text) {
            const sel = addrEl(key);
            if (!sel || sel.tagName !== 'SELECT') return;
            sel.innerHTML = '';
            sel.add(new Option(text, ''));
            sel.value = '';
            sel.disabled = true;
        }

        function fillAddrSelect(key, items) {
            const sel = addrEl(key);
            sel.innerHTML = '';
            sel.add(new Option(ADDR_TEXT[key][0], ''));
            items.slice().sort((x, y) => x.name.localeCompare(y.name)).forEach(function (item) {
                const opt = new Option(item.name, item.name);
                opt.dataset.code = item.code;
                sel.add(opt);
            });
            sel.disabled = false;
        }

        function addrCode(key) {
            const sel = addrEl(key);
            const opt = sel && sel.selectedOptions ? sel.selectedOptions[0] : null;
            return opt ? (opt.dataset.code || '') : '';
        }

        // The address service can't be reached: this dropdown (and the ones after it) become text boxes
        function addrManualEntry(fromKey) {
            const order = ['province', 'city', 'barangay'];
            order.slice(order.indexOf(fromKey)).forEach(function (key) {
                const old = addrEl(key);
                if (!old || old.tagName !== 'SELECT') return;
                const input = document.createElement('input');
                input.type = 'text';
                input.id = ADDR_IDS[key];
                input.placeholder = ADDR_TEXT[key][1];
                old.replaceWith(input);
            });
        }

        async function loadAddrProvinces() {
            try {
                const provinces = await psgcGet('/provinces.json');
                // Metro Manila has no provinces in PSGC (it is made of districts), so list it as its own entry
                const list = provinces.map(function (p) { return { code: p.code, name: p.name }; });
                list.push({ code: NCR_CODE, name: 'Metro Manila (NCR)' });
                fillAddrSelect('province', list);
                provincesLoaded = true;
            } catch (e) {
                addrManualEntry('province');
            }
        }

        async function loadAddrCities() {
            const code = addrCode('province');
            lockAddrSelect('city', 'Loading cities / municipalities...');
            lockAddrSelect('barangay', 'Select city / municipality first');
            try {
                const path = code === NCR_CODE
                    ? '/regions/' + NCR_CODE + '/cities-municipalities.json'
                    : '/provinces/' + code + '/cities-municipalities.json';
                fillAddrSelect('city', await psgcGet(path));
            } catch (e) {
                addrManualEntry('city');
            }
        }

        async function loadAddrBarangays() {
            const code = addrCode('city');
            lockAddrSelect('barangay', 'Loading barangays...');
            try {
                fillAddrSelect('barangay', await psgcGet('/cities-municipalities/' + code + '/barangays.json'));
            } catch (e) {
                addrManualEntry('barangay');
            }
        }

        document.getElementById('addrProvince').addEventListener('change', function () {
            if (this.tagName !== 'SELECT') return;
            if (!this.value) {
                lockAddrSelect('city', 'Select province first');
                lockAddrSelect('barangay', 'Select city / municipality first');
                return;
            }
            loadAddrCities();
        });
        // the city box can be replaced by a text box, so listen on the form and check which field changed
        document.getElementById('newAddressForm').addEventListener('change', function (e) {
            if (e.target.id !== 'addrCity' || e.target.tagName !== 'SELECT') return;
            if (!e.target.value) {
                lockAddrSelect('barangay', 'Select city / municipality first');
                return;
            }
            loadAddrBarangays();
        });
        document.getElementById('addrPhone').addEventListener('input', function () { this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11); });
        document.getElementById('addrZip').addEventListener('input', function () { this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4); });

        function setAddrError(msg, fieldId) {
            document.querySelectorAll('#newAddressForm .field-bad').forEach(function (el) { el.classList.remove('field-bad'); });
            document.getElementById('addrFormError').textContent = msg || '';
            const el = fieldId && document.getElementById(fieldId);
            if (el) { el.classList.add('field-bad'); el.focus(); }
        }

        function resetAddressForm() {
            ['addrName', 'addrPhone', 'addrStreet', 'addrZip'].forEach(function (id) { document.getElementById(id).value = ''; });
            if (addrEl('province').tagName === 'SELECT') {
                addrEl('province').value = '';
                lockAddrSelect('city', 'Select province first');
                lockAddrSelect('barangay', 'Select city / municipality first');
            } else {
                ['province', 'city', 'barangay'].forEach(function (k) { if (addrEl(k)) addrEl(k).value = ''; });
            }
            setAddrError('');
        }

        function showNewAddressForm() {
            document.getElementById('newAddressForm').style.display = 'flex';
            const nameEl = document.getElementById('addrName');
            if (!nameEl.value && fullName) nameEl.value = fullName;
            if (!provincesLoaded && addrEl('province').tagName === 'SELECT') loadAddrProvinces();
        }

        function saveNewAddress() {
            const v = function (id) { return document.getElementById(id).value.trim(); };
            // Every field is required, same rules as creating an account
            if (!v('addrName')) { setAddrError('Full name is required.', 'addrName'); return; }
            if (!/^09\d{9}$/.test(v('addrPhone'))) { setAddrError('Contact number must contain 11 digits and start with 09.', 'addrPhone'); return; }
            if (!v('addrStreet')) { setAddrError('House no. / street is required.', 'addrStreet'); return; }
            if (!v('addrProvince')) { setAddrError('Please select a province.', 'addrProvince'); return; }
            if (!v('addrCity')) { setAddrError('Please select a city / municipality.', 'addrCity'); return; }
            if (!v('addrBarangay')) { setAddrError('Please select a barangay.', 'addrBarangay'); return; }
            if (!/^\d{4}$/.test(v('addrZip'))) { setAddrError('ZIP code must be 4 digits.', 'addrZip'); return; }
            setAddrError('');

            const body = {
                userId: userId,
                recipientName: v('addrName'),
                phone: v('addrPhone'),
                // same format the registration page saves: street, Brgy. X, city, province
                streetAddress: [v('addrStreet'), 'Brgy. ' + v('addrBarangay').replace(/^brgy\.?\s*/i, ''), v('addrCity'), v('addrProvince')].join(', '),
                zipCode: v('addrZip'),
                isDefault: addresses.length === 0
            };
            fetch('/api/addresses/user/' + userId, {
                method: 'POST',
                headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                body: JSON.stringify(body)
            })
            .then(r => r.ok ? r.json() : r.text().then(function (txt) {
                let m = 'Could not save address. Please try again.';
                try { const j = JSON.parse(txt); m = j.message || j.error || m; } catch (e) {}
                return Promise.reject(m);
            }))
            .then(addr => {
                addresses.push(addr);
                selectedAddressId = addr.addressId || addr.id;
                document.getElementById('newAddressForm').style.display = 'none';
                resetAddressForm();
                renderAddresses();
            })
            .catch(err => setAddrError(typeof err === 'string' ? err : 'Could not save address. Please try again.'));
        }

        // Load the items to check out: the single "buy now" product, or the cart
        if (buyNowProductId) {
            fetch('/api/products/' + buyNowProductId)
                .then(r => r.ok ? r.json() : Promise.reject())
                .then(product => {
                    if (!product || product.status !== 'AVAILABLE' || Number(product.stockQuantity) < 1) {
                        document.getElementById('checkoutItems').innerHTML = '<div class="empty-cart">This item is no longer available. <a href="./index.php">Continue shopping</a></div>';
                        document.getElementById('placeOrderBtn').disabled = true;
                        return;
                    }
                    cartItems = [{ cartId: null, quantity: 1, product: product }];
                    renderCheckoutItems();
                    updateSummary();
                })
                .catch(() => {
                    document.getElementById('checkoutItems').innerHTML = '<div class="empty-cart">Could not load this item.</div>';
                    document.getElementById('placeOrderBtn').disabled = true;
                });
        } else {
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
        }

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

        // ================= Payment: GCash + card =================
        // The card number / CVV are validated here in the browser only. The server only ever receives
        // the card type, last 4 digits and expiry; GCash sends the mobile number.
        const $id = function (x) { return document.getElementById(x); };
        const onlyDigits = function (s) { return String(s || '').replace(/\D/g, ''); };

        function cardBrandOf(num) {
            if (/^4/.test(num)) return { name: 'Visa', label: 'VISA', lengths: [13, 16, 19], cvv: 3 };
            if (/^(5[1-5]|222[1-9]|22[3-9]\d|2[3-6]\d\d|27[01]\d|2720)/.test(num)) return { name: 'Mastercard', label: 'MASTERCARD', lengths: [16], cvv: 3 };
            if (/^3[47]/.test(num)) return { name: 'American Express', label: 'AMEX', lengths: [15], cvv: 4 };
            if (/^35(2[89]|[3-8]\d)/.test(num)) return { name: 'JCB', label: 'JCB', lengths: [16, 17, 18, 19], cvv: 3 };
            return null;
        }
        function luhnOk(num) {
            let sum = 0, dbl = false;
            for (let i = num.length - 1; i >= 0; i--) {
                let d = num.charCodeAt(i) - 48;
                if (dbl) { d *= 2; if (d > 9) d -= 9; }
                sum += d; dbl = !dbl;
            }
            return sum % 10 === 0;
        }
        function normalizeGcash(raw) {
            let d = onlyDigits(raw);
            if (d.startsWith('63') && d.length === 12) d = '0' + d.slice(2);   // +63 917 ... -> 0917 ...
            return d;
        }

        // Each validator returns an error message, or '' when the value is fine.
        const validators = {
            gcash: function () {
                const v = $id('gcashNumber').value.trim();
                if (!v) return 'Enter your GCash mobile number.';
                if (!/^09\d{9}$/.test(normalizeGcash(v))) return 'Enter a valid 11-digit mobile number, e.g. 0917 123 4567.';
                return '';
            },
            cardNumber: function () {
                const num = onlyDigits($id('cardNumber').value);
                if (!num) return 'Enter your card number.';
                const b = cardBrandOf(num);
                if (!b) return 'We accept Visa, Mastercard, American Express and JCB cards.';
                if (b.lengths.indexOf(num.length) === -1) return b.name + ' card numbers have ' + b.lengths.join(' or ') + ' digits.';
                if (!luhnOk(num)) return 'This card number is not valid. Please check for typos.';
                return '';
            },
            cardName: function () {
                const v = $id('cardName').value.trim();
                if (!v) return 'Enter the name shown on your card.';
                if (!/^[A-Za-zÀ-ÿ][A-Za-zÀ-ÿ .'\-]+$/.test(v) || v.replace(/[^A-Za-zÀ-ÿ]/g, '').length < 2) return 'Use letters only (no numbers or symbols).';
                return '';
            },
            cardExpiry: function () {
                const v = $id('cardExpiry').value.trim();
                const m = /^(\d{2})\/(\d{2})$/.exec(v);
                if (!v) return 'Enter the expiry date.';
                if (!m) return 'Enter the expiry as MM/YY.';
                const month = Number(m[1]), year = 2000 + Number(m[2]);
                if (month < 1 || month > 12) return 'Month must be between 01 and 12.';
                const now = new Date(), cy = now.getFullYear(), cm = now.getMonth() + 1;
                if (year < cy || (year === cy && month < cm)) return 'This card has expired.';
                if (year > cy + 20) return 'This expiry year looks too far ahead.';
                return '';
            },
            cardCvv: function () {
                const v = $id('cardCvv').value;
                const b = cardBrandOf(onlyDigits($id('cardNumber').value));
                const need = b ? b.cvv : 0;
                if (!v) return 'Enter the CVV.';
                if (!/^\d+$/.test(v)) return 'The CVV is digits only.';
                if (need ? v.length !== need : (v.length < 3 || v.length > 4)) return 'The CVV should be ' + (need || '3 or 4') + ' digits.';
                return '';
            }
        };
        const fieldInputs = { gcash: 'gcashNumber', cardNumber: 'cardNumber', cardName: 'cardName', cardExpiry: 'cardExpiry', cardCvv: 'cardCvv' };
        const touched = {};

        function showFieldError(key, msg) {
            const input = $id(fieldInputs[key]);
            const wrap = input.closest('.pay-field');
            wrap.classList.toggle('invalid', !!msg);
            input.setAttribute('aria-invalid', msg ? 'true' : 'false');
            $id(fieldInputs[key] + 'Err').textContent = msg;
        }
        function checkField(key) { const msg = validators[key](); showFieldError(key, msg); return msg === ''; }

        // Keeps the caret in the right place while the text gets re-formatted
        function reformat(input, formatter) {
            const before = input.value, pos = input.selectionStart;
            const digitsBeforeCaret = onlyDigits(before.slice(0, pos)).length;
            input.value = formatter(before);
            if (document.activeElement !== input) return;
            let seen = 0, newPos = 0;
            while (newPos < input.value.length && seen < digitsBeforeCaret) { if (/\d/.test(input.value[newPos])) seen++; newPos++; }
            input.setSelectionRange(newPos, newPos);
        }
        function formatCard(v) {
            const d = onlyDigits(v).slice(0, 19);
            if (/^3[47]/.test(d)) return [d.slice(0, 4), d.slice(4, 10), d.slice(10, 15)].filter(Boolean).join(' ');   // Amex: 4-6-5
            return (d.match(/.{1,4}/g) || []).join(' ');
        }
        function formatExpiry(v) {
            let d = onlyDigits(v).slice(0, 4);
            if (d.length === 1 && d > '1') d = '0' + d;                      // 4 -> 04
            return d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
        }
        function formatGcash(v) {
            let d = onlyDigits(v);
            if (d.startsWith('63') && d.length > 11) d = '0' + d.slice(2);
            d = d.slice(0, 11);
            return [d.slice(0, 4), d.slice(4, 7), d.slice(7, 11)].filter(Boolean).join(' ');
        }

        function updatePaymentUI() {
            const method = document.querySelector('input[name="payment"]:checked')?.value;
            $id('gcashPanel').hidden = method !== 'GCash';
            $id('cardPanel').hidden = method !== 'Card';
            document.querySelectorAll('.payment-option').forEach(function (l) {
                l.classList.toggle('selected', l.querySelector('input').checked);
            });
        }

        (function initPayment() {
            document.querySelectorAll('input[name="payment"]').forEach(function (r) { r.addEventListener('change', updatePaymentUI); });
            updatePaymentUI();

            const formatters = { gcashNumber: formatGcash, cardNumber: formatCard, cardExpiry: formatExpiry };
            Object.keys(fieldInputs).forEach(function (key) {
                const input = $id(fieldInputs[key]);
                input.addEventListener('input', function () {
                    if (formatters[input.id]) reformat(input, formatters[input.id]);
                    if (input.id === 'cardCvv') input.value = onlyDigits(input.value).slice(0, 4);
                    if (input.id === 'cardNumber') {
                        const b = cardBrandOf(onlyDigits(input.value));
                        $id('cardBrandBadge').textContent = b ? b.label : '';
                        if (touched.cardCvv) checkField('cardCvv');   // the CVV length depends on the card type
                    }
                    if (touched[key]) checkField(key);
                });
                input.addEventListener('blur', function () { if (input.value !== '') { touched[key] = true; checkField(key); } });
            });
        })();

        // Validates the chosen payment method. Returns { method, label, extra } or null (and focuses the first bad field).
        function collectPayment() {
            const method = document.querySelector('input[name="payment"]:checked')?.value || 'Cash on Delivery';
            let keys = [];
            if (method === 'GCash') keys = ['gcash'];
            if (method === 'Card') keys = ['cardNumber', 'cardName', 'cardExpiry', 'cardCvv'];

            let firstBad = null;
            keys.forEach(function (k) { touched[k] = true; if (!checkField(k) && !firstBad) firstBad = k; });
            if (firstBad) {
                const el = $id(fieldInputs[firstBad]);
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el.focus({ preventScroll: true });
                ukayToast('Please fix the highlighted payment details.', { type: 'error' });
                return null;
            }

            if (method === 'GCash') {
                const mobile = normalizeGcash($id('gcashNumber').value);
                return { method: method, label: 'GCash (' + mobile.slice(0, 4) + ' *** ' + mobile.slice(-4) + ')', extra: { gcashNumber: mobile } };
            }
            if (method === 'Card') {
                const num = onlyDigits($id('cardNumber').value), b = cardBrandOf(num), exp = $id('cardExpiry').value.split('/');
                return {
                    method: method,
                    label: b.name + ' card ending ' + num.slice(-4),
                    extra: { cardBrand: b.name, cardLast4: num.slice(-4), cardExpMonth: Number(exp[0]), cardExpYear: 2000 + Number(exp[1]) }
                };
            }
            return { method: method, label: method, extra: {} };
        }

        // Place order
        function placeOrder() {
            if (!cartItems || cartItems.length === 0) { alert('Your cart is empty.'); return; }

            const pay = collectPayment();
            if (!pay) return;
            const paymentMethod = pay.method;
            const shippingOption = document.querySelector('input[name="shipping"]:checked')?.value || 'standard';

            let shippingAddress = '';
            if (selectedAddressId && addresses.length > 0) {
                const addr = addresses.find(a => (a.addressId || a.id) === selectedAddressId);
                if (addr) {
                    shippingAddress = [addr.recipientName || '', addr.phone || '', addr.streetAddress || addr.fullAddress || addr.address || ''].filter(Boolean).join(', ');
                }
            }

            if (!shippingAddress) {
                // an address typed into the form but not saved yet does not count: it must be saved first
                alert('Please select or add a shipping address.');
                return;
            }

            ukayConfirm('Your order will be placed with ' + pay.label + '. Do you want to continue?', {
                title: 'Place order?',
                confirmText: 'PLACE ORDER',
                cancelText: 'REVIEW ORDER'
            }).then(function (yes) {
                if (yes) submitOrder(shippingAddress, paymentMethod, shippingOption, pay.extra);
            });
        }

        function submitOrder(shippingAddress, paymentMethod, shippingOption, paymentExtra) {
            const btn = document.getElementById('placeOrderBtn');
            btn.disabled = true;
            btn.textContent = 'Placing Order...';

            const payload = {
                shippingAddress: shippingAddress,
                paymentMethod: paymentMethod,
                shippingOption: shippingOption,
            };
            Object.assign(payload, selectionPayload());         // order exactly what is shown here (the buy-now item, or the cart rows)
            Object.assign(payload, paymentExtra || {});         // GCash number, or card type / last 4 / expiry (never the full card)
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
                ['cardNumber', 'cardName', 'cardExpiry', 'cardCvv'].forEach(function (id) { $id(id).value = ''; });   // wipe card details
                btn.textContent = 'ORDER PLACED';
                const orderNumber = order.orderNo || order.orderId || order.id;   // the customer's own order number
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