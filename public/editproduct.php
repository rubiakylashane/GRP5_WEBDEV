<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Admin | Uky Uky</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/globals.css">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 0; background-color: #faf9ee; color: #333; }
        * { box-sizing: border-box; }

        .layout-container { max-width: 1200px; margin: 0 auto; display: flex; gap: 40px; padding: 20px; align-items: start; }
        .preview-section { flex: 1; background: #fff; padding: 25px; border-radius: 6px; border: 1px solid #e5e5e5; }
        .preview-box {
            border: 1px solid #e5e5e5;
            border-radius: 6px;
            height: 320px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fdfdfd;
            color: #666;
            margin-bottom: 14px;
            overflow: hidden;
            cursor: pointer;
        }
        .preview-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .preview-note { margin: 0; font-size: 12px; color: #666; }

        .form-section { flex: 2; background: #fff; padding: 40px; border-radius: 6px; border: 1px solid #e5e5e5; }
        .form-section h3 { margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; font-size: 18px; }

        .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-group { flex: 1; display: flex; flex-direction: column; }
        .form-group label { font-size: 13px; font-weight: 600; margin-bottom: 8px; }
        .form-group input[type="text"], .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            outline: none;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: #fbce60; }

        .pill-group { display: flex; flex-wrap: wrap; gap: 10px; }
        .pill-label { display: block; position: relative; cursor: pointer; }
        .pill-label input { position: absolute; opacity: 0; cursor: pointer; }
        .pill-text { display: block; padding: 8px 16px; background: #f5f5f5; border: 1px solid #e5e5e5; border-radius: 20px; font-size: 13px; transition: all 0.2s; }
        .pill-label input:checked ~ .pill-text { background: #fbce60; border-color: #f7b92c; font-weight: 600; }

        .color-group { display: flex; flex-wrap: wrap; gap: 12px; }
        .color-swatch { width: 30px; height: 30px; border-radius: 50%; border: 2px solid #ddd; cursor: pointer; display: inline-block; }
        .color-swatch.active { border: 2px solid #333; transform: scale(1.1); }
        .bg-black { background: #000; } .bg-white { background: #fff; } .bg-red { background: #ff4d4d; } .bg-orange { background: #ffa64d; }
        .bg-yellow { background: #ffd24d; } .bg-green { background: #4dff4d; } .bg-blue { background: #4d4dff; } .bg-purple { background: #b34dff; }
        .bg-pink { background: #ff4da6; } .bg-brown { background: #8b4513; } .bg-gray { background: #808080; }

        .tag-input-row { display: flex; gap: 10px; align-items: center; }
        .tag-input-row input { flex: 1; }
        .btn-tag-add { border: 1px solid #d9d9d9; background: #fff; border-radius: 6px; padding: 10px 14px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .btn-tag-add:hover { background: #fafafa; }
        .tags-container { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .tag-chip { background: #f5f5f5; padding: 6px 10px; border-radius: 16px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; }
        .tag-remove { border: none; background: transparent; padding: 0; line-height: 1; font-size: 14px; cursor: pointer; color: #666; }
        .tag-remove:hover { color: #222; }

        .action-row { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; gap: 12px; }
        .action-buttons { display: flex; gap: 10px; }
        .btn-primary { background: #fbce60; border: none; padding: 12px 26px; font-weight: 700; font-size: 14px; border-radius: 4px; cursor: pointer; }
        .btn-primary:hover { background: #f7b92c; }
        .btn-danger { background: #fff; border: 1px solid #df4c4c; color: #df4c4c; padding: 12px 20px; font-weight: 700; font-size: 14px; border-radius: 4px; cursor: pointer; }
        .btn-danger:hover { background: #fff5f5; }

        .status-line { min-height: 18px; font-size: 13px; margin-top: 8px; }
        .status-line.error { color: #b42318; }
        .status-line.success { color: #067647; }

        @media (max-width: 980px) {
            .layout-container { flex-direction: column; }
            .form-row { flex-direction: column; }
            .action-row { flex-direction: column; align-items: stretch; }
            .action-buttons { width: 100%; }
            .action-buttons button { flex: 1; }
        }

        /* ---- Right-sized text + spacing (these win over the shared admin styles) ---- */
        .ukp-main .form-section h3 { font-size: 18px; font-weight: 700; }
        .ukp-main .form-group label { font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #333; }
        .ukp-main .form-section .form-group input[type="text"], .ukp-main .form-section .form-group textarea, .ukp-main .form-section .form-group select { font-size: 14px; padding: 10px 12px; line-height: 1.4; }
        .ukp-main .preview-note { font-size: 12px; line-height: 1.5; }
        .ukp-main .status-line { font-size: 12.5px; }
        @media (max-width: 700px) {
            .ukp-main .layout-container { gap: 16px; }
            .ukp-main .preview-section { padding: 14px; }
            .ukp-main .preview-box { height: 240px; margin-bottom: 10px; }
            .ukp-main .form-section { padding: 18px 14px; }
            .ukp-main .form-section h3 { font-size: 16px; margin-bottom: 14px; padding-bottom: 8px; }
            .ukp-main .form-group label { font-size: 12.5px; }
            .ukp-main .form-section .form-group input[type="text"], .ukp-main .form-section .form-group textarea, .ukp-main .form-section .form-group select { font-size: 15px; padding: 10px 12px; }
            .pill-group { gap: 8px; }
            .pill-text { padding: 7px 13px; font-size: 13px; }
            .color-group { gap: 10px; }
            .color-swatch { width: 28px; height: 28px; }
            .btn-tag-add { padding: 10px 12px; font-size: 12px; white-space: nowrap; }
            .tag-chip { font-size: 12px; padding: 5px 10px; }
            .ukp-main .action-row { margin-top: 20px; padding-top: 16px; gap: 14px; }
            .ukp-main .action-row .form-group { max-width: none !important; }
            .ukp-main .action-buttons { flex-wrap: wrap; gap: 10px; }
            .ukp-main .action-buttons button { flex: 1 1 140px; padding: 12px 14px; font-size: 13px; letter-spacing: .02em; }
        }
        /* iPhones zoom into any field under 16px, so only they get 16px fields */
        @supports (-webkit-touch-callout: none) {
            @media (max-width: 700px) {
                .ukp-main .form-section .form-group input[type="text"], .ukp-main .form-section .form-group textarea, .ukp-main .form-section .form-group select { font-size: 16px; }
            }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell allow-back">
    <?php admin_open('products'); ?>
<div class="layout-container">
        <aside class="preview-section">
            <input type="file" id="productPhotoInput" accept="image/*" style="display:none;">
            <div class="preview-box" id="imagePreviewBox">No image</div>
            <p class="preview-note">Click the image area to upload a new photo, then press Save Changes.</p>
        </aside>

        <section class="form-section">
            <h3>Edit Product</h3>
            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label>Product Name</label>
                    <input type="text" id="productNameInput" placeholder="Product name">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Price (PHP)</label>
                    <input type="text" id="productPriceInput" placeholder="0.00">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Brand Name</label>
                <input type="text" id="productBrandInput" placeholder="Brand">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Product Description</label>
                <textarea id="productDescriptionInput" rows="4" placeholder="Describe the item..."></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Category <span style="font-weight:400;font-size:12px;color:#888;">(choose one or more)</span></label>
                <div class="pill-group" id="categoryPills"><span style="color:#888;font-size:13px;">Loading categories...</span></div>
                <div style="margin-top:8px;font-size:12px;color:#888;">Pick up to 3 categories. Need another one? <a href="admincategories.php" style="color:inherit;">Manage categories</a></div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Size</label>
                <div class="pill-group">
                    <label class="pill-label"><input type="radio" name="size" value="XS"><span class="pill-text">XS</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="S"><span class="pill-text">S</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="M"><span class="pill-text">M</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="L"><span class="pill-text">L</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="XL"><span class="pill-text">XL</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="One Size"><span class="pill-text">One Size</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="Adjustable"><span class="pill-text">Adjustable</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="N/A"><span class="pill-text">N/A</span></label>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Condition</label>
                <div class="pill-group">
                    <label class="pill-label"><input type="radio" name="condition" value="Like New"><span class="pill-text">Like New</span></label>
                    <label class="pill-label"><input type="radio" name="condition" value="Excellent"><span class="pill-text">Excellent</span></label>
                    <label class="pill-label"><input type="radio" name="condition" value="Good"><span class="pill-text">Good</span></label>
                    <label class="pill-label"><input type="radio" name="condition" value="Fair"><span class="pill-text">Fair</span></label>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Color</label>
                <div class="color-group" id="productColorGroup">
                    <span class="color-swatch bg-black" data-color="Black"></span>
                    <span class="color-swatch bg-white" data-color="White"></span>
                    <span class="color-swatch bg-red" data-color="Red"></span>
                    <span class="color-swatch bg-orange" data-color="Orange"></span>
                    <span class="color-swatch bg-yellow" data-color="Yellow"></span>
                    <span class="color-swatch bg-green" data-color="Green"></span>
                    <span class="color-swatch bg-blue" data-color="Blue"></span>
                    <span class="color-swatch bg-purple" data-color="Purple"></span>
                    <span class="color-swatch bg-pink" data-color="Pink"></span>
                    <span class="color-swatch bg-brown" data-color="Brown"></span>
                    <span class="color-swatch bg-gray" data-color="Gray"></span>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Flaw Notes</label>
                <textarea id="productFlawNotesInput" rows="2" placeholder="List any flaws..."></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label>Product Tags</label>
                <div class="tag-input-row">
                    <input type="text" id="productTagInput" placeholder="Type a tag and press Enter">
                    <button type="button" class="btn-tag-add" id="addTagButton">Add Tag</button>
                </div>
                <div id="productTagsContainer" class="tags-container"></div>
            </div>

            <div class="action-row">
                <div class="form-group" style="max-width: 260px;">
                    <label>Status</label>
                    <select id="productStatusSelect">
                        <option value="AVAILABLE">Active / Published</option>
                        <option value="DRAFT">Draft (hidden from shop)</option>
                        <option value="SOLD">Sold</option>
                    </select>
                    <div class="status-line" id="statusLine"></div>
                </div>
                <div class="action-buttons">
                    <button type="button" id="deleteProductButton" class="btn-danger">DELETE PRODUCT</button>
                    <button type="button" id="saveProductButton" class="btn-primary">SAVE CHANGES</button>
                </div>
            </div>
        </section>
    </div>
    <?php admin_close(); ?>

    <script>
        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }
        const params = new URLSearchParams(window.location.search);
        const productId = params.get('productId');

        const imagePreviewBox = document.getElementById('imagePreviewBox');
        const productPhotoInput = document.getElementById('productPhotoInput');
        const productNameInput = document.getElementById('productNameInput');
        const productPriceInput = document.getElementById('productPriceInput');
        const productBrandInput = document.getElementById('productBrandInput');
        const productDescriptionInput = document.getElementById('productDescriptionInput');
        const productFlawNotesInput = document.getElementById('productFlawNotesInput');
        const productStatusSelect = document.getElementById('productStatusSelect');
        const saveProductButton = document.getElementById('saveProductButton');
        const deleteProductButton = document.getElementById('deleteProductButton');
        const productTagInput = document.getElementById('productTagInput');
        const addTagButton = document.getElementById('addTagButton');
        const productTagsContainer = document.getElementById('productTagsContainer');
        const colorSwatches = document.querySelectorAll('.color-swatch');
        const statusLine = document.getElementById('statusLine');

        let loadedProduct = null;
        let productTags = [];
        let selectedColor = 'Black';
        let selectedImageFile = null;

        function setStatus(message, type) {
            statusLine.textContent = message || '';
            statusLine.className = 'status-line' + (type ? (' ' + type) : '');
        }

        function buildRequestHeaders() {
            if (typeof getAuthHeaders === 'function') {
                return getAuthHeaders();
            }
            const token = sessionStorage.getItem('authToken');
            return token ? { Authorization: 'Bearer ' + token } : {};
        }

        // Categories come from the Categories page (database). If this product still carries a category
        // that no longer exists, it is shown too so saving does not silently move the product.
        async function loadCategories(currentList) {
            const box = document.getElementById('categoryPills');
            const names = [];
            try {
                const res = await fetch('/api/admin/categories', { headers: buildRequestHeaders() });
                if (!res.ok) throw new Error('Could not load categories.');
                const list = await res.json();
                (Array.isArray(list) ? list : []).forEach(c => names.push(c.name));
            } catch (error) {
                console.error(error);
            }
            (Array.isArray(currentList) ? currentList : [currentList]).forEach(current => {
                if (current && !names.some(n => n.toLowerCase() === String(current).toLowerCase())) names.push(current);
            });
            box.innerHTML = '';
            if (!names.length) {
                box.innerHTML = '<span style="color:#888;font-size:13px;">No categories yet.</span>';
                return;
            }
            names.forEach(name => {
                const label = document.createElement('label');
                label.className = 'pill-label';
                const input = document.createElement('input');
                input.type = 'checkbox'; input.name = 'category'; input.value = name;
                const text = document.createElement('span');
                text.className = 'pill-text'; text.textContent = name;
                label.append(input, text);
                box.appendChild(label);
            });
        }

        function setRadioValue(name, value, fallback) {
            const radios = document.querySelectorAll(`input[name="${name}"]`);
            const selected = String(value || fallback || '').toLowerCase();
            let matched = false;
            radios.forEach(radio => {
                const isMatch = radio.value.toLowerCase() === selected;
                radio.checked = isMatch;
                if (isMatch) matched = true;
            });
            if (!matched && radios.length > 0) {
                radios[0].checked = true;
            }
        }

        // A product can be in several categories; the first one ticked (in list order) is saved as its main category.
        function setCategoryChecks(list) {
            const wanted = (Array.isArray(list) ? list : [list]).map(v => String(v || '').toLowerCase());
            document.querySelectorAll('input[name="category"]').forEach(box => { box.checked = wanted.includes(box.value.toLowerCase()); });
            applyCategoryLimit();
        }

        function getCheckedCategories() {
            return Array.from(document.querySelectorAll('input[name="category"]:checked')).map(node => node.value);
        }

        // A product can be in at most MAX_CATEGORIES categories: once that many are ticked, the rest are greyed out.
        const MAX_CATEGORIES = 3;
        function applyCategoryLimit() {
            const boxes = Array.from(document.querySelectorAll('input[name="category"]'));
            const full = boxes.filter(b => b.checked).length >= MAX_CATEGORIES;
            boxes.forEach(b => {
                b.disabled = full && !b.checked;
                if (b.parentElement) b.parentElement.style.opacity = b.disabled ? '.45' : '';
            });
        }
        document.getElementById('categoryPills').addEventListener('change', applyCategoryLimit);

        function getCheckedValue(name, fallback) {
            const selected = document.querySelector(`input[name="${name}"]:checked`);
            return selected ? selected.value : fallback;
        }

        function splitDescriptionFields(description) {
            const lines = String(description || '').split(/\r?\n/).map(v => v.trim()).filter(Boolean);
            let flawNotes = '';
            const tags = [];
            const baseLines = [];

            lines.forEach(line => {
                const lower = line.toLowerCase();
                if (lower.startsWith('flaw notes:')) {
                    flawNotes = line.slice(11).trim();
                    return;
                }
                if (lower.startsWith('tags:')) {
                    line.slice(5).split(',').map(v => v.trim()).filter(Boolean).forEach(tag => tags.push(tag));
                    return;
                }
                baseLines.push(line);
            });

            return {
                description: baseLines.join('\n'),
                flawNotes,
                tags
            };
        }

        function buildMergedDescription(description, flawNotes, tags) {
            const parts = [];
            const core = String(description || '').trim();
            if (core) parts.push(core);
            const flaws = String(flawNotes || '').trim();
            if (flaws) parts.push('Flaw Notes: ' + flaws);
            if (Array.isArray(tags) && tags.length) parts.push('Tags: ' + tags.join(', '));
            return parts.join('\n');
        }

        function renderTags() {
            productTagsContainer.innerHTML = '';
            productTags.forEach((tag, index) => {
                const chip = document.createElement('span');
                chip.className = 'tag-chip';
                chip.innerHTML = `<span>${tag}</span><button type="button" class="tag-remove" aria-label="Remove ${tag}" data-index="${index}">x</button>`;
                productTagsContainer.appendChild(chip);
            });
        }

        function addTagsFromText(rawText) {
            const candidates = String(rawText || '')
                .split(',')
                .map(v => v.trim())
                .filter(Boolean)
                .map(v => v.slice(0, 30));

            candidates.forEach(tag => {
                if (!productTags.some(existing => existing.toLowerCase() === tag.toLowerCase())) {
                    productTags.push(tag);
                }
            });

            renderTags();
        }

        function setImagePreview(src) {
            if (!src) {
                imagePreviewBox.textContent = 'No image';
                return;
            }
            imagePreviewBox.innerHTML = `<img src="${src}" alt="Product image">`;
        }

        imagePreviewBox.addEventListener('click', () => {
            productPhotoInput.click();
        });

        productPhotoInput.addEventListener('change', () => {
            const file = productPhotoInput.files && productPhotoInput.files[0];
            if (!file) return;
            selectedImageFile = file;

            const reader = new FileReader();
            reader.onload = event => {
                setImagePreview(event.target.result);
            };
            reader.readAsDataURL(file);
        });

        function ensureAdminAccess() {
            const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
            if (!sessionStorage.getItem('authToken') || role !== 'admin') {
                if (window.ukayToast) ukayToast('Admin access required.', {type:'error'});
                window.location.href = './login.php?next=' + encodeURIComponent('./admin.php');
                return false;
            }
            return true;
        }

        async function loadProduct() {
            if (!productId) {
                setStatus('Missing productId in URL.', 'error');
                saveProductButton.disabled = true;
                deleteProductButton.disabled = true;
                return;
            }

            if (!ensureAdminAccess()) return;

            try {
                const response = await fetch(`/api/products/${encodeURIComponent(productId)}`, {
                    headers: buildRequestHeaders()
                });

                if (!response.ok) {
                    throw new Error('Failed to load product details.');
                }

                loadedProduct = await response.json();

                productNameInput.value = loadedProduct.itemName || '';
                productPriceInput.value = loadedProduct.price != null ? loadedProduct.price : '';
                productBrandInput.value = loadedProduct.style || '';
                productStatusSelect.value = loadedProduct.status || 'AVAILABLE';

                const split = splitDescriptionFields(loadedProduct.description || '');
                productDescriptionInput.value = split.description;
                productFlawNotesInput.value = split.flawNotes;
                productTags = split.tags;
                renderTags();

                const productCategories = (Array.isArray(loadedProduct.categories) && loadedProduct.categories.length) ? loadedProduct.categories : [loadedProduct.category];
                await loadCategories(productCategories);
                setCategoryChecks(productCategories);
                setRadioValue('size', loadedProduct.size, 'M');
                setRadioValue('condition', loadedProduct.itemCondition, 'Like New');

                selectedColor = loadedProduct.color || 'Black';
                colorSwatches.forEach(swatch => {
                    swatch.classList.toggle('active', swatch.dataset.color === selectedColor);
                });

                setImagePreview(loadedProduct.imagePath || './images/default-product.png');

                if (loadedProduct.status === 'SOLD' && loadedProduct.lockedByOrderId) {
                    // Sold items cannot go back on sale until their order is cancelled.
                    productStatusSelect.disabled = true;
                    setStatus('Sold in order #' + loadedProduct.lockedByOrderId + '. Its status is locked until that order is cancelled.', '');
                }

                if (loadedProduct.status === 'DELETED') {
                    // Details stay visible, but a deleted product must be restored before it can be changed.
                    setStatus('This product is deleted. Restore it from the Products page to edit it.', 'error');
                    saveProductButton.disabled = true;
                    deleteProductButton.disabled = true;
                }
            } catch (error) {
                console.error('Edit product init failed', error);
                setStatus(error.message || 'Unable to load product page.', 'error');
            }
        }

        colorSwatches.forEach(swatch => {
            swatch.addEventListener('click', () => {
                colorSwatches.forEach(s => s.classList.remove('active'));
                swatch.classList.add('active');
                selectedColor = swatch.dataset.color || selectedColor;
            });
        });

        addTagButton.addEventListener('click', () => {
            addTagsFromText(productTagInput.value);
            productTagInput.value = '';
            productTagInput.focus();
        });

        productTagInput.addEventListener('keydown', event => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addTagButton.click();
            }
        });

        productTagsContainer.addEventListener('click', event => {
            const removeButton = event.target.closest('.tag-remove');
            if (!removeButton) return;
            const index = Number(removeButton.dataset.index);
            if (Number.isInteger(index)) {
                productTags.splice(index, 1);
                renderTags();
            }
        });

        async function saveProduct() {
            if (!loadedProduct) return;

            addTagsFromText(productTagInput.value);

            const name = productNameInput.value.trim();
            const priceValue = productPriceInput.value.trim();

            if (!name || !priceValue) {
                setStatus('Product name and price are required.', 'error');
                return;
            }

            const price = parseFloat(priceValue.replace(/,/g, ''));
            if (Number.isNaN(price) || price <= 0) {
                setStatus('Price must be more than 0.', 'error');
                return;
            }

            const body = {
                ...loadedProduct,
                itemName: name,
                price,
                style: productBrandInput.value.trim(),
                category: (getCheckedCategories()[0] || loadedProduct.category),
                categories: (getCheckedCategories().length ? getCheckedCategories() : [loadedProduct.category]),
                size: getCheckedValue('size', 'M'),
                itemCondition: getCheckedValue('condition', 'Like New'),
                color: selectedColor,
                status: productStatusSelect.value,
                description: buildMergedDescription(
                    productDescriptionInput.value,
                    productFlawNotesInput.value,
                    productTags
                )
            };

            saveProductButton.disabled = true;
            saveProductButton.textContent = 'Saving...';
            setStatus('', '');

            try {
                // Save the details first. The photo is uploaded only after they are accepted, so a rejected
                // form can never leave a changed photo behind.
                const response = await fetch(`/api/products/${encodeURIComponent(productId)}`, {
                    method: 'PUT',
                    headers: {
                        ...buildRequestHeaders(),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(body)
                });

                if (!response.ok) {
                    let text = await response.text();
                    try {
                        const json = JSON.parse(text);
                        text = json?.message || json?.error || text;
                    } catch (_) {
                        // not JSON
                    }
                    throw new Error(text || 'Failed to update product.');
                }

                if (selectedImageFile) {
                    const imageForm = new FormData();
                    imageForm.append('image', selectedImageFile);

                    const imageResponse = await fetch(`/api/products/${encodeURIComponent(productId)}/image`, {
                        method: 'PUT',
                        headers: buildRequestHeaders(),
                        body: imageForm
                    });

                    if (!imageResponse.ok) {
                        let text = await imageResponse.text();
                        try {
                            const json = JSON.parse(text);
                            text = json?.message || json?.error || text;
                        } catch (_) {
                            // not JSON
                        }
                        const partial = new Error('Your changes were saved, but the new photo could not be uploaded: ' + (text || 'upload failed') + ' Please choose the photo again and save.');
                        partial.partial = true;
                        throw partial;
                    }
                }

                setStatus('Product updated successfully.', 'success');
                selectedImageFile = null;
                setTimeout(() => {
                    window.location.href = 'adminproducts.php';
                }, 500);
            } catch (error) {
                console.error('Update failed', error);
                setStatus(error.partial ? error.message : 'Unable to update product: ' + error.message, 'error');
            } finally {
                saveProductButton.disabled = false;
                saveProductButton.textContent = 'SAVE CHANGES';
            }
        }

        async function deleteProduct() {
            if (!loadedProduct) return;

            const confirmed = await window.ukayConfirm('Delete this product? It moves to the Deleted list on the Products page, where you can restore it.', {title:'Delete product', confirmText:'DELETE'});
            if (!confirmed) return;

            deleteProductButton.disabled = true;
            deleteProductButton.textContent = 'Deleting...';
            setStatus('', '');

            try {
                const response = await fetch(`/api/products/${encodeURIComponent(productId)}`, {
                    method: 'DELETE',
                    headers: buildRequestHeaders()
                });

                if (!response.ok) {
                    let text = await response.text();
                    try {
                        const json = JSON.parse(text);
                        text = json?.message || json?.error || text;
                    } catch (_) {
                        // not JSON
                    }
                    throw new Error(text || 'Failed to delete product.');
                }

                setStatus('Product moved to Deleted.', 'success');
                setTimeout(() => {
                    window.location.href = 'adminproducts.php';
                }, 350);
            } catch (error) {
                console.error('Delete failed', error);
                setStatus('Unable to delete product: ' + error.message, 'error');
            } finally {
                deleteProductButton.disabled = false;
                deleteProductButton.textContent = 'DELETE PRODUCT';
            }
        }

        saveProductButton.addEventListener('click', saveProduct);
        deleteProductButton.addEventListener('click', deleteProduct);

        loadProduct();
    </script>
<?php admin_scripts(); ?>
<script src="./js/back-button.js" data-target=".layout-container" data-fallback="./adminproducts.php"></script>
<style>.layout-container > #globalBackBtn { margin: 4px -20px 0 0; }</style>
</body>
</html>