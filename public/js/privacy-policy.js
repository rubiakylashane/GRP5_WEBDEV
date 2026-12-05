/* Privacy Policy pop-up.
   Any footer link whose text is "PRIVACY POLICY" (or that has data-privacy-policy) opens it.
   Add <script src="./js/privacy-policy.js"></script> to a page to enable it there. */
(function () {
    'use strict';

    var SITE = 'Ukay Ukay';
    var overlay = null;
    var lastFocus = null;

    var CSS = '' +
        '.pp-overlay{position:fixed;inset:0;z-index:20000;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(0,0,0,.55);backdrop-filter:blur(5px);font-family:Inter,Arial,sans-serif}' +
        '.pp-overlay.pp-open{display:flex}' +
        '.pp-box{position:relative;display:flex;flex-direction:column;width:100%;max-width:640px;max-height:88vh;background:#fff;border-top:4px solid #fbce60;border-radius:4px;box-shadow:0 16px 40px rgba(0,0,0,.3);color:#222}' +
        '.pp-head{padding:26px 56px 14px 30px;border-bottom:1px solid #eee}' +
        '.pp-head h2{margin:0 0 4px;font-size:18px;font-weight:700;color:#111;letter-spacing:.01em}' +
        '.pp-head p{margin:0;font-size:12px;color:#777}' +
        '.pp-close{position:absolute;top:14px;right:14px;width:34px;height:34px;border:0;border-radius:4px;background:none;font-size:26px;line-height:32px;color:#666;cursor:pointer;padding:0}' +
        '.pp-close:hover{background:#f2f2f2;color:#000}' +
        '.pp-body{padding:8px 30px 4px;overflow-y:auto;font-size:13.5px;line-height:1.65;color:#444}' +
        '.pp-body h3{margin:20px 0 6px;font-size:13px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;color:#111}' +
        '.pp-body p{margin:0 0 8px}' +
        '.pp-body ul{margin:0 0 8px;padding-left:20px}' +
        '.pp-body li{margin-bottom:4px}' +
        '.pp-body a{color:#e87550;text-decoration:underline}' +
        '.pp-foot{padding:16px 30px 22px;border-top:1px solid #eee}' +
        '.pp-btn{display:block;width:100%;padding:12px;border:0;border-radius:4px;background:#fbce60;color:#000;font:700 14px Inter,Arial,sans-serif;letter-spacing:.02em;cursor:pointer;transition:background-color .2s}' +
        '.pp-btn:hover{background:#f5c34f}' +
        'body.pp-lock{overflow:hidden}' +
        '@media(max-width:480px){.pp-head{padding:22px 52px 12px 20px}.pp-body{padding:6px 20px 4px}.pp-foot{padding:14px 20px 18px}}';

    var HTML = '' +
        '<div class="pp-box" role="dialog" aria-modal="true" aria-labelledby="ppTitle">' +
        '<button type="button" class="pp-close" aria-label="Close">&times;</button>' +
        '<div class="pp-head"><h2 id="ppTitle">Privacy Policy</h2><p>' + SITE + ' &middot; Last updated: December 2026</p></div>' +
        '<div class="pp-body">' +
        '<p>' + SITE + ' respects your privacy. This policy explains what personal information we collect when you use our online thrift shop, why we collect it, and how we protect it.</p>' +

        '<h3>1. Information we collect</h3>' +
        '<ul>' +
        '<li><strong>Account details:</strong> your name, email address, username and password.</li>' +
        '<li><strong>Delivery details:</strong> your contact number and shipping address(es).</li>' +
        '<li><strong>Order information:</strong> items you buy, order status, vouchers used and the payment method you picked.</li>' +
        '<li><strong>Your activity:</strong> items in your cart, product reviews, and messages you send through the Contact page.</li>' +
        '</ul>' +

        '<h3>2. How we use it</h3>' +
        '<ul>' +
        '<li>To create and secure your account and let you log in.</li>' +
        '<li>To process, pack and deliver your orders, and to show your order history.</li>' +
        '<li>To send account emails such as password reset codes and replies to your messages.</li>' +
        '<li>To respond to your questions and to keep the shop safe from abuse.</li>' +
        '</ul>' +

        '<h3>3. Payments</h3>' +
        '<p>Card and e-wallet details you type at checkout are checked in your browser. We only keep a masked summary of the payment (for example &ldquo;Visa ending 4242&rdquo;). We never store your full card number or CVV.</p>' +

        '<h3>4. Sharing of information</h3>' +
        '<p>We do not sell or rent your personal information. We only share what is needed (your name, contact number and address) with the courier that delivers your order, or when the law requires it.</p>' +

        '<h3>5. How we protect your data</h3>' +
        '<ul>' +
        '<li>Passwords are stored only as secure hashes, never as plain text.</li>' +
        '<li>Password reset codes expire after a few minutes and are locked after too many wrong tries.</li>' +
        '<li>Only authorised store administrators can view customer and order records.</li>' +
        '</ul>' +

        '<h3>6. Cookies and local storage</h3>' +
        '<p>We keep a login session and your cart in your browser so the site works as you move between pages. We do not use them for advertising.</p>' +

        '<h3>7. How long we keep it</h3>' +
        '<p>We keep your account and order records for as long as your account is active or as needed for the shop&rsquo;s records. You may ask us to delete your account.</p>' +

        '<h3>8. Your rights</h3>' +
        '<p>You may ask to see, correct or delete the personal information we hold about you, and you may update your details in your profile at any time. Where applicable, we handle personal data in line with the Data Privacy Act of 2012 (Republic Act No. 10173) of the Philippines.</p>' +

        '<h3>9. Contact us</h3>' +
        '<p>Questions about this policy or your data? Send us a message through the <a href="./contact.php">Contact page</a>.</p>' +

        '<h3>10. Changes to this policy</h3>' +
        '<p>We may update this policy from time to time. The date at the top shows when it was last changed.</p>' +
        '</div>' +
        '<div class="pp-foot"><button type="button" class="pp-btn">I Understand</button></div>' +
        '</div>';

    function build() {
        if (overlay) return overlay;
        var style = document.createElement('style');
        style.textContent = CSS;
        document.head.appendChild(style);

        overlay = document.createElement('div');
        overlay.className = 'pp-overlay';
        overlay.innerHTML = HTML;
        document.body.appendChild(overlay);

        overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
        overlay.querySelector('.pp-close').addEventListener('click', close);
        overlay.querySelector('.pp-btn').addEventListener('click', close);
        return overlay;
    }

    function open() {
        build();
        lastFocus = document.activeElement;
        overlay.classList.add('pp-open');
        document.body.classList.add('pp-lock');
        overlay.querySelector('.pp-body').scrollTop = 0;
        overlay.querySelector('.pp-close').focus();
    }

    function close() {
        if (!overlay) return;
        overlay.classList.remove('pp-open');
        document.body.classList.remove('pp-lock');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a, button') : null;
        if (!a) return;
        var isPolicy = a.hasAttribute('data-privacy-policy') ||
            (a.tagName === 'A' && /^\s*privacy\s+policy\s*$/i.test(a.textContent || ''));
        if (!isPolicy) return;
        e.preventDefault();
        open();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('pp-open')) close();
    });
})();