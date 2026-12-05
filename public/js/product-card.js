/* Shared product card (Discovery format) for index.php and discoverypage.php.
   Styles live in css/product-card.css.

   UkayProductCard.build(product, { isNew, onOpen, onAdd }) -> <div class="discovery-product-card">
   UkayProductCard.addToCart(productId, productName)         -> same cart call the Discovery page always used
   UkayProductCard.skeletons(container, count)               -> placeholder cards while loading            */
(function () {
    'use strict';

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function img(path) {
        if (!path || typeof path !== 'string' || path.trim() === '') return './images/item1.jpg';
        if (/^https?:\/\//i.test(path.trim())) return path.trim();
        return './' + path.trim().replace(/^(?:\.\/|\/)+/, '');
    }

    function build(p, opts) {
        opts = opts || {};
        var pid = p.productId || p.id;
        var name = p.itemName || 'Item';
        var price = parseFloat(p.price || 0).toFixed(2);

        var card = document.createElement('div');
        card.className = 'discovery-product-card';
        card.tabIndex = 0;
        card.setAttribute('role', 'link');
        card.setAttribute('aria-label', name + ', ₱' + price);
        card.innerHTML =
            (opts.isNew ? '<span class="new-badge">NEW</span>' : '') +
            '<img src="' + esc(img(p.imagePath || p.imageUrl)) + '" alt="' + esc(name) + '" class="discovery-product-image" loading="lazy"' +
            ' onerror="this.onerror=null;this.src=\'./images/item1.jpg\'">' +
            '<div class="item-hover-overlay">' +
                '<div class="ov-top">' +
                    '<div class="ov-name">' + esc(name) + '</div>' +
                    '<div class="ov-zoom"><i class="fa-solid fa-magnifying-glass"></i></div>' +
                '</div>' +
                '<div class="ov-bottom">' +
                    '<div class="ov-price">₱' + price + '</div>' +
                    '<button type="button" class="btn-add-cart-action" data-product-id="' + esc(pid) + '" data-product-name="' + esc(name) + '">ADD TO CART</button>' +
                '</div>' +
            '</div>';

        card.addEventListener('click', function (e) {
            if (e.target.closest('.btn-add-cart-action')) return;
            if (opts.onOpen) opts.onOpen(pid, p);
        });
        card.addEventListener('keydown', function (e) {
            if (e.target !== card) return;
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (opts.onOpen) opts.onOpen(pid, p); }
        });
        card.querySelector('.btn-add-cart-action').addEventListener('click', function (e) {
            e.stopPropagation();
            if (opts.onAdd) opts.onAdd(pid, name, e.currentTarget);
        });
        return card;
    }

    function toast(msg, o) {
        if (window.ukayToast) return window.ukayToast(msg, o);
        alert(msg);
    }

    function addToCart(pid, name) {
        var userId = sessionStorage.getItem('currentUserId');
        var token = sessionStorage.getItem('authToken');
        if (!userId || !token) {
            toast('Please log in to add items to your cart.', { type: 'info' });
            setTimeout(function () {
                window.location.href = './login.php?next=' + encodeURIComponent(window.location.href);
            }, 1200);
            return Promise.resolve(false);
        }
        return fetch('/api/cart/add?userId=' + encodeURIComponent(userId) + '&productId=' + encodeURIComponent(pid), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token }
        })
            .then(function (r) {
                if (!r.ok) return r.text().then(function (t) { throw new Error(t); });
                toast('Added ' + name + ' to your cart.', { type: 'success', action: { label: 'VIEW CART', href: './shoppingcart.php' } });
                return true;
            })
            .catch(function (err) {
                toast('Cart addition failed: ' + (err.message || 'Please try again.'), { type: 'error' });
                return false;
            });
    }

    function skeletons(container, count) {
        if (!container) return;
        var html = '';
        for (var i = 0; i < (count || 8); i++) html += '<div class="product-skeleton" aria-hidden="true"></div>';
        container.innerHTML = html;
        container.setAttribute('aria-busy', 'true');
    }

    window.UkayProductCard = { build: build, addToCart: addToCart, skeletons: skeletons, esc: esc };
})();
