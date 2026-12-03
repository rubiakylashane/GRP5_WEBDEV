<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs | Ukay Ukay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./css/homepage.css">
    <link rel="stylesheet" href="./css/faqs.css">
    <link rel="stylesheet" href="./css/ui-consistency.css">
</head>
<body class="faq-page">

    <header class="navbar solid-bg">
        <div class="nav-left">
            <a href="./index.php"><img src="./images/logo.png" alt="Ukay Ukay" class="brand-logo"></a>
        </div>
        <div class="nav-right">
            <a href="./index.php" class="icon-btn" aria-label="Home"><i class="fa-solid fa-house"></i></a>
            <a data-nav-cart href="./shoppingcart.php" class="icon-btn" aria-label="Cart"><i class="fa-solid fa-bag-shopping"></i></a>
            <a data-nav-profile href="./ordermanagement.php" class="icon-btn" aria-label="My account"><i class="fa-regular fa-user"></i></a>
        </div>
    </header>

    <div class="faq-layout">
        <aside class="faq-sidebar">
            <h3>HELP CENTER</h3>
            <ul class="faq-menu">
                <li><button type="button" class="active" data-cat="all"><i class="fa-solid fa-circle-question"></i> All Questions</button></li>
                <li><button type="button" data-cat="started"><i class="fa-solid fa-circle-info"></i> Getting Started</button></li><li><button type="button" data-cat="shop"><i class="fa-solid fa-bag-shopping"></i> Shopping &amp; Cart</button></li><li><button type="button" data-cat="order"><i class="fa-solid fa-receipt"></i> Orders &amp; Tracking</button></li><li><button type="button" data-cat="pay"><i class="fa-solid fa-truck"></i> Payment &amp; Shipping</button></li><li><button type="button" data-cat="account"><i class="fa-solid fa-user"></i> My Account</button></li><li><button type="button" data-cat="support"><i class="fa-solid fa-envelope"></i> Reviews &amp; Support</button></li>
            </ul>
        </aside>

        <main class="faq-main">
            <h1 class="page-title">Frequently Asked Questions</h1>
            <p class="page-subtitle">Quick answers about shopping, orders and your account on Ukay Ukay</p>

            <div class="faq-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="faqSearch" placeholder="Search questions..." aria-label="Search questions">
            </div>

            <div class="faq-tabs" id="faqTabs">
                <button type="button" class="faq-tab active" data-cat="all">ALL</button>
                <button type="button" class="faq-tab" data-cat="started">Getting Started</button><button type="button" class="faq-tab" data-cat="shop">Shopping &amp; Cart</button><button type="button" class="faq-tab" data-cat="order">Orders &amp; Tracking</button><button type="button" class="faq-tab" data-cat="pay">Payment &amp; Shipping</button><button type="button" class="faq-tab" data-cat="account">My Account</button><button type="button" class="faq-tab" data-cat="support">Reviews &amp; Support</button>
            </div>

            <div id="faqList">
<section class="faq-section" data-cat="started">
<div class="faq-section-title"><i class="fa-solid fa-circle-info"></i> GETTING STARTED</div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Do I need an account to shop?</button><div class="faq-a">You can browse the homepage and the collection as a guest. To add items to your cart, check out, view your purchases, or see your profile, you need to log in or <a href="./REGISTRATION.php">create an account</a>. After logging in, we bring you back to where you were going.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I create an account?</button><div class="faq-a">Click <strong>Register</strong> and fill in your full name, email and password. Contact number and address are optional. Your password must be <strong>8 to 72 characters</strong> with at least one letter and one number. Every new account is a customer account.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">What is Ukay Ukay?</button><div class="faq-a">An online thrift shop of handpicked, one-of-a-kind pieces. We don&rsquo;t mass produce and we don&rsquo;t restock, so each item you see is the only one we have.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">I can&rsquo;t log in. What should I do?</button><div class="faq-a">Check your email and password. If you see <em>&ldquo;This account has been suspended&rdquo;</em>, your account is currently disabled. Please <a href="./contact.php">contact support</a> so we can help.</div></div>
</section>
<section class="faq-section" data-cat="shop">
<div class="faq-section-title"><i class="fa-solid fa-bag-shopping"></i> SHOPPING &AMP; CART</div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I find an item?</button><div class="faq-a">Use the search icon in the top bar, browse the New Arrivals on the homepage, or open <a href="./discoverypage.php">Browse Collection</a> to filter by category such as Tops, Bottoms, Outerwear, Bags and Accessories. Open any item to see its size, condition, colour and description.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Why can I only buy one of an item?</button><div class="faq-a">Each piece is unique, so stock is usually one. If an item is already in your cart or sold out, you&rsquo;ll see a message such as <em>&ldquo;This item is out of stock&rdquo;</em> or <em>&ldquo;This item is no longer available&rdquo;</em>.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I add or remove things in my cart?</button><div class="faq-a">Click <strong>Add to Cart</strong> on an item page. Open your cart from the bag icon in the top bar to review it, remove items, and choose which ones to check out.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Does adding to my cart reserve the item?</button><div class="faq-a">No. An item is only yours once you place the order. Someone else can buy it first, so check out soon if you love it.</div></div>
</section>
<section class="faq-section" data-cat="order">
<div class="faq-section-title"><i class="fa-solid fa-receipt"></i> ORDERS &AMP; TRACKING</div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I place an order?</button><div class="faq-a"><ol><li>Add items to your cart.</li><li>Open the cart and click <strong>Checkout</strong>.</li><li>Choose or add a shipping address.</li><li>Pick a shipping option and payment method.</li><li>Place your order.</li></ol>Your order starts as <strong>Pending</strong>.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">What do the order statuses mean?</button><div class="faq-a"><ul><li><strong>Pending</strong>: we received your order and are preparing it.</li><li><strong>Packed</strong>: packed and ready for pickup by the courier.</li><li><strong>Shipped</strong>: on its way to you.</li><li><strong>Delivered</strong>: it has arrived.</li><li><strong>Cancelled</strong>: the order was cancelled.</li></ul></div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Where can I see my orders and tracking number?</button><div class="faq-a">Click the user icon to open <a href="./ordermanagement.php">My Purchases</a>. Filter by status using the tabs (All, Pending, Packed, Shipped, Delivered, Cancelled). Each order shows a progress bar and its tracking number once one is assigned, with a Copy button.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Can I cancel my order?</button><div class="faq-a">Yes, but only while the order is still <strong>Pending</strong>. Open <a href="./ordermanagement.php">My Purchases</a> and click <strong>Cancel order</strong> on that order. After it is packed it can no longer be cancelled, so send us a message through <a href="./contact.php">Contact Us</a> with your order number and we&rsquo;ll help. Cancelled items go back to stock, and any voucher you used is returned to you.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How will I know when my order status changes?</button><div class="faq-a">You&rsquo;ll get a notification. Look for the bell icon in the top bar; the number shows how many are unread. Click a notification to jump to the related page.</div></div>
</section>
<section class="faq-section" data-cat="pay">
<div class="faq-section-title"><i class="fa-solid fa-truck"></i> PAYMENT &AMP; SHIPPING</div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">What payment methods are accepted?</button><div class="faq-a">GCash, Credit / Debit Card, and Cash on Delivery. Cash on Delivery is selected by default at checkout.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How much is shipping and how long does it take?</button><div class="faq-a"><strong>Standard Shipping</strong> is &#8369;49.00 and ships within 1&ndash;2 days. <strong>Express Shipping</strong> is &#8369;99.00 and ships the same day. The shipping fee is added to your total at checkout.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Can I save my shipping address?</button><div class="faq-a">Yes. Addresses you add at checkout are saved to your account, and your first one becomes your default, so you don&rsquo;t have to retype it next time.</div></div>
</section>
<section class="faq-section" data-cat="account">
<div class="faq-section-title"><i class="fa-solid fa-user"></i> MY ACCOUNT</div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I edit my profile or change my password?</button><div class="faq-a">Open <a href="./ordermanagement.php">My Purchases</a> and click <strong>Edit Profile</strong> in the sidebar. You can update your name, email, contact number, address and password. Leave the password blank to keep your current one.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Can I use an email that is already registered?</button><div class="faq-a">No. Each email can only belong to one account. If you see <em>&ldquo;Email is already registered&rdquo;</em>, use a different email or log in to the existing account.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I log out?</button><div class="faq-a">Click <strong>Logout</strong> in the My Purchases sidebar and confirm.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Who can see my profile?</button><div class="faq-a">Only you (and the shop admins who manage accounts). Profiles are private.</div></div>
</section>
<section class="faq-section" data-cat="support">
<div class="faq-section-title"><i class="fa-solid fa-envelope"></i> REVIEWS &AMP; SUPPORT</div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I leave a review?</button><div class="faq-a">After an order is <strong>Delivered</strong>, a <strong>Leave Review</strong> button appears under each item in My Purchases. You can only review items you bought, and once per product.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">How do I contact the shop?</button><div class="faq-a">Use <a href="./contact.php">Contact Us</a>. Choose a topic (General, Order, Product, Account, Feedback or Other) and send your message. If you&rsquo;re logged in, our reply is saved to your account and you&rsquo;ll get a notification.</div></div>
<div class="faq-item"><button type="button" class="faq-q" aria-expanded="false">Where do I find replies to my messages?</button><div class="faq-a">On the Contact Us page, your message history shows each message, its status and our reply.</div></div>
</section>
            </div>

            <div class="faq-empty" id="faqEmpty"><i class="fa-solid fa-circle-question"></i><p>No questions match your search.</p></div>

            <div class="faq-cta">
                <div><strong>Still need help?</strong><span>Send us a message and we&rsquo;ll get back to you.</span></div>
                <a href="./contact.php">CONTACT US</a>
            </div>
        </main>
    </div>

    <script>
    (function () {
        var cat = 'all', term = '';
        var items = document.querySelectorAll('.faq-item');
        var sections = document.querySelectorAll('.faq-section');

        function apply() {
            var shown = 0;
            sections.forEach(function (sec) {
                var inCat = cat === 'all' || sec.dataset.cat === cat;
                var any = 0;
                sec.querySelectorAll('.faq-item').forEach(function (it) {
                    var match = inCat && (!term || it.textContent.toLowerCase().indexOf(term) !== -1);
                    it.style.display = match ? '' : 'none';
                    if (match) any++;
                });
                sec.style.display = any ? '' : 'none';
                shown += any;
            });
            document.getElementById('faqEmpty').style.display = shown ? 'none' : 'block';
        }

        function setCat(c) {
            cat = c;
            document.querySelectorAll('[data-cat]').forEach(function (b) {
                if (b.tagName === 'BUTTON') b.classList.toggle('active', b.dataset.cat === c);
            });
            apply();
        }

        document.querySelectorAll('.faq-tab, .faq-menu button').forEach(function (b) {
            b.addEventListener('click', function () { setCat(b.dataset.cat); });
        });

        document.getElementById('faqSearch').addEventListener('input', function () {
            term = this.value.trim().toLowerCase();
            if (term && cat !== 'all') setCat('all'); else apply();
            if (term) items.forEach(function (it) { if (it.style.display !== 'none') toggle(it, true); });
        });

        function toggle(it, open) {
            var isOpen = open === undefined ? !it.classList.contains('open') : open;
            it.classList.toggle('open', isOpen);
            it.querySelector('.faq-q').setAttribute('aria-expanded', isOpen);
        }

        document.querySelectorAll('.faq-q').forEach(function (q) {
            q.addEventListener('click', function () { toggle(q.parentNode); });
        });

        // /faqs.php#orders-style deep links are not needed; optional ?q= search
        var m = location.search.match(/[?&]q=([^&]+)/);
        if (m) { var s = document.getElementById('faqSearch'); s.value = decodeURIComponent(m[1].replace(/\+/g, ' ')); s.dispatchEvent(new Event('input')); }
    })();
    </script>
    <script src="./js/back-button.js" data-target=".faq-main" data-fallback="./index.php"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/cart-badge.js"></script>
<script src="./js/notifications.js"></script>
</body>
</html>