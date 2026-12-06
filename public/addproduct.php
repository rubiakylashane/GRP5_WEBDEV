<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/admin_layout.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Admin | Uky Uky</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/addproduct.css">
    <link rel="stylesheet" href="./css/globals.css">
    <style>
        /* Base Styles */
        body { font-family: 'Inter', sans-serif; margin: 0; background-color: #faf9ee; color: #333; }
        * { box-sizing: border-box; }
        
        .layout-container { max-width: 1200px; margin: 0 auto; display: flex; gap: 40px; padding: 20px; align-items: start; }
        
        /* Left Column: Image Upload Preview */
        .upload-section { flex: 1; background: white; padding: 25px; border-radius: 6px; border: 1px solid #e5e5e5; }
        .upload-box { border: 2px dashed #ccc; border-radius: 6px; height: 300px; display: flex; flex-direction: column; justify-content: center; align-items: center; background: #fdfdfd; cursor: pointer; color: #666; margin-bottom: 20px; }
        .upload-box:hover { border-color: #fbce60; background: #fff9e6; }
        .upload-box i { font-size: 40px; margin-bottom: 10px; color: #999; }
        .tag-input-row { display: flex; gap: 10px; align-items: center; }
        .tag-input-row input { flex: 1; }
        .btn-tag-add { border: 1px solid #d9d9d9; background: #fff; border-radius: 6px; padding: 10px 14px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .btn-tag-add:hover { background: #fafafa; }
        .tags-container { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .tag-chip { background: #f5f5f5; padding: 6px 10px; border-radius: 16px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; }
        .tag-remove { border: none; background: transparent; padding: 0; line-height: 1; font-size: 14px; cursor: pointer; color: #666; }
        .tag-remove:hover { color: #222; }

        /* Right Column: Form */
        .form-section { flex: 2; background: white; padding: 40px; border-radius: 6px; border: 1px solid #e5e5e5; }
        .form-section h3 { margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px; font-size: 18px; }
        
        .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-group { flex: 1; display: flex; flex-direction: column; }
        .form-group label { font-size: 13px; font-weight: 600; margin-bottom: 8px; }
        .form-group input[type="text"], .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: 'Inter', sans-serif; font-size: 14px; outline: none; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: #fbce60; }
        
        /* Selection Pills (Categories, Sizes, Condition) */
        .pill-group { display: flex; flex-wrap: wrap; gap: 10px; }
        .pill-label { display: block; position: relative; cursor: pointer; }
        .pill-label input { position: absolute; opacity: 0; cursor: pointer; }
        .pill-text { display: block; padding: 8px 16px; background: #f5f5f5; border: 1px solid #e5e5e5; border-radius: 20px; font-size: 13px; transition: all 0.2s; }
        .pill-label input:checked ~ .pill-text { background: #fbce60; border-color: #f7b92c; font-weight: 600; }

        /* Color Selection */
        .color-group { display: flex; flex-wrap: wrap; gap: 12px; }
        .color-swatch { width: 30px; height: 30px; border-radius: 50%; border: 2px solid #ddd; cursor: pointer; display: inline-block; }
        .color-swatch.active { border: 2px solid #333; transform: scale(1.1); }
        .bg-black { background: #000; } .bg-white { background: #fff; } .bg-red { background: #ff4d4d; } .bg-orange { background: #ffa64d; }
        .bg-yellow { background: #ffd24d; } .bg-green { background: #4dff4d; } .bg-blue { background: #4d4dff; } .bg-purple { background: #b34dff; }
        .bg-pink { background: #ff4da6; } .bg-brown { background: #8b4513; } .bg-gray { background: #808080; }

        /* Action Row */
        /* Action Row */
.action-row { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; }
.btn-submit { background: #fbce60; border: none; padding: 12px 40px; font-weight: 700; font-size: 14px; border-radius: 4px; cursor: pointer; }
        .btn-submit:hover { background: #f7b92c; }

        /* ==== Mobile only (phones). Desktop / tablet layouts above are untouched. ==== */
        @media (max-width: 600px) {
            body.admin-shell { font-size: 14px; }
            .ukp-main .upload-section, .ukp-main .form-section { padding: 16px; border-radius: 12px; }
            .ukp-main .upload-box { height: 190px; margin-bottom: 0; font-size: 14px; font-weight: 600; text-align: center; padding: 0 12px; }
            .upload-box i { font-size: 34px; margin-bottom: 8px; }

            /* Section titles + labels */
            .form-section h3 { font-size: 16px; font-weight: 800; margin-bottom: 14px; padding-bottom: 8px; }
            .form-section h3:not(:first-of-type) { margin-top: 8px; }
            .form-group > label { font-size: 12px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #6b6551; margin-bottom: 6px; }
            .ukp-main .form-row { gap: 12px; margin-bottom: 12px; }
            .form-section .form-group { margin-bottom: 18px !important; }
            .form-section .form-row .form-group { margin-bottom: 0 !important; }

            /* Fields: 16px stops iOS zooming in, 44px tap height */
            .ukp-main .form-group input[type="text"], .ukp-main .form-group select { height: 46px; padding: 0 12px; font-size: 16px; border-radius: 10px; }
            .ukp-main .form-group textarea { padding: 12px; font-size: 16px; line-height: 1.4; border-radius: 10px; min-height: 96px; }
            .form-group input:focus, .form-group textarea:focus, .form-group select:focus { box-shadow: 0 0 0 3px rgba(251, 206, 96, .35); }

            /* Pills: even spacing, comfortable tap size */
            .pill-group { gap: 8px; }
            .form-group .pill-label { margin: 0; }
            .pill-text { padding: 9px 15px; font-size: 14px; line-height: 1.2; border-radius: 999px; }
            .pill-label input { width: 100%; height: 100%; margin: 0; left: 0; top: 0; }
            #categoryPills + div { font-size: 12px !important; }

            /* Colour swatches */
            .color-group { gap: 10px; }
            .color-swatch { width: 34px; height: 34px; }

            /* Tags: input on its own row, Add Tag button full width under it */
            .tag-input-row { flex-wrap: wrap; gap: 8px; }
            .ukp-main .tag-input-row input { flex: 1 1 100%; }
            .btn-tag-add { flex: 1 1 100%; height: 44px; font-size: 13px; }
            .tag-chip { font-size: 13px; padding: 7px 12px; }

            /* Status + submit */
            .action-row { margin-top: 24px; padding-top: 18px; gap: 16px; }
            .action-row .form-group { width: 100% !important; margin-bottom: 0 !important; }
            .btn-submit { width: 100%; height: 48px; padding: 0; font-size: 14px; letter-spacing: .04em; }
        }
    </style>
    <?php admin_head(); ?>
</head>
<body class="admin-shell allow-back">

    <?php admin_open('products'); ?>
<div class="layout-container">
        <aside class="upload-section">
            <input type="file" id="productPhotoInput" accept="image/*" style="display: none;">
            <div class="upload-box">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <div>Upload Photo Here</div>
            </div>
        </aside>

        <section class="form-section">
            
            <h3>Basic Product Information</h3>
            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label>Product Name</label>
                    <input type="text" id="productNameInput" placeholder="e.g. Vintage Plaid Button Down">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Price (PHP)</label>
                    <input type="text" id="productPriceInput" placeholder="0.00">
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label>Brand Name</label>
                <input type="text" id="productBrandInput" placeholder="e.g. Levi's, Unbranded">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label>Product Description</label>
                <textarea id="productDescriptionInput" rows="4" placeholder="Describe the item..."></textarea>
            </div>
            <div class="form-group" style="margin-bottom: 40px;">
                <label>Category <span style="font-weight:400;font-size:12px;color:#888;">(choose one or more)</span></label>
                <div class="pill-group" id="categoryPills"><span style="color:#888;font-size:13px;">Loading categories...</span></div>
                <div style="margin-top:8px;font-size:12px;color:#888;">Pick up to 3 categories. Need another one? <a href="admincategories.php" style="color:inherit;">Manage categories</a></div>
            </div>

            <div class="form-group" style="margin-bottom: 40px;">
                <label>Product Tags</label>
                <div class="tag-input-row">
                    <input type="text" id="productTagInput" placeholder="Type a tag and press Enter (e.g. vintage, y2k, streetwear)">
                    <button type="button" class="btn-tag-add" id="addTagButton">Add Tag</button>
                </div>
                <div id="productTagsContainer" class="tags-container"></div>
            </div>

            <h3>Product Details</h3>
            <div class="form-group" style="margin-bottom: 20px;">
                <label>Color</label>
                <div class="color-group" id="productColorGroup">
                    <span class="color-swatch bg-black active" data-color="Black"></span>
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
            <div class="form-group" style="margin-bottom: 40px;">
                <label>Size</label>
                <div class="pill-group">
                    <label class="pill-label"><input type="radio" name="size" value="XS"><span class="pill-text">XS</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="S"><span class="pill-text">S</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="M"><span class="pill-text">M</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="L"><span class="pill-text">L</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="XL"><span class="pill-text">XL</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="XXL"><span class="pill-text">XXL</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="One Size"><span class="pill-text">One Size</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="Adjustable"><span class="pill-text">Adjustable</span></label>
                    <label class="pill-label"><input type="radio" name="size" value="N/A"><span class="pill-text">N/A</span></label>
                </div>
            </div>

            <h3>Condition Section</h3>
            <div class="form-group" style="margin-bottom: 20px;">
                <label>Condition Rating</label>
                <div class="pill-group">
                    <label class="pill-label"><input type="radio" name="condition" value="Like New" checked><span class="pill-text">Like New</span></label>
                    <label class="pill-label"><input type="radio" name="condition" value="Excellent"><span class="pill-text">Excellent</span></label>
                    <label class="pill-label"><input type="radio" name="condition" value="Good"><span class="pill-text">Good</span></label>
                    <label class="pill-label"><input type="radio" name="condition" value="Fair"><span class="pill-text">Fair</span></label>
                </div>
            </div>
            <div class="form-group">
                <label>Flaw Notes</label>
                <textarea id="productFlawNotesInput" rows="2" placeholder="List any stains, tears, or missing buttons..."></textarea>
            </div>

            <div class="action-row">
                <div class="form-group" style="width: 200px;">
                    <label>Status</label>
                    <select id="productStatusSelect">
                        <option value="AVAILABLE">Active / Published</option>
                        <option value="DRAFT">Draft (hidden from shop)</option>
                    </select>
                </div>
                <button type="button" class="btn-submit" id="addProductButton">ADD ITEM</button>
            </div>

        </section>
    </div>
    <?php admin_close(); ?>

    <script>
        function logout() { if (window.ukayLogout) { window.ukayLogout(); return; } sessionStorage.clear(); window.location.replace('./index.php?modal=login'); }
        const uploadBox = document.querySelector('.upload-box');
        const productPhotoInput = document.getElementById('productPhotoInput');
        let categoryRadios = [];
        const sizeRadios = document.querySelectorAll('input[name="size"]');
        const conditionRadios = document.querySelectorAll('input[name="condition"]');
        const colorSwatches = document.querySelectorAll('.color-swatch');
        const addProductButton = document.getElementById('addProductButton');
        const productTagInput = document.getElementById('productTagInput');
        const addTagButton = document.getElementById('addTagButton');
        const productTagsContainer = document.getElementById('productTagsContainer');
        let selectedImageData = null;
        let selectedColor = 'Black';
        let productTags = [];

        function renderTags() {
            productTagsContainer.innerHTML = '';
            productTags.forEach((tag, index) => {
                const chip = document.createElement('span');
                chip.className = 'tag-chip';
                chip.innerHTML = `<span>${tag}</span><button type="button" class="tag-remove" aria-label="Remove ${tag}" data-index="${index}">×</button>`;
                productTagsContainer.appendChild(chip);
            });
        }

        function addTagsFromText(rawText) {
            const candidates = String(rawText || '')
                .split(',')
                .map(tag => tag.trim())
                .filter(tag => tag.length > 0);

            candidates.forEach(tag => {
                const normalized = tag.slice(0, 30);
                if (!productTags.some(existing => existing.toLowerCase() === normalized.toLowerCase())) {
                    productTags.push(normalized);
                }
            });

            renderTags();
        }

        uploadBox.addEventListener('click', () => {
            productPhotoInput.click();
        });

        productPhotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(event) {
                selectedImageData = event.target.result;
                uploadBox.style.backgroundImage = `url(${selectedImageData})`;
                uploadBox.style.backgroundSize = 'cover';
                uploadBox.style.backgroundPosition = 'center';
                uploadBox.style.color = 'transparent';
                uploadBox.style.border = 'none';
                uploadBox.innerHTML = '';
            };
            reader.readAsDataURL(file);
        });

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

        productTagInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addTagButton.click();
            }
        });

        productTagsContainer.addEventListener('click', (event) => {
            const removeButton = event.target.closest('.tag-remove');
            if (!removeButton) return;
            const index = Number(removeButton.dataset.index);
            if (Number.isInteger(index)) {
                productTags.splice(index, 1);
                renderTags();
            }
        });

        // Categories come from the Categories page (database), not a fixed list.
        async function loadCategories() {
            const box = document.getElementById('categoryPills');
            try {
                const res = await fetch('/api/admin/categories', { headers: buildRequestHeaders() });
                if (!res.ok) throw new Error('Could not load categories.');
                const list = await res.json();
                box.innerHTML = '';
                if (!Array.isArray(list) || !list.length) {
                    box.innerHTML = '<span style="color:#888;font-size:13px;">No categories yet.</span>';
                    return;
                }
                list.forEach((c, i) => {
                    const label = document.createElement('label');
                    label.className = 'pill-label';
                    const input = document.createElement('input');
                    input.type = 'checkbox'; input.name = 'category'; input.value = c.name; input.checked = (i === 0);
                    const text = document.createElement('span');
                    text.className = 'pill-text'; text.textContent = c.name;
                    label.append(input, text);
                    box.appendChild(label);
                });
                categoryRadios = document.querySelectorAll('input[name="category"]');
                applyCategoryLimit();
            } catch (error) {
                box.innerHTML = '<span style="color:#c62828;font-size:13px;">Could not load categories. Please refresh the page.</span>';
            }
        }

        // Every ticked category (a product can be in several). The first one is its main category.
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

        function getCheckedValue(nodes, fallback) {
            const checked = Array.from(nodes).find(node => node.checked);
            return checked ? checked.value : fallback;
        }

        function buildRequestHeaders() {
            const headers = {};
            if (typeof getAuthHeaders === 'function') {
                Object.assign(headers, getAuthHeaders());
            } else {
                const token = sessionStorage.getItem('authToken');
                if (token) headers['Authorization'] = 'Bearer ' + token;
            }
            return headers;
        }

        async function submitProduct() {
            const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
            if (!sessionStorage.getItem('authToken') || role !== 'admin') {
                if (window.ukayToast) ukayToast('Admin access required.', {type:'error'});
                window.location.href = 'login.php';
                return;
            }

            const name = document.getElementById('productNameInput').value.trim();
            const priceValue = document.getElementById('productPriceInput').value.trim();
            const brand = document.getElementById('productBrandInput').value.trim();
            const description = document.getElementById('productDescriptionInput').value.trim();
            const flaws = document.getElementById('productFlawNotesInput').value.trim();
            const status = document.getElementById('productStatusSelect').value;
            addTagsFromText(productTagInput.value);

            const tagsSuffix = productTags.length ? `\nTags: ${productTags.join(', ')}` : '';

            if (!name || !priceValue) {
                ukayToast('Product name and price are required.', {type:'error'});
                return;
            }

            const price = parseFloat(priceValue.replace(/,/g, ''));
            if (Number.isNaN(price) || price <= 0) {
                ukayToast('Price must be more than 0.', {type:'error'});
                return;
            }

            const categories = getCheckedCategories();
            const category = categories[0] || '';
            if (!category) {
                ukayToast('Please choose at least one category. Add one on the Categories page if the list is empty.', {type:'error'});
                return;
            }
            const size = getCheckedValue(sizeRadios, 'M');
            const itemCondition = getCheckedValue(conditionRadios, 'Like New');

            const productBody = {
                itemName: name,
                category,
                categories,
                price: price,
                stockQuantity: 1,
                description: (flaws ? `${description}\nFlaw Notes: ${flaws}` : description) + tagsSuffix,
                imagePath: '/images/default-product.png',
                size,
                itemCondition,
                status,
                style: brand
            };

            const requestUrl = '/api/admin/products';
            const formData = new FormData();
            formData.append('product', JSON.stringify(productBody));

            const selectedFile = productPhotoInput.files && productPhotoInput.files[0];
            if (selectedFile) {
                formData.append('image', selectedFile);
            }

            const requestOptions = {
                method: 'POST',
                headers: buildRequestHeaders(),
                body: formData
            };

            addProductButton.disabled = true;
            addProductButton.textContent = 'Saving...';

            try {
                const response = await fetch(requestUrl, requestOptions);

                if (!response.ok) {
                    let text = await response.text();
                    try {
                        const json = JSON.parse(text);
                        text = json?.message || json?.error || text;
                    } catch (_) {
                        // not JSON
                    }
                    throw new Error(text || 'Product save failed');
                }

                ukayToast('Product saved successfully.');
                window.location.href = 'adminproducts.php';
            } catch (error) {
                console.error('Add product failed', error);
                ukayToast(`Unable to save product: ${error.message}`, {type:'error'});
            } finally {
                addProductButton.disabled = false;
                addProductButton.textContent = 'ADD ITEM';
            }
        }

        addProductButton.addEventListener('click', submitProduct);

        loadCategories();
    </script>

<?php admin_scripts(); ?>
<script src="./js/back-button.js" data-target=".layout-container" data-fallback="./adminproducts.php"></script>
<style>.layout-container > #globalBackBtn { margin: 4px -20px 0 0; }</style>
</body>
</html>