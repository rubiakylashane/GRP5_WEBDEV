<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Review | Ukay Ukay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #faf9ee; padding-top: 110px; color: #111; }

        /* Same header as the product page (ItemDescription.php) */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 0 5%; background-color: rgba(32, 34, 38, 0.22); position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; height: 90px; box-sizing: border-box; transition: background-color 0.3s ease, backdrop-filter 0.3s ease, box-shadow 0.3s ease; }
        .navbar.scrolled { background-color: rgba(40, 44, 50, 0.78); backdrop-filter: blur(12px); box-shadow: 0 4px 18px rgba(0, 0, 0, 0.18); }
        .nav-left, .nav-right { display: flex; align-items: center; gap: 24px; }
        .brand-logo { height: 36px; width: auto; }
        .icon-btn { background: none; border: none; font-size: 20px; cursor: pointer; padding: 4px; display: flex; align-items: center; justify-content: center; color: #ffffff; text-decoration: none; transition: transform 0.2s ease; }
        .icon-btn:hover { transform: scale(1.05); }
        @media (max-width: 1024px) { .navbar { background-color: rgba(36, 36, 36, 0.78); backdrop-filter: blur(8px); } }
        @media (max-width: 640px) {
            body { padding-top: 76px; }
            .navbar { height: 56px; padding: 0 14px; }
            .nav-left, .nav-right { gap: 14px; }
        }

        .review-wrapper { max-width: 640px; margin: 40px auto; padding: 0 20px 80px; }

        /* Back button sits on the LEFT, beside the product box (in the page margin), so the product box and
           the review card share the same left/right edges and inner padding and everything lines up. */
        .product-row { position: relative; margin-bottom: 20px; }
        .product-row .gbb { position: absolute; left: -48px; top: 0; bottom: 0; height: 34px; margin: auto 0; }
        .product-row .product-preview { width: 100%; margin-bottom: 0; }
        .product-preview { display: flex; gap: 16px; align-items: center; background: white; border: 1px solid #e5e5e5; border-radius: 8px; padding: 20px 32px; }
        .product-preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #eee; flex: none; }
        .product-preview-info { min-width: 0; }
        .product-preview-info h2 { font-size: 18px; margin-bottom: 4px; overflow-wrap: anywhere; }
        .product-preview-info p { color: #666; font-size: 14px; }

        .review-card { background: white; border: 1px solid #e5e5e5; border-radius: 8px; padding: 32px; }
        .review-card h3 { font-size: 20px; margin-bottom: 24px; }

        .star-picker { display: flex; gap: 8px; margin-bottom: 24px; }
        .star-picker button { background: none; border: none; font-size: 36px; cursor: pointer; color: #ccc; transition: color 0.15s; line-height: 1; }
        .star-picker button.selected, .star-picker button:hover { color: #fbce60; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; font-size: 13px; margin-bottom: 8px; color: #333; }
        .form-group textarea { width: 100%; padding: 12px 14px; border: 1px solid #ddd; border-radius: 6px; font-family: 'Inter', sans-serif; font-size: 14px; resize: vertical; min-height: 120px; outline: none; transition: border-color 0.2s; }
        .form-group textarea:focus { border-color: #fbce60; }

        .submit-btn { width: 100%; padding: 14px; background: #fbce60; border: none; border-radius: 6px; font-weight: 700; font-size: 15px; cursor: pointer; transition: background 0.2s; }
        .submit-btn:hover { background: #e8bc4f; }
        .submit-btn:disabled { background: #ddd; color: #999; cursor: not-allowed; }

        #reviewMessage { margin-top: 16px; padding: 12px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; display: none; }
        #reviewMessage.success { background: #e8f5e9; color: #2e7d32; }
        #reviewMessage.error { background: #ffebee; color: #c62828; }

        .review-note { display: none; margin-bottom: 20px; padding: 12px 14px; border-radius: 6px; font-size: 13px; line-height: 1.5; border: 1px solid #f3e2ac; background: #fff8e1; color: #6b5200; }
        .review-note.show { display: block; }
        .review-note.locked { background: #f3f3f3; border-color: #ddd; color: #555; }
        .review-note.warn { background: #ffebee; border-color: #f0c4c0; color: #8a1f1f; }
        .name-choice { border: 1px solid #e5e5e5; border-radius: 8px; padding: 14px 16px; margin-bottom: 20px; background: #fcfcf7; }
        .name-choice legend { font-weight: 700; font-size: 13px; color: #333; padding: 0 6px; }
        .name-choice label { display: flex; align-items: flex-start; gap: 10px; padding: 8px 0; font-size: 14px; cursor: pointer; }
        .name-choice input { margin-top: 3px; accent-color: #fbce60; }
        .name-choice small { display: block; color: #777; font-size: 12px; margin-top: 2px; }
        .name-preview { margin-top: 6px; padding-top: 10px; border-top: 1px dashed #ddd; font-size: 13px; color: #555; }
        .name-preview b { color: #111; font-family: monospace; font-size: 14px; }
        .name-choice.disabled label { cursor: default; opacity: .75; }
        .char-count { text-align: right; font-size: 12px; color: #888; margin-top: 4px; }
        .star-picker.readonly button { cursor: default; pointer-events: none; }
        .form-group textarea:disabled { background: #f6f6f6; color: #555; }
        /* No spare margin on narrow screens: the button sits on top, above the product box */
        @media (max-width: 760px) {
            .product-row .gbb { position: static; left: auto; top: auto; bottom: auto; margin: 0 0 12px 0; height: auto; }
        }
        @media (max-width: 520px) {
            .review-wrapper { margin-top: 24px; padding: 0 16px 60px; }
            .product-preview { padding: 16px 20px; }
            .review-card { padding: 24px 20px; }
            .product-preview img { width: 64px; height: 64px; }
            .star-picker { gap: 4px; justify-content: space-between; max-width: 260px; }
        }
    </style>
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

<div class="review-wrapper">
    <div class="product-row">
    <div class="product-preview">
        <img id="productImg" src="./images/item1.jpg" alt="Product" onerror="this.src='./images/item1.jpg'">
        <div class="product-preview-info">
            <h2 id="productName">Loading product…</h2>
            <p id="productMeta">—</p>
        </div>
    </div>
    </div>

    <div class="review-card">
        <h3 id="formTitle">How was your experience?</h3>
        <div class="review-note" id="reviewNote"></div>

        <div class="star-picker" id="starPicker">
            <button type="button" data-rating="1"><i class="fa-solid fa-star"></i></button>
            <button type="button" data-rating="2"><i class="fa-solid fa-star"></i></button>
            <button type="button" data-rating="3"><i class="fa-solid fa-star"></i></button>
            <button type="button" data-rating="4"><i class="fa-solid fa-star"></i></button>
            <button type="button" data-rating="5"><i class="fa-solid fa-star"></i></button>
        </div>

        <div class="form-group">
            <label for="reviewComment">Your review</label>
            <textarea id="reviewComment" maxlength="1000" placeholder="Tell us about your experience with this item — quality, fit, shipping speed, etc."></textarea>
            <div class="char-count"><span id="charCount">0</span> / 1000</div>
        </div>

        <fieldset class="name-choice" id="nameChoice">
            <legend>How should your name appear?</legend>
            <label><input type="radio" name="nameMode" value="hide" checked>
                <span>Hide my username <small>Part of it is replaced with asterisks.</small></span></label>
            <label><input type="radio" name="nameMode" value="show">
                <span>Show my username <small>Everyone can see it next to your review.</small></span></label>
            <div class="name-preview">Others will see: <b id="namePreview">Customer</b></div>
        </fieldset>

        <button class="submit-btn" id="submitReviewBtn" onclick="submitReview()">Submit Review</button>
        <div id="reviewMessage"></div>
    </div>
</div>

<script src="./js/jquery-3.6.0.min.js"></script>
<script src="./js/notify.js"></script>
<script src="./js/app.js"></script>
<script>
    const params = new URLSearchParams(window.location.search);
    const productId = params.get('productId');
    const orderId = params.get('orderId');
    const userId = sessionStorage.getItem('currentUserId');
    const token = sessionStorage.getItem('authToken');
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};

    if (!userId) window.location.href = './login.php?next=' + encodeURIComponent(window.location.href);

    let selectedRating = 0;
    let existing = null;      // the customer's current review of this product (edit mode)
    let locked = false;       // true once the 7-day edit window has passed (or the form cannot be used)

    const stars = document.querySelectorAll('#starPicker button');
    const noteEl = document.getElementById('reviewNote');
    const commentEl = document.getElementById('reviewComment');
    const submitBtn = document.getElementById('submitReviewBtn');

    // Same masking rule as the server (review_mask_username in includes/routes/catalog.php), used only for the live preview.
    let myUsername = '';
    function maskName(u) {
        const a = Array.from(u || '');
        if (!a.length) return 'Customer';
        if (a.length <= 2) return a[0] + '*';
        return a[0] + '*'.repeat(Math.min(a.length - 2, 6)) + a[a.length - 1];
    }
    function showUsernameChosen() {
        const r = document.querySelector('input[name="nameMode"]:checked');
        return !!r && r.value === 'show';
    }
    function updateNamePreview() {
        const el = document.getElementById('namePreview');
        const name = myUsername || existingUsername;
        el.textContent = name ? (showUsernameChosen() ? name : maskName(name)) : (showUsernameChosen() ? 'your username' : 'a masked version of your username');
    }
    let existingUsername = '';
    document.querySelectorAll('input[name="nameMode"]').forEach(function(r) { r.addEventListener('change', updateNamePreview); });
    updateNamePreview();

    function fmtDate(iso) {
        const d = new Date(iso);
        return isNaN(d) ? '' : d.toLocaleString('en-PH', { year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });
    }
    function paintStars(n) {
        stars.forEach(function(b, i) { b.classList.toggle('selected', i < n); b.style.color = ''; });
    }
    function showNote(text, kind) {
        noteEl.textContent = text;
        noteEl.className = 'review-note show' + (kind ? ' ' + kind : '');
    }
    function showMessage(text, type) {
        const el = document.getElementById('reviewMessage');
        el.textContent = text;
        el.className = type;
        el.style.display = 'block';
    }
    function lockForm(note, kind) {
        locked = true;
        document.getElementById('starPicker').classList.add('readonly');
        commentEl.disabled = true;
        document.querySelectorAll('input[name="nameMode"]').forEach(function(r) { r.disabled = true; });
        document.getElementById('nameChoice').classList.add('disabled');
        submitBtn.style.display = 'none';
        showNote(note, kind || 'locked');
    }

    // Load product info
    if (productId) {
        fetch('/api/products/' + productId)
            .then(r => r.ok ? r.json() : null)
            .then(function(product) {
                if (!product) return;
                document.getElementById('productName').textContent = product.itemName || 'Product';
                document.getElementById('productMeta').textContent = [product.category, product.size, product.itemCondition].filter(Boolean).join(' · ') || '—';
                if (product.imagePath) {
                    const src = (/^https?:\/\//i.test(product.imagePath) ? product.imagePath : './' + product.imagePath.replace(/^(?:\.\/|\/)+/, ''));
                    document.getElementById('productImg').src = src;
                }
            })
            .catch(function() {});
    }

    // Decide between: write a new review / edit within 7 days / locked (read only) / not allowed yet
    function setupForm(data) {
        myUsername = data.myUsername || '';
        updateNamePreview();
        existing = data.mine || null;
        const days = data.editDays || 7;
        if (existing) {
            selectedRating = existing.rating;
            paintStars(selectedRating);
            commentEl.value = existing.comment || '';
            existingUsername = existing.reviewer || '';
            const modeEl = document.querySelector('input[name="nameMode"][value="' + (existing.showUsername ? 'show' : 'hide') + '"]');
            if (modeEl) modeEl.checked = true;
            updateNamePreview();
            document.getElementById('charCount').textContent = commentEl.value.length;
            if (existing.canEdit) {
                document.getElementById('formTitle').textContent = 'Edit your review';
                submitBtn.textContent = 'Save Changes';
                let msg = 'You can edit this review until ' + fmtDate(existing.editableUntil) + ' (' + days + ' days after you posted it). After that it is locked.';
                if (existing.status === 'HIDDEN') msg = 'Our team hid this review' + (existing.moderationReason ? ' (' + existing.moderationReason + ')' : '') + '. Only you can see it. ' + msg;
                else if (existing.status === 'PENDING') msg = 'This review is waiting for approval and only you can see it. ' + msg;
                showNote(msg, existing.status === 'PUBLISHED' ? '' : 'warn');
            } else {
                document.getElementById('formTitle').textContent = 'Your review';
                lockForm('This review is locked. Reviews can only be edited within ' + days + ' days of posting (that ended ' + fmtDate(existing.editableUntil) + ').');
            }
            return;
        }
        if (!data.canReview) {
            lockForm(data.reviewHint || 'You cannot review this item yet.');
        }
    }

    if (productId && userId) {
        fetch('/api/reviews/product/' + productId, { headers: authHeaders })
            .then(r => r.ok ? r.json() : null)
            .then(function(data) { if (data) setupForm(data); })
            .catch(function() {});
    }

    // Star picker logic
    stars.forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (locked) return;
            selectedRating = parseInt(this.dataset.rating);
            paintStars(selectedRating);
        });
        btn.addEventListener('mouseenter', function() {
            if (locked) return;
            const hoverRating = parseInt(this.dataset.rating);
            stars.forEach(function(b, i) { b.style.color = i < hoverRating ? '#fbce60' : ''; });
        });
        btn.addEventListener('mouseleave', function() {
            if (locked) return;
            paintStars(selectedRating);
        });
    });
    commentEl.addEventListener('input', function() {
        document.getElementById('charCount').textContent = this.value.length;
    });

    function submitReview() {
        if (locked) return;
        if (selectedRating === 0) { showMessage('Please select a star rating.', 'error'); return; }
        const comment = commentEl.value.trim();
        if (comment.length < 5) { showMessage('Please write at least 5 characters in your review.', 'error'); return; }
        if (!productId || !userId) { showMessage('Missing product or user information.', 'error'); return; }

        const editing = !!existing;
        submitBtn.disabled = true;
        submitBtn.textContent = editing ? 'Saving…' : 'Submitting…';

        const payload = { rating: selectedRating, comment: comment, showUsername: showUsernameChosen() };
        if (!editing) {
            payload.productId = parseInt(productId);
            payload.userId = parseInt(userId);
            if (orderId) payload.orderId = parseInt(orderId);
        }

        fetch(editing ? '/api/reviews/' + existing.reviewId : '/api/reviews', {
            method: editing ? 'PUT' : 'POST',
            headers: Object.assign({ 'Content-Type': 'application/json' }, authHeaders),
            body: JSON.stringify(payload)
        })
        .then(function(r) {
            if (!r.ok) return r.text().then(function(t) { throw new Error(t || 'Submission failed'); });
            return r.json();
        })
        .then(function(rv) {
            showMessage(rv.notice || (editing ? 'Your review was updated.' : 'Review submitted successfully! Thank you.'), 'success');
            submitBtn.textContent = editing ? 'Saved' : 'Review Submitted';
            setTimeout(function() { window.location.href = './ordermanagement.php'; }, 1800);
        })
        .catch(function(err) {
            submitBtn.disabled = false;
            submitBtn.textContent = editing ? 'Save Changes' : 'Submit Review';
            showMessage(err.message || 'Could not submit review. Please try again.', 'error');
        });
    }
</script>

<script src="./js/back-button.js" data-target=".product-row" data-fallback="./ordermanagement.php"></script>
<script src="./js/cart-badge.js"></script>
<script src="./js/notifications.js"></script>
</body>
</html>