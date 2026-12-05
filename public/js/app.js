let currentUserId = sessionStorage.getItem("currentUserId") || null;
let currentUserRole = sessionStorage.getItem("currentUserRole") || null;

function getAuthToken() {
    return sessionStorage.getItem("authToken") || null;
}

function getAuthHeaders() {
    const token = getAuthToken();
    return token ? { 'Authorization': 'Bearer ' + token } : {};
}

function authFetch(url, options = {}) {
    const headers = Object.assign({}, options.headers || {}, getAuthHeaders());
    return fetch(url, Object.assign({}, options, { headers }));
}

function setAuthHeader(xhr) {
    const token = getAuthToken();
    if (token) {
        xhr.setRequestHeader('Authorization', 'Bearer ' + token);
    }
}

function normalizeImagePath(path) {
    if (!path || typeof path !== 'string') return './images/item1.jpg';
    const trimmed = path.trim();
    if (trimmed === '') return './images/item1.jpg';
    if (/^https?:\/\//i.test(trimmed)) return trimmed;
    return './' + trimmed.replace(/^(?:\.\/|\/)+/, '');
}

// In-page notifications (js/notify.js); fall back to the browser dialogs if it isn't loaded
function notify(message, opts) {
    if (window.ukayToast) return window.ukayToast(message, opts);
    alert(message);
}
function askConfirm(message, opts) {
    if (window.ukayConfirm) return window.ukayConfirm(message, opts);
    return Promise.resolve(confirm(message));
}
const CART_TOAST_ACTION = { label: 'VIEW CART', href: './shoppingcart.php' };

function getProductContext(target) {
    const card = target?.closest('.masonry-item');
    const button = target?.closest('.btn-add-cart-action');
    const selectedProduct = sessionStorage.getItem('selectedProduct');
    let parsedProduct = null;


    if (selectedProduct) {
        try {
            parsedProduct = JSON.parse(selectedProduct);
        } catch (error) {
            console.warn('Unable to parse selectedProduct data', error);
        }
    }


    const productId = card?.dataset.productId || button?.dataset.productId || parsedProduct?.productId || new URLSearchParams(window.location.search).get('productId');
    const productName = card?.querySelector('.item-title-badge')?.textContent?.trim() || button?.dataset.productName || parsedProduct?.productName || 'item';
    const price = card?.querySelector('.item-price-tag')?.textContent?.trim() || parsedProduct?.price;
    const rawImage = card?.querySelector('img')?.src || parsedProduct?.imagePath || parsedProduct?.imageUrl;
    const imageUrl = normalizeImagePath(rawImage);

    return { productId, productName, price, imageUrl };
}

document.addEventListener("DOMContentLoaded", () => {
   
// ==========================================================================
    // 0. GLOBAL GATEWAY INTERCEPTOR (HARD REDIRECT TO LOGIN PAGE)
    // ==========================================================================
    document.body.addEventListener("click", (event) => {
        const itemCard = event.target.closest('.masonry-item');
        const addCartBtn = event.target.closest('.btn-add-cart-action');
        const checkoutBtn = event.target.closest('.btn-checkout');
        const cartClick = event.target.closest('.cart-trigger');
        const profileClick = event.target.closest('.profile-trigger');
        const homeClick = event.target.closest('.home-trigger');
        const protectedTarget = event.target.closest('.profile-trigger, .cart-trigger, .shop-trigger, .category-card, .view-all, .btn-primary, .btn-outline, .btn-add-cart-action, .btn-checkout');
        const anchor = event.target.closest('a');
       
        // Check session storage directly to be safe
        const isAuthenticated = Boolean(sessionStorage.getItem("currentUserId"));


        if (itemCard || protectedTarget) {
            if (!isAuthenticated) {
                event.preventDefault();
                event.stopPropagation();

                const productContext = getProductContext(event.target);
                const targetProductId = productContext.productId;
                let nextUrl = anchor?.href || window.location.href;
                if (itemCard && targetProductId) {
                    nextUrl = `./ItemDescription.php?productId=${encodeURIComponent(targetProductId)}`;
                } else if (checkoutBtn) {
                    nextUrl = './checkout.php';
                }
                sessionStorage.setItem('pendingRedirect', nextUrl);

                const modal = document.getElementById('loginModalOverlay');
                if (modal) {
                    modal.classList.add('active');
                    document.body.classList.add('modal-open');
                } else {
                    window.location.href = './login.php?next=' + encodeURIComponent(nextUrl);
                }
                return;
            }


            // The item page and the cart page decide for themselves what goes to checkout
            // (that one item / the ticked items), so this global handler must not send them to
            // checkout.php with the whole cart.
            if (checkoutBtn && checkoutBtn.id === 'checkoutButton') {
                return;
            }

            if (cartClick) {
                event.preventDefault();
                event.stopPropagation();
                window.location.href = './shoppingcart.php';
                return;
            }


            if (profileClick) {
                event.preventDefault();
                event.stopPropagation();
                window.location.href = './ordermanagement.php';
                return;
            }


            if (homeClick) {
                event.preventDefault();
                event.stopPropagation();
                window.location.href = './index.php';
                return;
            }


            if (addCartBtn) {
                event.preventDefault();
                event.stopPropagation();
                const { productId, productName } = getProductContext(addCartBtn);


                if (!productId) {
                    notify('Unable to determine product to add to cart.', { type: 'error' });
                    return;
                }


                authFetch(`/api/cart/add?userId=${currentUserId}&productId=${productId}`, {
                    method: 'POST'
                })
                    .then(response => {
                        if (!response.ok) return response.text().then(text => { throw new Error(text || 'Add to cart failed.'); });
                        return response.json();
                    })
                    .then(() => {
                        notify(`Added ${productName || 'item'} to cart.`, { type: 'success', action: CART_TOAST_ACTION });
                    })
                    .catch(error => {
                        notify(error.message || 'Unable to add item to cart.', { type: 'error' });
                    });
                return;
            }


            if (itemCard) {
                event.preventDefault();
                event.stopPropagation();
                const { productId, productName, price, imageUrl } = getProductContext(itemCard);


                if (!productId) {
                    return;
                }


                const selectedProduct = {
                    productId,
                    productName,
                    price,
                    imageUrl
                };
                sessionStorage.setItem('selectedProduct', JSON.stringify(selectedProduct));
                window.location.href = `./ItemDescription.php?productId=${encodeURIComponent(productId)}`;
                return;
            }


            if (checkoutBtn) {
                event.preventDefault();
                event.stopPropagation();
                window.location.href = './checkout.php';
                return;
            }
        }

    }, true);
    function refreshLoginStatusIndicator() {
        const statusLabel = document.getElementById('loginStatus');
        if (!statusLabel) return;
        statusLabel.textContent = currentUserId ? 'Logged in' : 'Not logged in';
    }


    refreshLoginStatusIndicator();

    function redirectToLoginAfterLogout() {
        sessionStorage.removeItem('pendingRedirect');
        sessionStorage.clear();
        currentUserId = null;
        currentUserRole = null;
        window.location.replace('./index.php?modal=login');
    }

    // Logout handler (works on any page with id="logoutBtn")
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            if (window.ukayLogout) window.ukayLogout(); else redirectToLoginAfterLogout();
        });
    }

    const logoutSidebarBtn = document.getElementById('logoutSidebarBtn');
    if (logoutSidebarBtn) {
        logoutSidebarBtn.addEventListener('click', function(event) {
            event.preventDefault();
            if (window.ukayLogout) window.ukayLogout(); else redirectToLoginAfterLogout();
        });
    }

    // Profile trigger: admins go to the admin portal, customers to their orders page.
    document.body.addEventListener('click', function(e) {
        const profileTrigger = e.target.closest('.profile-trigger');
        if (profileTrigger) {
            const isAuthenticated = Boolean(sessionStorage.getItem('currentUserId'));
            if (!isAuthenticated) return; // let global interceptor handle login modal
            e.preventDefault();
            e.stopImmediatePropagation();
            const role = sessionStorage.getItem('currentUserRole');
            if (role === 'ADMIN' || role === 'admin') {
                window.location.href = './admin.php';
                return;
            }
            window.location.href = './ordermanagement.php';
        }
    }, true);

    loadProducts();

    // Auto-load cart when on the cart page
    if ($('#cartItemsContainer').length && currentUserId) {
        loadCart();
    }

    const navbar = document.querySelector(".navbar");
    if (navbar) {
        const updateNavbarOverlay = () => {
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        };
        window.addEventListener("scroll", updateNavbarOverlay);
        updateNavbarOverlay();
    }


    const loginTrigger = document.querySelector('.login-trigger');
    if (loginTrigger) {
        loginTrigger.addEventListener('click', (event) => {
            event.preventDefault();
            const modal = document.getElementById('loginModalOverlay');
            if (!modal) {
                window.location.href = './login.php';
                return;
            }
            modal.classList.add('active');
            document.body.classList.add('modal-open');
        });
    }


    // ==========================================================================
    // 2. HERO CAROUSEL CONTROLLER
    // ==========================================================================
    const slides = document.querySelectorAll(".slide");
    const prevBtn = document.getElementById("prevSlide");
    const nextBtn = document.getElementById("nextSlide");
    let currentIdx = 0;
    let slideInterval;


    function showSlide(index) {
        if (slides.length === 0) return;
        slides.forEach(slide => slide.classList.remove("active"));
        currentIdx = index;
        if (currentIdx >= slides.length) currentIdx = 0;
        if (currentIdx < 0) currentIdx = slides.length - 1;
        slides[currentIdx].classList.add("active");
    }


    function nextSlide() {
        showSlide(currentIdx + 1);
    }


    function startAutoplay() {
        if (slides.length > 0) {
            slideInterval = setInterval(nextSlide, 5000);
        }
    }


    function resetAutoplay() {
        clearInterval(slideInterval);
        startAutoplay();
    }


    if (nextBtn && prevBtn) {
        nextBtn.addEventListener("click", () => {
            nextSlide();
            resetAutoplay();
        });
        prevBtn.addEventListener("click", () => {
            showSlide(currentIdx - 1);
            resetAutoplay();
        });
    }


    startAutoplay();


    // ==========================================================================
    // 3. TEAM BACKEND LIFECYCLE CHANNELS
    // ==========================================================================
function setLoggedIn(user){
    currentUserId = user ? user.userId || user.userID || user.id : null;
    currentUserRole = user ? user.role : null;
   
    if(currentUserId){
        // Add these two lines here to persist the session!
        sessionStorage.setItem("currentUserId", currentUserId);
        sessionStorage.setItem("currentUserRole", currentUserRole);


        $('#loginStatus').text('Logged in as ' + (user.fullName || user.email) + ' (' + (currentUserRole || '') + ')');
        $('#main-app').show();
        $('.login-wrapper').hide();
        $('#register-section').addClass('hidden-section').hide();
        loadProducts();
        loadCart();
        loadOrders();
        loadProfile();
        loadNotifications();
    } else {
        // Clear them out if they log out
        sessionStorage.removeItem("currentUserId");
        sessionStorage.removeItem("currentUserRole");


        $('#loginStatus').text('Not logged in');
        $('#main-app').hide();
        $('.login-wrapper').show();
        $('#products').text('Please login to see products.');
        $('#cart').text('Not logged in.');
        $('#orders').text('Not logged in.');
    }
}
    function loadCart(){
        // The shopping cart page (with the select-all checklist) loads and renders its own cart.
        // Running this one too would wipe the checkboxes and overwrite the "X of Y" / total.
        if (document.getElementById('selectAll')) return;
        if(!currentUserId){
            $('#cart').text('Not logged in.');
            $('#cartItemsContainer').empty();
            $('#cartEmptyState').show();
            $('#cartItemsCount').text('0 items');
            $('#cartEstimatedTotal').text('₱0.00');
            return;
        }

        const cartPageContainer = $('#cartItemsContainer');
        if (cartPageContainer.length) {
            cartPageContainer.empty();
            $('#cartEmptyState').show().text('Loading cart…');
        }
        const legacyCart = $('#cart');
        if (legacyCart.length) {
            legacyCart.text('Loading cart…');
        }

        $.ajax({
            url: '/api/cart/user/' + currentUserId,
            method: 'GET',
            beforeSend: setAuthHeader
        })
            .done(renderCart)
            .fail(function(xhr){
                if (legacyCart.length) {
                    legacyCart.text('Failed to load cart: ' + xhr.responseText);
                }
                if (cartPageContainer.length) {
                    $('#cartEmptyState').show().text('Failed to load cart: ' + xhr.responseText);
                }
            });
    }


    function formatCurrency(value) {
        const amount = Number(value);
        return Number.isFinite(amount) ? `₱${amount.toFixed(2)}` : '₱0.00';
    }

    function renderCart(cartItems) {
        const items = Array.isArray(cartItems) ? cartItems : [];
        const cartContainer = $('#cartItemsContainer');
        const cartEmptyState = $('#cartEmptyState');
        const legacyCart = $('#cart');

        const totalQuantity = items.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
        const totalPrice = items.reduce((sum, item) => {
            const productPrice = Number(item.product?.price) || 0;
            return sum + productPrice * (Number(item.quantity) || 1);
        }, 0);

        if (cartContainer.length) {
            cartContainer.empty();
            if (items.length === 0) {
                cartEmptyState.show().text('Your cart is empty.');
            } else {
                cartEmptyState.hide();
                items.forEach(item => {
                    const product = item.product || {};
                    const imageUrl = normalizeImagePath(product.imagePath || product.imageUrl);
                    const quantity = Number(item.quantity) || 1;
                    const unitPrice = Number(product.price) || 0;
                    const subtotal = unitPrice * quantity;

                    const $itemWrapper = $('<div>').addClass('cart-group');
                    const $itemRow = $('<div>').addClass('cart-item');
                    $itemRow.append($('<img>').attr('src', imageUrl).attr('alt', product.itemName || 'Cart item').attr('onerror', "this.src='./images/item1.jpg'").css({'width':'80px','height':'80px','object-fit':'cover','border-radius':'4px','margin-right':'12px'}));

                    const $info = $('<div>').css('flex', '1');
                    $info.append($('<b>').text(product.itemName || 'Untitled item'));
                    $info.append($('<p>').css({'font-size':'12px', 'color':'#666'}).text(`Category: ${product.category || 'N/A'} · Size: ${product.size || 'N/A'}`));
                    $info.append($('<p>').css({'color':'#f47a55', 'font-weight':'700'}).text(formatCurrency(unitPrice)));
                    $itemRow.append($info);

                    const $actions = $('<div>').css({'text-align':'right'});
                    $actions.append($('<div>').css({'margin-bottom':'10px'}).text(`Qty: ${quantity}`));
                    $actions.append($('<div>').css({'margin-bottom':'10px', 'font-weight':'700'}).text(formatCurrency(subtotal)));
                    $actions.append($('<button>').text('Remove').css({'border':'none','background':'none','color':'#f47a55','text-decoration':'none','cursor':'pointer'})
                        .click(function(event) {
                            event.preventDefault();
                            askConfirm('Remove this item from your cart?', { title: 'Remove item?', confirmText: 'REMOVE' }).then(function(yes) {
                                if (!yes) return;
                                $.ajax({ url: '/api/cart/' + item.cartId, method: 'DELETE' })
                                    .done(function() { loadCart(); })
                                    .fail(function(xhr) { notify('Unable to remove item: ' + xhr.responseText, { type: 'error' }); });
                            });
                        }));
                    $itemRow.append($actions);
                    $itemWrapper.append($itemRow);
                    cartContainer.append($itemWrapper);
                });
            }
            $('#cartItemsCount').text(`${totalQuantity} item${totalQuantity === 1 ? '' : 's'}`);
            $('#cartEstimatedTotal').text(formatCurrency(totalPrice));
        }

        if (legacyCart.length) {
            if (items.length === 0) {
                legacyCart.text('Your cart is empty.');
            } else {
                legacyCart.empty();
                const summary = $('<div>').text(`Cart (${totalQuantity} item${totalQuantity === 1 ? '' : 's'}) - ${formatCurrency(totalPrice)}`);
                legacyCart.append(summary);
                items.slice(0, 3).forEach(item => {
                    const product = item.product || {};
                    legacyCart.append($('<div>').text(`${product.itemName || 'Item'} x${item.quantity || 1}`));
                });
                if (items.length > 3) {
                    legacyCart.append($('<div>').text(`+ ${items.length - 3} more items`));
                }
            }
        }
    }

    function renderOrders(data){
        const $container = $('#orders').empty();
        if(!data || data.length === 0){ $container.text('No orders found.'); return; }
        data.forEach(o => {
            const orderId = o.orderId || o.id || 'N/A';
            const status = o.orderStatus || o.status || 'N/A';
            const $card = $('<div>').addClass('order');
            $card.append($('<div>').html('<strong>Order #' + orderId + '</strong> — Status: ' + status));
            $card.append($('<div>').text('Shipping: ' + (o.shippingAddress || '')));
            $card.append($('<div>').text('Payment: ' + (o.paymentMethod || '')));
            $card.append($('<div>').text('Total: ₱' + ((o.totalAmount != null) ? o.totalAmount : '0')));
            const $shipmentArea = $('<div>').addClass('order-shipments').text('Loading shipment status...');
            const $itemsArea = $('<div>').addClass('order-items').text('Loading purchased items...');
            $card.append($itemsArea);
            $card.append($shipmentArea);
            $container.append($card);
            if(orderId !== 'N/A'){
                loadOrderItems(orderId, $itemsArea);
                loadShipments(orderId, $shipmentArea);
            }
        });
    }


    function loadProducts() {
        const container = $('#newArrivalsContainer');
        if (!container.length) {
            return;
        }

        if (window.UkayProductCard) {
            window.UkayProductCard.skeletons(container[0], 8);
        } else {
            container.html('<div class="recommended-loading">Loading new arrivals…</div>');
        }

        // The server decides what is new (?filter=new and the isNew flag): same rule as the Discovery page.
        // Falls back to the plain /api path when the site is not served from /GRP5_WEBDEV/public.
       $.get('/GRP5_WEBDEV/public/api/products', { filter: 'new' })
            .then(null, function() { return $.get('/api/products', { filter: 'new' }); })
            .done(function(products) {
                const recent = (products || []).filter(function(p) {
                    return p && p.isNew !== false;
                });
                if (!recent.length) {
                    container.html('<div class="recommended-loading grid-message">No new arrivals this week. Check back soon!<br><a href="./discoverypage.php" class="btn btn-dark-outline">BROWSE ALL ITEMS</a></div>');
                    return;
                }
                const sorted = recent.slice().sort(function(a, b) {
                    const dateA = a && a.dateAdded ? new Date(a.dateAdded).getTime() : 0;
                    const dateB = b && b.dateAdded ? new Date(b.dateAdded).getTime() : 0;

                    if (dateB !== dateA) {
                        return dateB - dateA;
                    }

                    const idA = Number((a && (a.productId || a.id)) || 0);
                    const idB = Number((b && (b.productId || b.id)) || 0);
                    return idB - idA;
                });

                renderRecommendedProducts(sorted, '#newArrivalsContainer');
            })
            .fail(function(xhr) {
                console.error('Failed to load new arrivals:', xhr.responseText);
                container.html('<div class="recommended-loading grid-message">Unable to load new arrivals right now.<br><button type="button" class="btn btn-dark-outline" data-retry>TRY AGAIN</button></div>');
                container.find('[data-retry]').on('click', loadProducts);
            });
    }

    
    function renderRecommendedProducts(products, containerSelector = '#newArrivalsContainer') {
    const container = $(containerSelector);
    container.empty();

    if (!products || products.length === 0) {
        container.html('<div class="recommended-loading">No recommended items available right now.</div>');
        return;
    }

    const toShow = products.slice(0, 30);

    // Discovery-page card (css/product-card.css + js/product-card.js): identical look and hover on both pages.
    if (window.UkayProductCard) {
        container.removeAttr('aria-busy');
        toShow.forEach(product => {
            const added = product.dateAdded ? new Date(product.dateAdded).getTime() : NaN;
            const recent = !isNaN(added) && (Date.now() - added) >= 0 && (Date.now() - added) <= 7 * 24 * 60 * 60 * 1000;
            const card = window.UkayProductCard.build(product, {
                isNew: product.isNew === true || recent,
                onOpen: function(pid) {
                    const nextUrl = './ItemDescription.php?productId=' + encodeURIComponent(pid);
                    if (!sessionStorage.getItem('currentUserId')) {
                        sessionStorage.setItem('pendingRedirect', nextUrl);
                        const modal = document.getElementById('loginModalOverlay');
                        if (modal) { modal.classList.add('active'); document.body.classList.add('modal-open'); return; }
                        window.location.href = './login.php?next=' + encodeURIComponent(nextUrl);
                        return;
                    }
                    window.location.href = nextUrl;
                },
                onAdd: function(pid, name) {
                    if (!sessionStorage.getItem('currentUserId')) {
                        sessionStorage.setItem('pendingRedirect', window.location.href);
                        const modal = document.getElementById('loginModalOverlay');
                        if (modal) { modal.classList.add('active'); document.body.classList.add('modal-open'); return; }
                    }
                    window.UkayProductCard.addToCart(pid, name);
                }
            });
            container.append(card);
        });
        return;
    }

    toShow.forEach(product => {
        const productId = product.productId || product.id;
        const imageUrl = normalizeImagePath(product.imagePath || product.imageUrl);
        const name = product.itemName || 'Untitled item';
        const price = product.price != null
            ? '₱' + parseFloat(product.price).toFixed(2)
            : 'Price unavailable';

        // Only show NEW for products marked new or added within the last 7 days.
        const addedDate = product.dateAdded ? new Date(product.dateAdded) : null;
        const isRecent = addedDate &&
            !isNaN(addedDate.getTime()) &&
            (Date.now() - addedDate.getTime()) >= 0 &&
            (Date.now() - addedDate.getTime()) <= 7 * 24 * 60 * 60 * 1000;

        const isNew = product.isNew === true || isRecent;

        const $card = $('<div>')
            .addClass('recommended-card')
            .data('product', product);

        const $imageWrap = $('<div>').addClass('recommended-image');

        const $image = $('<img>')
            .attr('src', imageUrl)
            .attr('alt', name)
            .on('error', function() {
                this.onerror = null;
                this.src = './images/item1.jpg';
            });

        $imageWrap.append($image);

        if (isNew) {
            $imageWrap.append(
                $('<span>').addClass('recommended-new-badge').text('NEW')
            );
        }

        const $details = $('<div>').addClass('recommended-details');

        $details.append(
            $('<div>').addClass('recommended-label').text(name)
        );

        const $actions = $('<div>').addClass('recommended-actions');

        $actions.append(
            $('<button>')
                .addClass('recommended-price-pill')
                .text(price)
                .prop('disabled', true)
        );

        $card.append($imageWrap, $details, $actions);

        if (!currentUserId) {
            $card.addClass('requires-login');
        }

        // Preserve the existing login check and product navigation.
        const openDetails = function() {
            const nextUrl = `./ItemDescription.php?productId=${encodeURIComponent(productId)}`;
            const userId = sessionStorage.getItem('currentUserId');

            if (!userId) {
                sessionStorage.setItem('pendingRedirect', nextUrl);

                const modal = document.getElementById('loginModalOverlay');

                if (modal) {
                    modal.classList.add('active');
                    document.body.classList.add('modal-open');
                    return;
                }

                window.location.href = './login.php?next=' + encodeURIComponent(nextUrl);
                return;
            }

            window.location.href = nextUrl;
        };

        $card.css('cursor', 'pointer').on('click', openDetails);

        container.append($card);
    });
}


    function loadRecommendedProductsInto(containerSelector, limit = 12) {
        const container = $(containerSelector);
        if (!container.length) return;

        container.html('<div class="recommended-loading">Loading recommendations…</div>');
        const query = currentUserId ? `?userId=${currentUserId}&limit=${limit}` : `?limit=${limit}`;

        $.get(`/api/products/recommended${query}`)
            .done(function(products) {
                renderRecommendedProducts(products, containerSelector);
            })
            .fail(function(xhr) {
                console.error('Failed to load recommendations:', xhr.responseText);
                container.html('<div class="recommended-loading">Unable to load recommendations.</div>');
            });
    }

    // (duplicate renderCart removed — real implementation is above)


    function loadOrders(){
        if(!currentUserId){ $('#orders').text('Not logged in.'); return; }
        $('#orders').text('Loading orders…');
        $.get('/api/orders/customer/' + currentUserId)
            .done(function(data){ renderOrders(data); })
            .fail(function(xhr){ $('#orders').text('Failed to load orders: ' + xhr.responseText); });
    }


    function loadOrderItems(orderId, $container){
        $.get('/api/orders/' + orderId + '/items')
            .done(function(items){
                $container.empty();
                if(!items || items.length === 0){ $container.text('No order details found.'); return; }
                items.forEach(item => {
                    const productId = item.product?.productId || item.product?.id;
                    const $itemRow = $('<div>').addClass('order-item');
                    $itemRow.append($('<div>').html('<strong>' + (item.product?.itemName || 'Product') + '</strong> x' + (item.quantity || 1)));
                    $itemRow.append($('<div>').text('Price: ₱' + ((item.priceAtPurchase != null) ? item.priceAtPurchase : '0')));
                    if(currentUserRole === 'buyer'){
                        const $reviewBtn = $('<button>').text('Leave / Edit Review').click(function(){
                            window.location.href = './productreview.php?productId=' + encodeURIComponent(productId) + '&orderId=' + encodeURIComponent(orderId);
                        });
                        $itemRow.append($reviewBtn);
                    }
                    $container.append($itemRow);
                });
            })
            .fail(function(xhr){ $container.text('Unable to load order items: ' + xhr.responseText); });
    }


    function loadShipments(orderId, $container){
        $.get('/api/shipments/order/' + orderId)
            .done(function(shipments){
                $container.empty();
                if(!shipments || shipments.length === 0){ $container.text('No shipment information available yet.'); return; }
                shipments.forEach(ship => {
                    const status = ship.status || 'N/A';
                    const lines = [];
                    lines.push('Shipment status: ' + status);
                    if(ship.trackingNumber) lines.push('Tracking: ' + ship.trackingNumber);
                    if(ship.courierCompany) lines.push('Courier: ' + ship.courierCompany);
                    if(ship.estimatedDeliveryDate) lines.push('ETA: ' + ship.estimatedDeliveryDate);
                    if(ship.deliveredDate) lines.push('Delivered: ' + ship.deliveredDate);
                    if(ship.shippedDate) lines.push('Shipped: ' + ship.shippedDate);
                    $container.append($('<div>').html(lines.join('<br>')));
                });
            })
            .fail(function(xhr){ $container.text('Unable to load shipments: ' + xhr.responseText); });
    }


    function showReviewForm(productId, productName){
        const $form = $('<div>').addClass('review-form');
        $form.append($('<h4>').text('Review ' + productName));
        $form.append($('<label>').text('Rating: ').append($('<select>').attr('id', 'reviewRating')
            .append($('<option>').val('1').text('1'))
            .append($('<option>').val('2').text('2'))
            .append($('<option>').val('3').text('3'))
            .append($('<option>').val('4').text('4'))
            .append($('<option>').val('5').text('5'))));
        $form.append($('<br>'));
        $form.append($('<label>').text('Comment: ').append($('<textarea>').attr({id:'reviewComment',rows:3,cols:40})));  
        const $submit = $('<button>').text('Submit Review').click(function(){
            const payload = { buyerId: currentUserId, productId: productId, rating: parseInt($('#reviewRating').val(), 10), comment: $('#reviewComment').val() };
            $.ajax({ url: '/api/reviews', method: 'POST', contentType: 'application/json', data: JSON.stringify(payload) })
                .done(function(){ alert('Review submitted.'); $form.remove(); })
                .fail(function(xhr){ alert('Review submission failed: ' + xhr.responseText); });
        });
        $form.append($('<div>').append($submit));
        $('#orders').prepend($form);
        $('html, body').animate({ scrollTop: $form.offset().top - 50 }, 400);
    }


    function loadProfile(){
        if(!currentUserId){ $('#profileInfo').text('Not logged in.'); $('#profileForm').hide(); return; }
        $('#profileInfo').text('Loading profile…');
        $.get('/api/profile/' + currentUserId)
            .done(function(user){
                const details = [];
                details.push('Name: ' + (user.fullName || 'N/A'));
                details.push('Email: ' + (user.email || 'N/A'));
                details.push('Contact: ' + (user.contactNo || 'N/A'));
                details.push('Role: ' + (user.role || 'N/A'));
                $('#profileInfo').html(details.join('<br>'));
                $('#profileFullName').val(user.fullName || '');
                $('#profileContactNo').val(user.contactNo || '');
                $('#profileEmail').val(user.email || '');
                $('#profilePassword').val('');
                $('#profileForm').show();
            })
            .fail(function(xhr){ $('#profileInfo').text('Failed to load profile: ' + xhr.responseText); $('#profileForm').hide(); });
    }


    $('#profileForm').on('submit', function(e){
        e.preventDefault();
        if(!currentUserId){ alert('Please login first'); return; }
        const payload = {
            fullName: $('#profileFullName').val(),
            contactNo: $('#profileContactNo').val(),
            email: $('#profileEmail').val()
        };
        const password = $('#profilePassword').val();
        if(password){ payload.password = password; }
        $.ajax({ url: '/api/profile/' + currentUserId, method: 'PUT', contentType: 'application/json', data: JSON.stringify(payload) })
            .done(function(){ $('#profileStatus').text('Profile updated.'); loadProfile(); })
            .fail(function(xhr){ $('#profileStatus').text('Update failed: ' + xhr.responseText); });
    });


    function loadNotifications(){
        if(!currentUserId){ $('#notifications').text('Not logged in.'); return; }
        $('#notifications').text('Loading notifications…');
        $.get('/api/notifications/user/' + currentUserId)
            .done(function(items){
                const $container = $('#notifications').empty();
                if(!items || items.length === 0){ $container.text('No notifications yet.'); return; }
                items.forEach(n => {
                    const $note = $('<div>').addClass('notification');
                    const status = n.isRead ? 'Read' : 'New';
                    $note.append($('<div>').html('<strong>' + n.title + '</strong> (' + status + ')'));
                    $note.append($('<div>').text(n.message || ''));
                    if(n.relatedOrderId){ $note.append($('<div>').text('Order: #' + n.relatedOrderId)); }
                    const $mark = $('<button>').text(n.isRead ? 'Mark read' : 'Mark as read').click(function(){
                        $.ajax({ url: '/api/notifications/' + n.notificationId + '/read', method: 'PUT' })
                            .done(function(){ loadNotifications(); })
                            .fail(function(xhr){ alert('Unable to mark notification as read: ' + xhr.responseText); });
                    });
                    $note.append($mark);
                    $container.append($note);
                });
            })
            .fail(function(xhr){ $('#notifications').text('Unable to load notifications: ' + xhr.responseText); });
    }


    // --- Register Form Actions ---
    $('#registerForm').on('submit', function(e){
        e.preventDefault();
        const payload = {
            fullName: $('#registerName').val(),
            email: $('#registerEmail').val(),
            password: $('#registerPassword').val()
        };
        $('#registerStatus').text('Registering…');
        $.ajax({
            url: '/api/auth/register',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload)
        })
            .done(function(user){
                $('#registerStatus').text('Registration successful! You can now log in.');
            })
            .fail(function(xhr){
                $('#registerStatus').text('Register failed: ' + xhr.responseText);
            });
    });


    $('#adminLink').on('click', function(e){
        e.preventDefault();
        $('.login-wrapper').hide();
        $('#main-app').show();
        $('#admin-section').show();
        $('#register-section').addClass('hidden-section').hide();
        loadAdminProducts();
    });


    // --- Checkout Actions ---
    $('#checkoutForm').on('submit', function(e){
        e.preventDefault();
        if(!currentUserId){ alert('Please login to checkout'); return; }
        const payload = { shippingAddress: $('#shippingAddress').val(), paymentMethod: $('#paymentMethod').val(), shippingOption: 'standard' };  // this simple form has no shipping choice
        $.ajax({ url: '/api/orders/checkout/' + currentUserId, method: 'POST', contentType: 'application/json', data: JSON.stringify(payload) })
            .done(function(){ alert('Order placed'); $('#checkoutForm')[0].reset(); loadOrders(); loadCart(); })
            .fail(function(xhr){ alert('Checkout failed: ' + xhr.responseText); });
    });


    function renderAdminProducts(list){
        const $c = $('#adminProducts').empty();
        if(!list || list.length === 0){ $c.text('No products available.'); return; }
        list.forEach(p => {
            const $card = $('<div>').addClass('product admin-product');
            $card.append($('<div>').html('<strong>' + p.itemName + '</strong> — ₱' + (p.price || '0')));
            $card.append($('<div>').text('Status: ' + (p.status || 'N/A')));
            $card.append($('<div>').text('Category: ' + (p.category || 'N/A')));
            $card.append($('<div>').text('Stock: ' + (p.stockQuantity || 0)));


            const $select = $('<select>').addClass('admin-moderate-select');
            ['AVAILABLE','DRAFT'].forEach(status => {
                const $opt = $('<option>').attr('value', status).text(status);
                if(status === p.status){ $opt.prop('selected', true); }
                $select.append($opt);
            });
            const $button = $('<button>').text('Update status').click(function(){
                moderateAdminProduct(p.productId, $select.val());
            });
            $card.append($('<div>').append('Set status: ', $select, ' ', $button));
            $c.append($card);
        });
    }


    function loadAdminProducts(){
        $('#adminProducts').text('Loading admin products…');
        $.get('/api/products/admin')
            .done(renderAdminProducts)
            .fail(function(xhr){ $('#adminProducts').text('Failed to load admin products: ' + xhr.responseText); });
    }


    function moderateAdminProduct(productId, status){
        $.ajax({
            url: '/api/admin/products/' + productId + '/moderate?status=' + status,
            method: 'PUT'
        })
            .done(function(){ loadAdminProducts(); $('#moderateProductStatus').text('Product moderated successfully.'); loadProductDetails(); })
            .fail(function(xhr){ $('#moderateProductStatus').text('Moderation failed: ' + xhr.responseText); });
    }


    // ==========================================================================
// MODAL LOGIN HANDLERS
// ==========================================================================
const loginModal = document.getElementById('loginModalOverlay');
const closeModalBtn = document.getElementById('closeModalBtn');
const modalLoginForm = document.getElementById('modalLoginForm');


if (loginModal) {
    loginModal.addEventListener('click', (e) => {
        if (e.target === loginModal) {
            loginModal.classList.remove('active');
            document.body.classList.remove('modal-open');
        }
    });
}

if (closeModalBtn && loginModal) {
    closeModalBtn.addEventListener('click', () => {
        loginModal.classList.remove('active');
        document.body.classList.remove('modal-open');
    });
   
    // Close if they click the dark background outside the card
    loginModal.addEventListener('click', (e) => {
        if (e.target === loginModal) {
            loginModal.classList.remove('active');
            document.body.classList.remove('modal-open');
        }
    });
}


if (modalLoginForm) {
    modalLoginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const emailValue = document.getElementById('modalEmail').value.trim();
        const passwordValue = document.getElementById('modalPassword').value;


        if (!emailValue || !passwordValue) {
            alert('Email or username and password are required.');
            return;
        }


        try {
            const response = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ login: emailValue, password: passwordValue })
            });


            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(errorText || 'Login failed');
            }


            const data = await response.json();
            sessionStorage.setItem('authToken', data.token);
            sessionStorage.setItem('currentUserId', data.userId);
            sessionStorage.setItem('currentUserRole', data.role);
            sessionStorage.setItem('currentUserEmail', data.email);
            sessionStorage.setItem('currentUsername', data.username || '');
            sessionStorage.setItem('currentUserFullName', data.fullName);

            const redirectUrl = sessionStorage.getItem('pendingRedirect');
            sessionStorage.removeItem('pendingRedirect');
            closeLoginModal();
            const isAdminUser = String(data.role || '').toLowerCase() === 'admin';
            const isAdminPage = /(^|\/)(admin[a-z]*|revenue|inventorymanagement|addproduct|editproduct)\.php/i.test(redirectUrl || '');
            if (isAdminUser) {
                // Admins always open the admin portal (or the admin page they were trying to reach).
                window.location.href = isAdminPage ? redirectUrl : './admin.php';
            } else {
                // Customers always land on the homepage after logging in.
                window.location.href = './index.php';
            }
        } catch (error) {
            alert('Login failed: ' + (error.message || 'Invalid credentials'));
        }
    });
}


function closeLoginModal() {
    if (!loginModal) return;
    loginModal.classList.remove('active');
    document.body.classList.remove('modal-open');
}


// Remove modal open state if login modal is dismissed elsewhere
if (loginModal) {
    loginModal.addEventListener('transitionend', () => {
        if (!loginModal.classList.contains('active')) {
            document.body.classList.remove('modal-open');
        }
    });
}
});