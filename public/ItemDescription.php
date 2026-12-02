<?php require_once __DIR__.'/../includes/config.php'; ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Item Description</title>
    <link rel="stylesheet" href="./css/ItemDescription.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" defer></script>
      <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
</head>
  <body>
    <header class="navbar">
      <div class="nav-left">
        <button class="icon-btn" type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
        <a href="index.php"><img src="./images/logo.png" class="brand-logo" alt="Ukay Ukay"></a>
      </div>

      <div class="nav-right">
        <a href="index.php" class="icon-btn home-trigger" aria-label="Home"><i class="fa-solid fa-house"></i></a>
        <a data-nav-cart href="shoppingcart.php" class="icon-btn cart-trigger" aria-label="Cart"><i class="fa-solid fa-bag-shopping"></i></a>
        <a data-nav-profile href="ordermanagement.php" class="icon-btn profile-trigger" aria-label="Profile"><i class="fa-regular fa-user"></i></a>
      </div>
    </header>

    <div class="page-layout">
      <aside class="sidebar">
        <section class="product-image-section">
          <div class="main-image">
            <img id="mainImage" src="./images/item1.jpg" alt="Product image" />
          </div>
        </section>


      </aside>

      <main class="main-content">
        <section class="product-details-section">
          <div class="product-header-row">
            <span id="productBrand" class="brand">Brand</span>
            <h1 id="productTitle" class="product-title">Item Title</h1>
            <div class="price-block">
              <span id="productPrice" class="price">₱0.00</span>
              <span id="productCurrency" class="currency">PHP</span>
            </div>
          </div>

          <div class="meta-section">
            <div class="meta-row">
              <i class="fa-solid fa-scissors"></i>
              <div>
                <span id="productCategory">Category: —</span><br>
                <span id="productCondition">Condition: —</span><br>
                <span id="productSize">Size: —</span>
              </div>
            </div>

            <div class="shipping-info">
              <i class="fa-solid fa-truck"></i>
              <div>
                <div class="shipping-label">ships within 1-2 days</div>
                <div class="shipping-sublabel">7-day returns</div>
              </div>
            </div>
          </div>

          <section class="description">
            <p id="productDescription">
              Loading item details from the catalog...
            </p>
            <ul>
              <li id="productDetailSize">Size: —</li>
              <li id="productDetailCondition">Condition: —</li>
              <li id="productDetailMaterial">Material: —</li>
            </ul>
          </section>

          <div class="action-buttons">
            <button id="addToCartButton" class="btn-add-cart btn-add-cart-action" type="button">
              <span>ADD TO CART</span>
              <i class="fa-solid fa-cart-shopping"></i>
            </button>
            <button id="checkoutButton" class="btn-checkout" type="button">
              <span>CHECKOUT</span>
              <i class="fa-solid fa-cart-shopping"></i>
            </button>
          </div>

          <div class="secure-checkout">
            <span class="shield-icon"><i class="fa-regular fa-circle-check"></i></span>
            <span>Secure checkouts · Safe &amp; encrypted payments</span>
          </div>
        </section>

      </main>
    </div>

    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/app.js"></script>
    <script>
      function formatPrice(value) {
        if (value == null || value === '') return 'Price unavailable';
        const numberValue = Number(value);
        return Number.isNaN(numberValue) ? String(value) : `₱${numberValue.toFixed(2)}`;
      }

      function updateProductDetails(product) {
        if (!product) return;

        document.getElementById('mainImage').src = product.imagePath || './images/item1.jpg';
        document.getElementById('mainImage').alt = product.itemName || 'Product image';
        document.getElementById('productTitle').textContent = product.itemName || 'Untitled product';
        document.getElementById('productBrand').textContent = product.style || product.category || 'Fashion';
        document.getElementById('productPrice').textContent = formatPrice(product.price);
        document.getElementById('productCurrency').textContent = 'PHP';
        document.getElementById('productCategory').textContent = `Category: ${product.category || 'N/A'}`;
        document.getElementById('productCondition').textContent = `Condition: ${product.itemCondition || 'N/A'}`;
        document.getElementById('productSize').textContent = `Size: ${product.size || 'N/A'}`;
        document.getElementById('productDescription').textContent = product.description || 'No description available for this item.';
        document.getElementById('productDetailSize').textContent = `Size: ${product.size || 'N/A'}`;
        document.getElementById('productDetailCondition').textContent = `Condition: ${product.itemCondition || 'N/A'}`;
        document.getElementById('productDetailMaterial').textContent = `Material: ${product.style || 'Mixed fabric'}`;

        const addToCartButton = document.getElementById('addToCartButton');
        if (addToCartButton) {
          addToCartButton.dataset.productId = product.productId;
          addToCartButton.dataset.productName = product.itemName || 'item';
        }
      }

      function showProductError(message) {
        const description = document.getElementById('productDescription');
        if (description) description.textContent = message;
      }

      function attachItemActions() {
        const addToCartButton = document.getElementById('addToCartButton');
        const checkoutButton = document.getElementById('checkoutButton');

        if (addToCartButton) {
          addToCartButton.addEventListener('click', function (event) {
            const productId = this.dataset.productId;
            const productName = this.dataset.productName || 'item';
            const userId = sessionStorage.getItem('currentUserId');

            if (!productId || !userId) {
              return window.location.href = './login.php';
            }
            event.stopPropagation();   // the page-wide handler would add the item a second time

            fetch(`/api/cart/add?userId=${encodeURIComponent(userId)}&productId=${encodeURIComponent(productId)}`, {
              method: 'POST'
            })
              .then(response => {
                if (!response.ok) return response.text().then(text => { throw new Error(text || 'Unable to add to cart'); });
                ukayToast(`Added ${productName} to cart.`, { type: 'success', action: { label: 'VIEW CART', href: './shoppingcart.php' } });
              })
              .catch(error => ukayToast(error.message || 'Unable to add product to cart.', { type: 'error' }));
          });
        }

        if (checkoutButton) {
          // CHECKOUT here means "buy this item": only this item goes to the placing-order page,
          // whatever else is sitting in the cart.
          checkoutButton.addEventListener('click', function (event) {
            const productId = (addToCartButton && addToCartButton.dataset.productId) ||
              new URLSearchParams(window.location.search).get('productId');
            const userId = sessionStorage.getItem('currentUserId');
            const token = sessionStorage.getItem('authToken');

            if (!productId || !userId) {
              return window.location.href = './login.php';
            }
            event.stopPropagation();   // the page-wide handler would send the whole cart to checkout

            const headers = token ? { 'Authorization': 'Bearer ' + token } : {};
            checkoutButton.disabled = true;

            // Use the cart row if this item is already in the cart (no extra quantity), otherwise add it
            fetch('/api/cart/user/' + encodeURIComponent(userId), { headers: headers })
              .then(response => response.ok ? response.json() : [])
              .then(rows => {
                const mine = (rows || []).find(r => String((r.product && r.product.productId) || r.productId) === String(productId));
                if (mine) return Number(mine.cartId);
                return fetch(`/api/cart/add?userId=${encodeURIComponent(userId)}&productId=${encodeURIComponent(productId)}`, { method: 'POST', headers: headers })
                  .then(response => {
                    if (!response.ok) return response.text().then(text => { throw new Error(text || 'Unable to check out this item'); });
                    return response.json();
                  })
                  .then(data => Number(data.cartId));
              })
              .then(cartId => {
                sessionStorage.setItem('checkoutCartIds', JSON.stringify([cartId]));
                window.location.href = './checkout.php';
              })
              .catch(error => {
                checkoutButton.disabled = false;
                ukayToast(error.message || 'Unable to check out this item.', { type: 'error' });
              });
          });
        }
      }

      document.addEventListener('DOMContentLoaded', function () {
        const params = new URLSearchParams(window.location.search);
        const productId = params.get('productId');
        if (!productId) {
          showProductError('Unable to load item details. No product selected.');
          return;
        }

        fetch(`/api/products/${encodeURIComponent(productId)}`)
          .then(response => {
            if (!response.ok) return response.text().then(text => { throw new Error(text || 'Unable to load product details'); });
            return response.json();
          })
          .then(product => {
            updateProductDetails(product);
            attachItemActions();
          })
          .catch(error => {
            console.error('Product load error:', error);
            showProductError('Unable to load item details from the catalog.');
          });
      });
    </script>
  <script src="./js/back-button.js" data-target=".sidebar" data-fallback="./index.php"></script>
<script src="./js/cart-badge.js"></script>
<script src="./js/notifications.js"></script>
</body>
  </html>