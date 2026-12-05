/* "Our Story" pop-up on the homepage.
   Opens when the LEARN MORE button inside .our-story-section is clicked.
   (The button still links to faqs.php, so it keeps working if JavaScript is off.)
   Guests (not logged in) are asked to log in first. After logging in they come back to the
   homepage and the story opens automatically (index.php?story=1). */
(function () {
    'use strict';

    var overlay = null;
    var lastFocus = null;

    var CSS = '' +
        '.os-overlay{position:fixed;inset:0;z-index:20000;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(0,0,0,.55);backdrop-filter:blur(5px);font-family:Inter,Arial,sans-serif}' +
        '.os-overlay.os-open{display:flex}' +
        '.os-box{position:relative;display:flex;flex-direction:column;width:100%;max-width:700px;max-height:90vh;background:#fff;border-top:4px solid #fbce60;border-radius:4px;box-shadow:0 16px 40px rgba(0,0,0,.3);color:#222}' +
        '.os-close{position:absolute;top:12px;right:12px;z-index:2;width:34px;height:34px;border:0;border-radius:4px;background:rgba(255,255,255,.9);font-size:26px;line-height:32px;color:#444;cursor:pointer;padding:0}' +
        '.os-close:hover{background:#f2f2f2;color:#000}' +
        '.os-scroll{overflow-y:auto}' +
        '.os-gallery{display:grid;grid-template-columns:repeat(3,1fr);gap:2px;background:#f3f3f3}' +
        '.os-gallery img{display:block;width:100%;height:150px;object-fit:cover}' +
        '.os-body{padding:24px 32px 8px}' +
        '.os-body h2{margin:0 0 4px;font-size:20px;font-weight:800;letter-spacing:.04em;color:#111}' +
        '.os-tag{margin:0 0 16px;font-size:13px;font-weight:600;color:#c2410c}' +
        '.os-body p{margin:0 0 12px;font-size:14px;line-height:1.7;color:#444}' +
        '.os-body h3{margin:22px 0 10px;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#111}' +
        '.os-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}' +
        '.os-card{padding:14px 16px;background:#faf9ee;border-left:3px solid #fbce60;border-radius:2px}' +
        '.os-card strong{display:block;margin-bottom:4px;font-size:13px;color:#111}' +
        '.os-card span{font-size:13px;line-height:1.55;color:#555}' +
        '.os-steps{margin:0;padding:0;list-style:none;counter-reset:s}' +
        '.os-steps li{position:relative;margin:0 0 10px;padding-left:34px;font-size:13.5px;line-height:1.55;color:#444;counter-increment:s}' +
        '.os-steps li::before{content:counter(s);position:absolute;left:0;top:0;width:22px;height:22px;border-radius:50%;background:#fbce60;color:#000;font-size:12px;font-weight:700;line-height:22px;text-align:center}' +
        '.os-steps b{color:#111}' +
        '.os-quote{margin:22px 0 4px;padding:14px 16px;border-top:1px solid #eee;border-bottom:1px solid #eee;text-align:center;font-size:14px;font-weight:700;color:#111}' +
        '.os-foot{display:flex;gap:10px;padding:16px 32px 22px}' +
        '.os-btn{flex:1;display:block;padding:12px;border:1px solid #111;border-radius:4px;background:#fff;color:#111;font:700 13px Inter,Arial,sans-serif;letter-spacing:.04em;text-align:center;text-decoration:none;cursor:pointer;transition:background-color .2s,color .2s}' +
        '.os-btn:hover{background:#111;color:#fff}' +
        '.os-btn.os-primary{border-color:#fbce60;background:#fbce60;color:#000}' +
        '.os-btn.os-primary:hover{background:#f5c34f;color:#000}' +
        'body.os-lock{overflow:hidden}' +
        '@media(max-width:560px){.os-body{padding:20px 20px 6px}.os-grid{grid-template-columns:1fr}.os-foot{flex-direction:column;padding:14px 20px 20px}.os-gallery img{height:100px}}';

    var HTML = '' +
        '<div class="os-box" role="dialog" aria-modal="true" aria-labelledby="osTitle">' +
        '<button type="button" class="os-close" aria-label="Close">&times;</button>' +
        '<div class="os-scroll">' +
        '<div class="os-gallery">' +
        '<img src="./images/story1.jpg" alt="">' +
        '<img src="./images/story2.jpg" alt="">' +
        '<img src="./images/story3.jpg" alt="">' +
        '</div>' +
        '<div class="os-body">' +
        '<h2 id="osTitle">OUR STORY</h2>' +
        '<p class="os-tag">Real clothes with real stories.</p>' +
        '<p>Ukay Ukay is an online thrift shop built on a simple idea: good clothes deserve a second life. Instead of buying new and throwing away, we handpick pre-loved pieces for their quality, character and uniqueness, and share them with people who want a style that is truly their own.</p>' +
        '<p>Every item you see is one of a kind. We don&rsquo;t mass produce and we don&rsquo;t restock, so when a piece is gone, it&rsquo;s gone.</p>' +

        '<h3>What makes us different</h3>' +
        '<div class="os-grid">' +
        '<div class="os-card"><strong>Handpicked</strong><span>Each piece is chosen by hand for its quality and style, not by the box.</span></div>' +
        '<div class="os-card"><strong>One of a kind</strong><span>No restocks, so what you buy is the only one we have.</span></div>' +
        '<div class="os-card"><strong>Good for the planet</strong><span>Buying pre-loved keeps clothes out of the trash and cuts down on waste.</span></div>' +
        '<div class="os-card"><strong>Honest condition</strong><span>Every item is labelled Like New, Good or Fair, with its size and description.</span></div>' +
        '</div>' +

        '<h3>How it works</h3>' +
        '<ol class="os-steps">' +
        '<li><b>Browse</b> the New Arrivals or filter the collection by Tops, Bottoms, Outerwear, Bags and Accessories.</li>' +
        '<li><b>Add to cart</b> the pieces you love. Check out soon, because someone else may buy it first.</li>' +
        '<li><b>Check out</b> with GCash, card or Cash on Delivery.</li>' +
        '<li><b>Track your order</b> from packed to delivered in My Purchases. Orders ship within 1&ndash;2 days.</li>' +
        '</ol>' +

        '<div class="os-quote">No mass production. No restocks. Just real clothes with real stories.</div>' +
        '</div>' +
        '</div>' +
        '<div class="os-foot">' +
        '<a class="os-btn os-primary" href="./discoverypage.php?filter=new">SHOP NEW ARRIVALS</a>' +
        '<a class="os-btn" href="./faqs.php">READ THE FAQS</a>' +
        '</div>' +
        '</div>';

    function build() {
        if (overlay) return overlay;
        var style = document.createElement('style');
        style.textContent = CSS;
        document.head.appendChild(style);

        overlay = document.createElement('div');
        overlay.className = 'os-overlay';
        overlay.innerHTML = HTML;
        document.body.appendChild(overlay);

        overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
        overlay.querySelector('.os-close').addEventListener('click', close);
        return overlay;
    }

    function isLoggedIn() {
        try {
            return !!(sessionStorage.getItem('authToken') && sessionStorage.getItem('currentUserId'));
        } catch (e) { return false; }
    }

    // Guest: show the log-in pop-up (same one the cart / profile icons use) and return here after.
    function requireLogin() {
        if (typeof window.ukayOpenGuestLogin === 'function') {
            window.ukayOpenGuestLogin('./index.php?story=1', 'to read our story');
        } else {
            window.location.href = './login.php';   // fallback if the pop-up script is missing
        }
    }

    function open() {
        if (!isLoggedIn()) { requireLogin(); return; }
        build();
        lastFocus = document.activeElement;
        overlay.classList.add('os-open');
        document.body.classList.add('os-lock');
        overlay.querySelector('.os-scroll').scrollTop = 0;
        overlay.querySelector('.os-close').focus();
    }

    function close() {
        if (!overlay) return;
        overlay.classList.remove('os-open');
        document.body.classList.remove('os-lock');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('.our-story-section a.btn-dark, [data-our-story]') : null;
        if (!a) return;
        e.preventDefault();
        open();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('os-open')) close();
    });

    // Coming back from the log-in pop-up -> open the story for the now logged-in user.
    // Guests who type ?story=1 by hand get nothing (open() re-checks the login).
    try {
        if (new URLSearchParams(window.location.search).get('story') === '1') {
            if (window.history && history.replaceState) history.replaceState(null, '', window.location.pathname);
            if (isLoggedIn()) open();
        }
    } catch (e) {}
})();