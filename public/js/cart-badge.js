/* Cart count badge for the customer header.
   Include at the bottom of any page whose header has the cart icon marked with  data-nav-cart.
   - Does nothing for guests and admins
   - Shows the number of items in the cart on top of the cart icon (hidden when the cart is empty)
   - Refreshes itself after anything is added to / removed from the cart or an order is placed,
     when the page is shown again (back button), and every 60 s */
(function () {
    'use strict';
    if (window.__ukayCartBadge) return;
    window.__ukayCartBadge = true;

    var token = null, userId = null, role = '';
    try {
        token = sessionStorage.getItem('authToken');
        userId = sessionStorage.getItem('currentUserId');
        role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
    } catch (e) {}
    if (!token || !userId || role === 'admin') return;

    var origFetch = window.fetch ? window.fetch.bind(window) : null;
    if (!origFetch) return;

    var CART_CALL = /\/api\/(cart|orders\/checkout)/;
    var badge = null, timer = null, stopped = false;

    function mountBadge() {
        var cart = document.querySelector('[data-nav-cart]');
        if (!cart) return false;
        if (!document.getElementById('ukCartBadgeCss')) {
            var st = document.createElement('style');
            st.id = 'ukCartBadgeCss';
            st.textContent =
                '[data-nav-cart]{position:relative}' +
                '.uk-cart-badge{position:absolute;top:-7px;right:-9px;min-width:17px;height:17px;padding:0 4px;border-radius:9px;background:#f47a55;color:#fff;' +
                'font:800 10px/17px Inter,Arial,sans-serif;text-align:center;box-sizing:border-box;display:none;pointer-events:none}' +
                '.uk-cart-badge.show{display:block}';
            document.head.appendChild(st);
        }
        badge = document.createElement('span');
        badge.className = 'uk-cart-badge';
        badge.setAttribute('aria-hidden', 'true');
        cart.appendChild(badge);
        return true;
    }

    function setCount(n) {
        if (!badge) return;
        badge.textContent = n > 99 ? '99+' : String(n);
        badge.classList.toggle('show', n > 0);
        var cart = badge.parentNode;
        if (cart) cart.setAttribute('aria-label', n > 0 ? 'Cart, ' + n + (n === 1 ? ' item' : ' items') : 'Cart');
    }

    function refresh() {
        if (stopped || !badge) return;
        origFetch('/api/cart/user/' + encodeURIComponent(userId), { headers: { 'Authorization': 'Bearer ' + token } })
            .then(function (res) {
                if (res.status === 401 || res.status === 403) { stopped = true; throw new Error('auth'); }
                if (!res.ok) throw new Error('http ' + res.status);
                return res.json();
            })
            .then(function (rows) { setCount(Array.isArray(rows) ? rows.length : 0); })
            .catch(function () {});
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(refresh, 200);
    }

    // Notice cart changes made by any page script (fetch or jQuery/XHR) without touching those scripts
    window.fetch = function (input, init) {
        var p = origFetch(input, init);
        try {
            var url = typeof input === 'string' ? input : ((input && input.url) || '');
            var method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
            if (method !== 'GET' && CART_CALL.test(url)) p.then(schedule, function () {});
        } catch (e) {}
        return p;
    };
    var xhrOpen = XMLHttpRequest.prototype.open;
    XMLHttpRequest.prototype.open = function (method, url) {
        this.__ukMethod = method;
        this.__ukUrl = url;
        return xhrOpen.apply(this, arguments);
    };
    var xhrSend = XMLHttpRequest.prototype.send;
    XMLHttpRequest.prototype.send = function () {
        if (/^(POST|PUT|PATCH|DELETE)$/i.test(this.__ukMethod || '') && CART_CALL.test(String(this.__ukUrl || ''))) {
            this.addEventListener('loadend', schedule);
        }
        return xhrSend.apply(this, arguments);
    };

    window.ukayRefreshCartBadge = refresh;

    function start() {
        if (!mountBadge()) return;
        refresh();
        setInterval(refresh, 60000);
        window.addEventListener('pageshow', function (e) { if (e.persisted) refresh(); });
        document.addEventListener('visibilitychange', function () { if (!document.hidden) refresh(); });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
