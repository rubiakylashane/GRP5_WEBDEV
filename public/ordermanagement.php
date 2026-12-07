<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Purchases | Uky Uky</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; margin: 0; background-color: white; padding-top: 90px; }
        .layout { display: flex; min-height: calc(100vh - 90px); }
        .sidebar { width: 250px; background-color: #faf9ee; padding: 40px 20px 24px; border-right: 1px solid #e5e5e5; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between; position: sticky; top: 90px; align-self: flex-start; height: calc(100vh - 90px); overflow-y: auto; }
        .sidebar-foot { margin-top: 18px; padding-top: 16px; border-top: 1px solid #e5e5e5; }
        .sidebar-foot .sidebar-menu li { margin-bottom: 0; }
        .sidebar-foot .sidebar-menu a:hover { color: #9f2222; }
        .profile-section { text-align: center; margin-bottom: 40px; }
        .sidebar-toggle { display: none; } /* triple-bar button only appears on tablet / mobile */
        .profile-avatar { position: relative; width: 80px; height: 80px; margin: 0 auto 15px; }
        .profile-img { width: 100%; height: 100%; box-sizing: border-box; border-radius: 50%; border: 2px solid #333; display: flex; justify-content: center; align-items: center; font-size: 40px; background: white; overflow: hidden; }
        .profile-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .avatar-cam { position: absolute; right: -4px; bottom: -4px; width: 28px; height: 28px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; border: 2px solid #fff; background: #fbce60; color: #111; font-size: 12px; cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,.25); transition: background .15s, color .15s; }
        .avatar-cam:hover, .avatar-cam[aria-expanded="true"] { background: #111; color: #fff; }
        .avatar-cam:focus-visible { outline: 2px solid #111; outline-offset: 2px; }
        .avatar-menu { position: absolute; top: calc(100% + 10px); left: 50%; transform: translateX(-50%); z-index: 50; min-width: 170px; padding: 6px; background: #fff; border: 1px solid #e5e5e5; border-radius: 8px; box-shadow: 0 10px 28px rgba(0,0,0,.18); text-align: left; }
        .avatar-menu[hidden] { display: none; }
        .avatar-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; border: 0; border-radius: 6px; background: none; font: 600 13px/1.2 inherit; font-family: inherit; color: #111; cursor: pointer; text-align: left; }
        .avatar-menu button i { width: 16px; text-align: center; color: #666; }
        .avatar-menu button:hover, .avatar-menu button:focus-visible { background: #faf9ee; outline: none; }
        .avatar-menu #avatarRemove { color: #9f2222; }
        .avatar-menu #avatarRemove i { color: #9f2222; }
        .profile-name { font-weight: 700; font-size: 16px; margin: 0 0 5px; }
        .profile-username { font-size: 12px; color: #666; margin: 0 0 15px; }
        .btn-edit-profile { background: white; border: 1px solid #ccc; padding: 8px 20px; font-size: 12px; font-weight: 600; cursor: pointer; border-radius: 4px; }
        .btn-edit-profile:hover { background: #f5f5f5; }

        /* Edit profile modal */
        .ep-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); display: none; align-items: center; justify-content: center; z-index: 10000; padding: 20px; }
        .ep-overlay.show { display: flex; }
        .ep-modal { background: #fff; width: 100%; max-width: 440px; max-height: 90vh; overflow-y: auto; border-radius: 8px; padding: 28px; box-sizing: border-box; box-shadow: 0 10px 40px rgba(0,0,0,.25); }
        .ep-modal h2 { margin: 0 0 4px; font-size: 20px; }
        .ep-modal .ep-sub { margin: 0 0 20px; font-size: 12px; color: #666; }
        .ep-field { margin-bottom: 14px; }
        .ep-field label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; }
        .ep-field input { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        .ep-field input:focus { outline: none; border-color: #fbce60; box-shadow: 0 0 0 2px #fff3c4; }
        .ep-hint { font-size: 11px; color: #888; margin-top: 4px; }
        .ep-error { background: #fdecea; color: #b3261e; font-size: 12px; padding: 8px 12px; border-radius: 4px; margin-bottom: 14px; display: none; }
        .ep-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .ep-btn { padding: 10px 20px; font-size: 13px; font-weight: 700; border-radius: 4px; cursor: pointer; border: 1px solid #ccc; background: #fff; }
        .ep-btn.primary { background: #fbce60; border-color: #fbce60; }
        .ep-btn:disabled { opacity: .6; cursor: not-allowed; }
        .order-card:hover { border-color: #fbce60; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .order-card:focus-visible { outline: 2px solid #fbce60; outline-offset: 2px; }

        /* Order details */
        .od-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.5); display: none; align-items: center; justify-content: center; z-index: 10000; padding: 20px; }
        .od-overlay.show { display: flex; }
        .od-modal { position: relative; background: #fff; width: 100%; max-width: 720px; max-height: 92vh; overflow-y: auto; border-radius: 8px; padding: 28px 28px 24px; box-sizing: border-box; box-shadow: 0 16px 40px rgba(0,0,0,.3); }
        .od-close { position: absolute; top: 10px; right: 12px; width: 34px; height: 34px; border: 0; background: none; font-size: 28px; line-height: 32px; color: #444; cursor: pointer; border-radius: 50%; padding: 0; }
        .od-close:hover { background: #f2f2f2; color: #000; }
        .od-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding-right: 36px; margin-bottom: 18px; }
        .od-head h2 { margin: 0 0 4px; font-size: 20px; }
        .od-head .od-date { font-size: 12px; color: #777; }
        .od-status { font-size: 12px; font-weight: 800; color: #f47a55; letter-spacing: .04em; white-space: nowrap; }
        .od-status.status-delivered { color: #2e7d32; }
        .od-status.status-cancelled { color: #999; }
        .od-section { border-top: 1px solid #eee; padding: 16px 0; }
        .od-section h3 { margin: 0 0 10px; font-size: 12px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #333; }
        .od-item { display: flex; gap: 14px; padding: 8px 0; align-items: flex-start; }
        .od-item img { width: 72px; height: 72px; object-fit: cover; background: #f5f5f5; border-radius: 4px; flex: none; }
        .od-item-info { flex: 1; min-width: 0; }
        .od-item-info a { color: #111; font-weight: 700; font-size: 14px; text-decoration: none; }
        .od-item-info a:hover { color: #f47a55; }
        .od-item-info p { margin: 3px 0 0; font-size: 12px; color: #666; }
        .od-item-price { font-weight: 700; font-size: 14px; white-space: nowrap; }
        .od-grid { display: grid; grid-template-columns: 150px 1fr; gap: 8px 14px; font-size: 13px; }
        .od-grid dt { color: #777; }
        .od-grid dd { margin: 0; color: #111; overflow-wrap: anywhere; }
        .od-sum { display: flex; justify-content: space-between; font-size: 13px; padding: 4px 0; }
        .od-sum.total { border-top: 1px solid #eee; margin-top: 6px; padding-top: 10px; font-size: 15px; font-weight: 800; }
        .od-sum.discount { color: #2e7d32; }
        .od-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; }
        @media (max-width: 560px) { .od-grid { grid-template-columns: 1fr; gap: 2px 0; } .od-grid dd { margin-bottom: 8px; } }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li { margin-bottom: 20px; }
        .sidebar-menu a { text-decoration: none; color: #333; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 15px; cursor: pointer; }
        .sidebar-menu a.active { color: #000; }
        .sidebar-menu a:hover { color: #f47a55; }
        .main-content { flex: 1; padding: 40px 50px; background: white; }
        .page-title { font-size: 28px; margin: 0 0 5px; }
        .page-subtitle { font-size: 14px; color: #666; margin: 0 0 30px; }
        .tabs { display: flex; border-bottom: 1px solid #e5e5e5; margin-bottom: 30px; }
        .tab { padding: 15px 30px; font-size: 14px; font-weight: 600; color: #333; cursor: pointer; text-align: center; flex: 1; }
        .tab.active { background-color: #fff9e6; border-bottom: 2px solid #fbce60; }
        .tab:hover { background-color: #faf9ee; }
        .order-card { border: 1px solid #e5e5e5; border-radius: 4px; margin-bottom: 20px; }
        .order-header { display: flex; justify-content: space-between; padding: 15px 20px; border-bottom: 1px solid #e5e5e5; font-size: 12px; font-weight: 700; }
        .order-status { color: #f47a55; }
        .order-body { display: flex; padding: 0; }
        .product-details { flex: 1; display: flex; padding: 20px; gap: 20px; border-right: 1px solid #e5e5e5; flex-wrap: wrap; }
        .product-img { width: 100px; height: 100px; object-fit: cover; background: #f5f5f5; }
        .product-info h3 { margin: 0 0 5px; font-size: 14px; }
        .product-info p { font-size: 12px; color: #666; margin: 0 0 5px; }
        .product-price { color: #f47a55; font-weight: 700; margin-top: 15px; }
        .tracking-details { flex: 1.2; padding: 20px; }
        .tracking-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; }
        .tracking-text { font-size: 12px; font-weight: 700; }
        .tracking-number { font-weight: normal; }
        .copy-btn { color: #f47a55; text-decoration: underline; cursor: pointer; margin-left: 10px; }
        .action-buttons { display: flex; gap: 10px; }
        .btn-outline { background: white; border: 1px solid #ccc; padding: 6px 15px; font-size: 12px; cursor: pointer; border-radius: 4px; }
        .btn-outline:hover { background: #f5f5f5; }
        .timeline { display: flex; justify-content: space-between; position: relative; margin-bottom: 20px; }
        .timeline::before { content: ''; position: absolute; top: 15px; left: 10%; right: 10%; height: 2px; background: #e5e5e5; z-index: 1; }
        .timeline-progress { position: absolute; top: 15px; left: 10%; height: 2px; background: #fbce60; z-index: 2; }
        .step { text-align: center; z-index: 3; background: white; width: 25%; }
        .step-icon { width: 30px; height: 30px; border-radius: 50%; background: #e5e5e5; color: white; display: flex; justify-content: center; align-items: center; margin: 0 auto 10px; font-size: 14px; }
        .step.active .step-icon { background: #fbce60; color: black; }
        .step-label { font-size: 10px; font-weight: 700; }
        .status-message { background-color: #faf9ee; padding: 10px 15px; font-size: 12px; border-radius: 4px; }
        .empty-state { text-align: center; padding: 60px 20px; color: #666; }
        .empty-state i { font-size: 48px; margin-bottom: 15px; color: #ccc; }
        .order-date { font-weight: 400; color: #777; }
        .order-status.status-delivered { color: #2e7d32; }
        .order-status.status-cancelled { color: #999; }
        .order-footer { padding: 12px 20px; border-top: 1px solid #e5e5e5; display: flex; justify-content: flex-end; align-items: center; gap: 16px; flex-wrap: wrap; font-size: 13px; }
        .cancel-hint { font-size: 11px; color: #888; margin-right: auto; }
        .cancel-order-btn { background: #fff; color: #b3261e; border: 1px solid #b3261e; padding: 7px 16px; font-size: 12px; font-weight: 700; cursor: pointer; border-radius: 4px; }
        .cancel-order-btn:hover { background: #b3261e; color: #fff; }
        .cancel-order-btn:disabled { opacity: .6; cursor: not-allowed; }
        .order-footer strong { font-size: 15px; margin-left: 6px; }
        .review-btn { background: #fbce60; border: none; padding: 6px 14px; font-size: 12px; font-weight: 700; cursor: pointer; border-radius: 4px; margin-top: 8px; }

        /* Navbar */
        header.navbar { background-color: rgba(36, 36, 36, 0.50); backdrop-filter: blur(8px); position: fixed; top: 0; left: 0; width: 100%; height: 90px; display: flex; justify-content: space-between; align-items: center; padding: 0 5%; box-sizing: border-box; z-index: 9999; }
        .nav-icon-btn { background:none; border:none; color:white; font-size:20px; cursor:pointer; }
        .toggle-container { display: flex; background-color: rgba(255,255,255,0.2); padding: 3px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.3); margin-right: 12px; }
        .toggle-btn-nav { background: none; color: rgba(255,255,255,0.7); border: none; padding: 6px 20px; font-size: 11px; font-weight: 800; border-radius: 20px; cursor: pointer; }
        .toggle-btn-nav.active { background-color: #ffffff; color: #000000; }

        /* ---------- RESPONSIVE ---------- */
        .main-content { min-width: 0; }
        .product-info, .tracking-text { min-width: 0; overflow-wrap: anywhere; }

        /* Tablet: the profile sidebar becomes a compact panel above the orders */
        @media (max-width: 900px) {
            .layout { flex-direction: column; min-height: 0; }
            .sidebar { width: 100%; height: auto; position: static; border-right: 0; border-bottom: 1px solid #e5e5e5; padding: 20px 20px 16px; overflow-y: visible; }
            .profile-section { display: flex; align-items: center; gap: 14px; text-align: left; margin-bottom: 16px; }
            .profile-avatar { width: 56px; height: 56px; margin: 0; flex: none; }
            .profile-img { font-size: 26px; }
            .avatar-cam { width: 22px; height: 22px; font-size: 10px; right: -4px; bottom: -4px; }
            .avatar-menu { left: 0; transform: none; }
            .profile-text { flex: 1; min-width: 0; text-align: left; }
            .profile-name { font-size: 16px; margin: 0 0 2px; overflow-wrap: anywhere; }
            .profile-username { margin: 0; overflow-wrap: anywhere; }

            /* triple-bar button: opens / closes the menu */
            .sidebar-toggle { display: flex; align-items: center; justify-content: center; flex: none; width: 42px; height: 42px; margin-left: auto; background: #fff; border: 1px solid #ccc; border-radius: 6px; font-size: 18px; color: #222; cursor: pointer; }
            .sidebar-toggle:hover { background: #f5f5f5; }
            .sidebar-toggle:focus-visible { outline: 2px solid #fbce60; outline-offset: 2px; }
            .sidebar.menu-open .sidebar-toggle { background: #fff9e6; border-color: #fbce60; }

            /* menu stays hidden until the triple bar is tapped */
            .sidebar:not(.menu-open) .sidebar-top > .sidebar-menu,
            .sidebar:not(.menu-open) .sidebar-foot { display: none; }
            .sidebar .sidebar-menu { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
            .sidebar .sidebar-menu li { margin: 0; }
            .sidebar .sidebar-menu a { padding: 11px 12px; gap: 10px; background: #fff; border: 1px solid #e5e5e5; border-radius: 6px; font-size: 13px; }
            .sidebar .sidebar-menu a.active { border-color: #fbce60; background: #fff9e6; }
            .sidebar-foot { margin-top: 8px; padding-top: 0; border-top: 0; }
            .sidebar-foot .sidebar-menu { grid-template-columns: 1fr; }

            .main-content { padding: 28px 20px; }

            /* status tabs scroll sideways instead of cramming six into one row */
            .tabs { overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; margin-bottom: 20px; }
            .tabs::-webkit-scrollbar { display: none; }
            .tab { flex: 1 0 auto; padding: 13px 18px; white-space: nowrap; }

            /* order card: items on top, tracking underneath */
            .order-body { flex-direction: column; }
            .product-details { flex: none; border-right: 0; border-bottom: 1px solid #e5e5e5; }
            .tracking-details { flex: none; }
        }

        /* Mobile */
        @media (max-width: 600px) {
            body { padding-top: 64px; }
            header.navbar { height: 64px; padding: 0 16px; }
            header.navbar > div { gap: 16px !important; }
            header.navbar img { height: 28px !important; }
            .nav-icon-btn { font-size: 18px; }

            .sidebar { padding: 16px 14px 12px; }
            .main-content { padding: 20px 14px; }
            .page-title { font-size: 22px; }
            .page-subtitle { font-size: 13px; margin-bottom: 18px; }

            .order-header { flex-wrap: wrap; gap: 4px 12px; padding: 12px 14px; }
            .product-details { padding: 14px; gap: 14px; }
            .product-img { width: 80px; height: 80px; }
            .product-price { margin-top: 10px; }
            .tracking-details { padding: 14px; }
            .tracking-header { flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
            .step-label { font-size: 9px; }
            .order-footer { padding: 12px 14px; }
            .cancel-hint { flex: 1 1 100%; margin-right: 0; }

            /* order details + edit profile pop-ups */
            .od-overlay, .ep-overlay { padding: 12px; }
            .od-modal { padding: 22px 16px 18px; max-height: 94vh; }
            .od-head { flex-wrap: wrap; }
            .od-head h2 { font-size: 18px; overflow-wrap: anywhere; }
            .ep-modal { padding: 22px 18px; }
            .ep-field input { font-size: 16px; } /* stops iOS zooming into the field */
        }

        @media (max-width: 480px) {
            .od-item { flex-wrap: wrap; }
            .od-item-price { flex: 1 1 100%; padding-left: 86px; }
            .ep-actions { flex-direction: column-reverse; }
            .ep-btn { width: 100%; }
        }

        @media (max-width: 360px) {
            .sidebar .sidebar-menu { grid-template-columns: 1fr; }
            .product-details { flex-wrap: nowrap; }
            .product-img { width: 64px; height: 64px; }
        }
    </style>
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <script defer src="./js/password-visibility.js"></script>
</head>
<body>

    <header class="navbar">
        <div style="display: flex; align-items: center; gap: 30px;">
            <img src="./images/LOGO.png" style="height: 36px; width: auto; cursor:pointer;" alt="Logo" onclick="window.location.href='./index.php'">
        </div>
        <div data-notif-mount style="display: flex; align-items: center; gap: 24px;">
            <button class="nav-icon-btn" aria-label="Home" onclick="window.location.href='./index.php'"><i class="fa-solid fa-house"></i></button>
            <button data-nav-cart class="nav-icon-btn" aria-label="Cart" onclick="window.location.href='./shoppingcart.php'"><i class="fa-solid fa-bag-shopping"></i></button>
            <button data-nav-profile class="nav-icon-btn" aria-label="My account" onclick="window.location.href='./ordermanagement.php'"><i class="fa-regular fa-user"></i></button>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <div class="sidebar-top">
                <div class="profile-section">
                    <div class="profile-avatar">
                        <div class="profile-img" id="profileImg"><i class="fa-solid fa-user"></i></div>
                        <button type="button" class="avatar-cam" id="avatarCamBtn" aria-label="Change profile photo" aria-haspopup="menu" aria-expanded="false" aria-controls="avatarMenu"><i class="fa-solid fa-camera"></i></button>
                        <div class="avatar-menu" id="avatarMenu" role="menu" hidden>
                            <button type="button" role="menuitem" id="avatarUpload"><i class="fa-solid fa-image"></i> <span id="avatarUploadLabel">Upload photo</span></button>
                            <button type="button" role="menuitem" id="avatarRemove" hidden><i class="fa-regular fa-trash-can"></i> Remove photo</button>
                        </div>
                        <input type="file" id="avatarFile" accept="image/jpeg,image/png,image/webp" hidden>
                    </div>
                    <div class="profile-text">
                        <h2 class="profile-name" id="sidebarName">Loading...</h2>
                        <p class="profile-username" id="sidebarUsername">@user</p>
                    </div>
                    <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Open menu" aria-expanded="false" aria-controls="sidebarNav"><i class="fa-solid fa-bars"></i></button>
                </div>
                <ul class="sidebar-menu" id="sidebarNav">
                    <li><a class="active"><i class="fa-solid fa-receipt"></i> Orders</a></li>
                    <li><a id="editProfileLink"><i class="fa-regular fa-pen-to-square"></i> Edit Profile</a></li>
                    <li><a onclick="window.location.href='./shoppingcart.php'"><i class="fa-solid fa-cart-shopping"></i> My Cart</a></li>
                    <li><a onclick="window.location.href='./contact.php'"><i class="fa-regular fa-envelope"></i> Contact Support</a></li>
                </ul>
            </div>
            <div class="sidebar-foot">
                <ul class="sidebar-menu">
                    <li><a id="logoutSidebarBtn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                </ul>
            </div>
        </aside>

        <main class="main-content">
            <h1 class="page-title">My Purchases</h1>
            <p class="page-subtitle">Track and manage your orders</p>

            <div class="tabs">
                <div class="tab active" data-status="ALL">ALL</div>
                <div class="tab" data-status="PENDING">PENDING</div>
                <div class="tab" data-status="PACKED">PACKED</div>
                <div class="tab" data-status="SHIPPED">SHIPPED</div>
                <div class="tab" data-status="DELIVERED">DELIVERED</div>
                <div class="tab" data-status="CANCELLED">CANCELLED</div>
            </div>

            <div id="ordersContainer">
                <div class="empty-state"><i class="fa-solid fa-circle-notch fa-spin"></i><p>Loading your orders...</p></div>
            </div>
        </main>
    </div>

    <!-- Order details modal -->
    <div class="od-overlay" id="odOverlay" role="dialog" aria-modal="true" aria-labelledby="odTitle">
        <div class="od-modal">
            <button type="button" class="od-close" id="odClose" aria-label="Close">&times;</button>
            <div id="odBody"></div>
        </div>
    </div>

    <!-- Edit profile modal -->
    <div class="ep-overlay" id="epOverlay" role="dialog" aria-modal="true" aria-labelledby="epTitle">
        <form class="ep-modal" id="epForm" novalidate>
            <h2 id="epTitle">Edit Profile</h2>
            <p class="ep-sub">Update your account details.</p>
            <div class="ep-error" id="epError"></div>

            <div class="ep-field">
                <label for="epFullName">Full name *</label>
                <input type="text" id="epFullName" maxlength="150" required autocomplete="name">
            </div>
            <div class="ep-field">
                <label for="epUsername">Username *</label>
                <input type="text" id="epUsername" maxlength="30" required autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="Letters, numbers, . and _ (3-30)">
            </div>
            <div class="ep-field">
                <label for="epEmail">Email *</label>
                <input type="email" id="epEmail" maxlength="150" required autocomplete="email">
            </div>
            <div class="ep-field">
                <label for="epContact">Contact number</label>
                <input type="text" id="epContact" maxlength="30" autocomplete="tel" placeholder="e.g. 0917 123 4567">
            </div>
            <div class="ep-field">
                <label for="epAddress">Address</label>
                <input type="text" id="epAddress" maxlength="255" autocomplete="street-address">
            </div>
            <div class="ep-field">
                <label for="epPassword">New password</label>
                <input type="password" id="epPassword" maxlength="72" autocomplete="new-password" placeholder="Leave blank to keep current">
                <div class="ep-hint">At least 8 characters, with a letter and a number.</div>
            </div>
            <div class="ep-field">
                <label for="epConfirm">Confirm new password</label>
                <input type="password" id="epConfirm" maxlength="72" autocomplete="new-password">
            </div>

            <div class="ep-actions">
                <button type="button" class="ep-btn" id="epCancel">Cancel</button>
                <button type="submit" class="ep-btn primary" id="epSave">Save Changes</button>
            </div>
        </form>
    </div>

    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/notify.js"></script>
    <script src="./js/app.js"></script>
    <script>
        const userId = sessionStorage.getItem('currentUserId');
        const token = sessionStorage.getItem('authToken');

        if (!userId) {
            window.location.href = './login.php?next=./ordermanagement.php';
        }

        function authHeader() {
            return token ? { 'Authorization': 'Bearer ' + token } : {};
        }

        // Logout: handled by app.js / notify.js (asks for confirmation first)

        function esc(v) {
            return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }
        function money(n) { return '₱' + parseFloat(n || 0).toFixed(2); }

        // The customer's own reviews (productId -> review) so each delivered item shows Leave / Edit / View review.
        let myReviews = {};
        const myReviewsReady = fetch('/api/reviews/mine', { headers: authHeader() })
            .then(r => r.ok ? r.json() : [])
            .then(list => { (list || []).forEach(rv => { myReviews[rv.productId] = rv; }); })
            .catch(() => {});
        function reviewBtn(productId, orderId) {
            const rv = myReviews[productId];
            const label = !rv ? 'Leave Review' : (rv.canEdit ? 'Edit Review' : 'View Review');
            const title = rv && rv.canEdit ? ' title="You can edit this review until ' + esc(formatDate(rv.editableUntil)) + '"' : '';
            return '<button class="review-btn"' + title + ' onclick="window.location.href=\'./productreview.php?productId=' + encodeURIComponent(productId) + '&orderId=' + encodeURIComponent(orderId) + '\'">' + label + '</button>';
        }
        function formatDate(iso) {
            const d = new Date(iso);
            return isNaN(d) ? '' : d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        // Profile (name shows once, in the sidebar)
        let currentProfile = null;
        const cachedName = sessionStorage.getItem('currentUserFullName');
        if (cachedName) {
            document.getElementById('sidebarName').textContent = cachedName;
            document.getElementById('sidebarUsername').textContent = '@' + (sessionStorage.getItem('currentUsername') || (sessionStorage.getItem('currentUserEmail') || '').split('@')[0]);
        }
        if (userId) {
            fetch('/api/profile/' + userId, { headers: authHeader() })
                .then(r => r.json())
                .then(user => {
                    currentProfile = user;
                    renderSidebar(user);
                })
                .catch(() => {});
        }

        // ---------- Edit profile ----------
        const epOverlay = document.getElementById('epOverlay');
        const epError = document.getElementById('epError');
        const epSave = document.getElementById('epSave');

        function renderSidebar(user) {
            document.getElementById('sidebarName').textContent = user.fullName || user.email || 'User';
            document.getElementById('sidebarUsername').textContent = '@' + (user.username || (user.email || '').split('@')[0]);
        }

        function showEpError(msg) {
            epError.textContent = msg;
            epError.style.display = msg ? 'block' : 'none';
        }

        function openEditProfile() {
            const u = currentProfile || {};
            document.getElementById('epFullName').value = u.fullName || cachedName || '';
            document.getElementById('epUsername').value = u.username || sessionStorage.getItem('currentUsername') || '';
            document.getElementById('epEmail').value = u.email || sessionStorage.getItem('currentUserEmail') || '';
            document.getElementById('epContact').value = u.contactNo || '';
            document.getElementById('epAddress').value = u.address || '';
            document.getElementById('epPassword').value = '';
            document.getElementById('epConfirm').value = '';
            showEpError('');
            epOverlay.classList.add('show');
            document.getElementById('epFullName').focus();
        }

        function closeEditProfile() {
            epOverlay.classList.remove('show');
        }

        document.getElementById('editProfileLink').addEventListener('click', openEditProfile);
        document.getElementById('epCancel').addEventListener('click', closeEditProfile);
        epOverlay.addEventListener('click', function (e) { if (e.target === epOverlay) closeEditProfile(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeEditProfile(); });

        document.getElementById('epForm').addEventListener('submit', function (e) {
            e.preventDefault();
            showEpError('');

            const fullName = document.getElementById('epFullName').value.trim();
            const username = document.getElementById('epUsername').value.trim().toLowerCase();
            const email = document.getElementById('epEmail').value.trim();
            const contactNo = document.getElementById('epContact').value.trim();
            const address = document.getElementById('epAddress').value.trim();
            const password = document.getElementById('epPassword').value;
            const confirm = document.getElementById('epConfirm').value;

            // Client-side checks (the server validates again)
            if (!fullName) return showEpError('Full name is required.');
            if (!/^[a-z0-9][a-z0-9._]{2,29}$/.test(username)) return showEpError('Username must be 3-30 characters: letters, numbers, dots or underscores.');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return showEpError('Please enter a valid email address.');
            if (contactNo && !/^[0-9+\-\s()]{7,20}$/.test(contactNo)) return showEpError('Please enter a valid contact number.');
            if (password) {
                if (password.length < 8) return showEpError('Password must be at least 8 characters.');
                if (!/[A-Za-z]/.test(password) || !/\d/.test(password)) return showEpError('Password must contain at least one letter and one number.');
                if (password !== confirm) return showEpError('Passwords do not match.');
            }

            const payload = { fullName: fullName, username: username, email: email, contactNo: contactNo, address: address };
            if (password) payload.password = password;

            epSave.disabled = true;
            epSave.textContent = 'Saving...';
            fetch('/api/profile/' + userId, {
                method: 'PUT',
                headers: Object.assign({ 'Content-Type': 'application/json' }, authHeader()),
                body: JSON.stringify(payload)
            })
                .then(r => r.text().then(text => {
                    // Success = JSON user; errors come back as plain text
                    if (!r.ok) throw new Error(text || 'Could not update your profile.');
                    return JSON.parse(text);
                }))
                .then(user => {
                    currentProfile = user;
                    sessionStorage.setItem('currentUserFullName', user.fullName || '');
                    sessionStorage.setItem('currentUserEmail', user.email || '');
                    sessionStorage.setItem('currentUsername', user.username || '');
                    renderSidebar(user);
                    closeEditProfile();
                    ukayToast('Profile updated.', { type: 'success' });
                })
                .catch(err => showEpError(err.message))
                .finally(() => {
                    epSave.disabled = false;
                    epSave.textContent = 'Save Changes';
                });
        });

        // ---------- Optional profile photo ----------
        // The camera badge lets the customer add, change or remove a photo. Without one, the default user icon stays.
        // The photo is resized in the browser and kept on this device (localStorage), so no server change is needed.
        const AVATAR_KEY = 'ukayProfilePhoto_' + (userId || 'guest');
        const avatarImg = document.getElementById('profileImg');
        const avatarCam = document.getElementById('avatarCamBtn');
        const avatarMenu = document.getElementById('avatarMenu');
        const avatarFile = document.getElementById('avatarFile');
        const avatarRemove = document.getElementById('avatarRemove');

        function getAvatar() {
            try { return localStorage.getItem(AVATAR_KEY) || ''; } catch (e) { return ''; }
        }
        function applyAvatar() {
            const photo = getAvatar();
            if (photo) {
                avatarImg.innerHTML = '';
                const img = document.createElement('img');
                img.src = photo;
                img.alt = 'Profile photo';
                avatarImg.appendChild(img);
            } else {
                avatarImg.innerHTML = '<i class="fa-solid fa-user"></i>';
            }
            document.getElementById('avatarUploadLabel').textContent = photo ? 'Change photo' : 'Upload photo';
            avatarRemove.hidden = !photo;
        }
        function toggleAvatarMenu(open) {
            const show = typeof open === 'boolean' ? open : avatarMenu.hidden;
            avatarMenu.hidden = !show;
            avatarCam.setAttribute('aria-expanded', show ? 'true' : 'false');
        }
        // Crop to a centred square and shrink to 256px so it stays small.
        function resizePhoto(file) {
            return new Promise(function (resolve, reject) {
                const reader = new FileReader();
                reader.onerror = reject;
                reader.onload = function () {
                    const img = new Image();
                    img.onerror = reject;
                    img.onload = function () {
                        const size = Math.min(img.width, img.height);
                        const canvas = document.createElement('canvas');
                        canvas.width = canvas.height = 256;
                        canvas.getContext('2d').drawImage(img, (img.width - size) / 2, (img.height - size) / 2, size, size, 0, 0, 256, 256);
                        resolve(canvas.toDataURL('image/jpeg', 0.85));
                    };
                    img.src = reader.result;
                };
                reader.readAsDataURL(file);
            });
        }

        avatarCam.addEventListener('click', function (e) { e.stopPropagation(); toggleAvatarMenu(); });
        document.getElementById('avatarUpload').addEventListener('click', function () { toggleAvatarMenu(false); avatarFile.click(); });
        avatarRemove.addEventListener('click', function () {
            toggleAvatarMenu(false);
            try { localStorage.removeItem(AVATAR_KEY); } catch (e) {}
            applyAvatar();
            ukayToast('Profile photo removed.', { type: 'success' });
        });
        document.addEventListener('click', function (e) { if (!avatarMenu.hidden && !avatarMenu.contains(e.target)) toggleAvatarMenu(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !avatarMenu.hidden) { toggleAvatarMenu(false); avatarCam.focus(); } });
        avatarFile.addEventListener('change', function () {
            const file = avatarFile.files && avatarFile.files[0];
            avatarFile.value = '';
            if (!file) return;
            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) return ukayToast('Please choose a JPG, PNG or WebP image.', { type: 'error' });
            if (file.size > 5 * 1024 * 1024) return ukayToast('Please choose an image smaller than 5 MB.', { type: 'error' });
            resizePhoto(file).then(function (dataUrl) {
                try { localStorage.setItem(AVATAR_KEY, dataUrl); } catch (e) { return ukayToast('Could not save the photo on this device.', { type: 'error' }); }
                applyAvatar();
                ukayToast('Profile photo updated.', { type: 'success' });
            }).catch(function () { ukayToast('That image could not be read. Please try another.', { type: 'error' }); });
        });
        applyAvatar();

        // Status helpers
        const STEPS = ['PENDING', 'PACKED', 'SHIPPED', 'DELIVERED'];
        const PROGRESS_WIDTH = ['0%', '27.5%', '52.5%', '77.5%'];   // reaches the centre of each step icon

        function normStatus(s) {
            s = String(s || 'PENDING').toUpperCase();
            return s === 'COMPLETED' ? 'DELIVERED' : s;
        }

        function getStatusMessage(status) {
            if (status === 'PENDING') return 'Your order is being prepared.';
            if (status === 'PACKED') return 'Your order has been packed and is ready for pickup.';
            if (status === 'SHIPPED') return 'Your order is on its way!';
            if (status === 'DELIVERED') return 'Your order has been delivered. Enjoy!';
            if (status === 'CANCELLED') return 'This order was cancelled.';
            return 'Order status: ' + status;
        }

        function getStepIcon(step) {
            if (step === 'PENDING') return '<i class="fa-solid fa-clipboard-list"></i>';
            if (step === 'PACKED') return '<i class="fa-solid fa-box-open"></i>';
            if (step === 'SHIPPED') return '<i class="fa-solid fa-truck"></i>';
            return '<i class="fa-solid fa-check"></i>';
        }

        // Tab filtering
        let allOrders = [];
        let activeTab = 'ALL';

        function filterOrders(orders, status) {
            if (status === 'ALL') return orders;
            return orders.filter(o => normStatus(o.orderStatus || o.status) === status);
        }

        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                activeTab = this.dataset.status;
                renderOrders(filterOrders(allOrders, activeTab));
            });
        });

        function renderOrders(orders) {
            const container = document.getElementById('ordersContainer');
            if (!orders || orders.length === 0) {
                const label = activeTab === 'ALL' ? 'No orders found.' : 'No ' + activeTab.toLowerCase() + ' orders.';
                container.innerHTML = '<div class="empty-state"><i class="fa-solid fa-bag-shopping"></i><p>' + label + '</p></div>';
                return;
            }

            container.innerHTML = '';
            orders.forEach(function (order) {
                const orderId = order.orderId || order.id;
                const status = normStatus(order.orderStatus || order.status);
                const cancelled = status === 'CANCELLED';
                const delivered = status === 'DELIVERED';
                const stepIdx = STEPS.indexOf(status);
                const placed = formatDate(order.orderDate);

                const trackingHtml = cancelled ? '' : `
                    <div class="tracking-header">
                        <div class="tracking-text">
                            Tracking Number<br>
                            <span class="tracking-number" id="track-${orderId}">Loading...</span>
                            <span class="copy-btn" id="copy-${orderId}" style="display:none" onclick="copyTracking('track-${orderId}')">Copy</span>
                        </div>
                    </div>
                    <div class="timeline">
                        <div class="timeline-progress" style="width:${PROGRESS_WIDTH[Math.max(stepIdx, 0)]}"></div>
                        ${STEPS.map((step, i) => `
                            <div class="step ${i <= stepIdx ? 'active' : ''}">
                                <div class="step-icon">${getStepIcon(step)}</div>
                                <div class="step-label">${step}</div>
                            </div>
                        `).join('')}
                    </div>`;

                const card = document.createElement('div');
                card.className = 'order-card';
                card.innerHTML = `
                    <div class="order-header">
                        <span>Order #${esc(order.orderNo || orderId)}${placed ? ' <span class="order-date">· ' + esc(placed) + '</span>' : ''}</span>
                        <span class="order-status status-${status.toLowerCase()}">${esc(status)}</span>
                    </div>
                    <div class="order-body">
                        <div class="product-details" id="items-${orderId}">
                            <div style="color:#999; font-size:12px;">Loading items...</div>
                        </div>
                        <div class="tracking-details">
                            ${trackingHtml}
                            <div class="status-message">${esc(getStatusMessage(status))}</div>
                        </div>
                    </div>
                    ${(order.totalAmount != null || status === 'PENDING') ? `<div class="order-footer">
                        ${status === 'PENDING' ? `<span class="cancel-hint">You can cancel while the order is still pending.</span><button type="button" class="cancel-order-btn" onclick="cancelOrder(${Number(orderId)}, this, ${Number(order.orderNo || orderId)})">Cancel order</button>` : ''}
                        ${order.totalAmount != null ? `<span>Order total <strong>${money(order.totalAmount)}</strong></span>` : ''}
                    </div>` : ''}
                `;
                card.style.cursor = 'pointer';
                card.title = 'View order details';
                card.tabIndex = 0;
                card.addEventListener('click', function (e) {
                    if (e.target.closest('button, a, .copy-btn, .review-btn')) return;
                    openOrderDetails(order);
                });
                card.addEventListener('keydown', function (e) {
                    if ((e.key === 'Enter' || e.key === ' ') && e.target === card) { e.preventDefault(); openOrderDetails(order); }
                });
                container.appendChild(card);

                // Order items
                fetch('/api/orders/' + orderId + '/items', { headers: authHeader() })
                    .then(r => r.json())
                    .then(items => myReviewsReady.then(() => items))
                    .then(items => {
                        const itemsDiv = document.getElementById('items-' + orderId);
                        if (!items || items.length === 0) {
                            itemsDiv.innerHTML = '<div style="color:#999; font-size:12px;">No items</div>';
                            return;
                        }
                        itemsDiv.innerHTML = '';
                        items.forEach(function (item) {
                            const product = item.product || {};
                            const imageUrl = product.imagePath || './images/item1.jpg';
                            const itemDiv = document.createElement('div');
                            itemDiv.style.cssText = 'display:flex;gap:15px;margin-bottom:15px;';
                            itemDiv.innerHTML = `
                                <img src="${esc(imageUrl)}" class="product-img" alt="${esc(product.itemName || 'Item')}" onerror="this.src='./images/item1.jpg'">
                                <div class="product-info">
                                    <h3>${esc(product.itemName || 'Product')}</h3>
                                    <p>Size: ${esc(product.size || '—')} · Condition: ${esc(product.itemCondition || '—')}</p>
                                    <p>Qty: ${esc(item.quantity || 1)}</p>
                                    <div class="product-price">${money(item.priceAtPurchase || product.price)}</div>
                                    ${delivered && product.productId ? reviewBtn(product.productId, orderId) : ''}
                                </div>
                            `;
                            itemsDiv.appendChild(itemDiv);
                        });
                    })
                    .catch(() => {
                        const itemsDiv = document.getElementById('items-' + orderId);
                        if (itemsDiv) itemsDiv.innerHTML = '<div style="color:#999; font-size:12px;">Could not load items.</div>';
                    });

                // Shipment / tracking number
                if (cancelled) return;
                fetch('/api/shipments/order/' + orderId, { headers: authHeader() })
                    .then(r => r.json())
                    .then(shipments => {
                        const trackEl = document.getElementById('track-' + orderId);
                        const copyEl = document.getElementById('copy-' + orderId);
                        const number = shipments && shipments.length > 0 ? shipments[0].trackingNumber : '';
                        if (trackEl) trackEl.textContent = number || 'Not yet assigned';
                        if (copyEl && number) copyEl.style.display = '';   // only offer Copy when there is a number
                    })
                    .catch(() => {
                        const trackEl = document.getElementById('track-' + orderId);
                        if (trackEl) trackEl.textContent = 'Not available';
                    });
            });
        }

        // Customer cancellation: allowed only while the order is PENDING (the server enforces this too).
        // Items go back to stock and any voucher used on the order is returned.
        function cancelOrder(orderId, btn, orderNo) {
            const shownNo = orderNo || orderId;   // the customer's own order number; orderId is the real id used by the API
            const ask = window.ukayConfirm
                ? window.ukayConfirm('Cancel order #' + shownNo + '? The items go back to stock. This cannot be undone.', { title: 'Cancel order', confirmText: 'CANCEL ORDER', cancelText: 'KEEP ORDER' })
                : Promise.resolve(window.confirm('Cancel order #' + shownNo + '?'));
            ask.then(function (yes) {
                if (!yes) return;
                btn.disabled = true;
                btn.textContent = 'Cancelling...';
                fetch('/api/orders/' + orderId + '/cancel', { method: 'PUT', headers: authHeader() })
                    .then(function (r) {
                        if (!r.ok) return r.text().then(function (t) { throw new Error(t || 'Could not cancel the order.'); });
                        return r.json().catch(function () { return {}; });
                    })
                    .then(function () {
                        allOrders.forEach(function (o) {
                            if (String(o.orderId || o.id) === String(orderId)) { o.orderStatus = 'CANCELLED'; o.status = 'CANCELLED'; }
                        });
                        closeOrderDetails();
                        renderOrders(filterOrders(allOrders, activeTab));
                        ukayToast('Order #' + shownNo + ' was cancelled.', { type: 'success' });
                    })
                    .catch(function (err) {
                        btn.disabled = false;
                        btn.textContent = 'Cancel order';
                        let msg = err.message || 'Could not cancel the order.';
                        try { const j = JSON.parse(msg); msg = j.message || j.error || msg; } catch (e) {}
                        ukayToast(msg, { type: 'error' });
                    });
            });
        }

        // ---------- Order details (opens when an order is clicked) ----------
        const odOverlay = document.getElementById('odOverlay');
        const odBody = document.getElementById('odBody');

        function closeOrderDetails() {
            odOverlay.classList.remove('show');
            document.body.style.overflow = '';
        }
        document.getElementById('odClose').addEventListener('click', closeOrderDetails);
        odOverlay.addEventListener('click', function (e) { if (e.target === odOverlay) closeOrderDetails(); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && odOverlay.classList.contains('show') && !document.querySelector('.ukay-overlay')) closeOrderDetails();
        });

        function formatDateTime(iso) {
            const d = new Date(iso);
            return isNaN(d) ? '' : d.toLocaleString('en-PH', { year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });
        }

        function openOrderDetails(order) {
            const orderId = order.orderId || order.id;
            odBody.innerHTML = '<div class="empty-state"><i class="fa-solid fa-circle-notch fa-spin"></i><p>Loading order details...</p></div>';
            odOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';

            const getJson = url => fetch(url, { headers: authHeader() }).then(r => r.ok ? r.json() : []).catch(() => []);
            Promise.all([
                getJson('/api/orders/' + orderId + '/items'),
                getJson('/api/shipments/order/' + orderId),
                myReviewsReady
            ]).then(function (res) {
                if (!odOverlay.classList.contains('show')) return;
                renderOrderDetails(order, res[0] || [], (res[1] || [])[0] || null);
            });
        }

        function renderOrderDetails(order, items, ship) {
            const orderId = order.orderId || order.id;
            const status = normStatus(order.orderStatus || order.status);
            const cancelled = status === 'CANCELLED';
            const delivered = status === 'DELIVERED';
            const stepIdx = STEPS.indexOf(status);
            const placed = formatDateTime(order.orderDate);

            const subtotal = items.reduce((sum, it) => sum + (parseFloat(it.priceAtPurchase || (it.product && it.product.price) || 0) * (it.quantity || 1)), 0);
            const discount = Number(order.discountAmount) || 0;
            const shipFee = order.shippingFee != null ? Number(order.shippingFee) : null;
            const optLabel = order.shippingOption ? String(order.shippingOption).charAt(0).toUpperCase() + String(order.shippingOption).slice(1) : '';

            const itemsHtml = items.length ? items.map(function (it) {
                const p = it.product || {};
                const price = parseFloat(it.priceAtPurchase || p.price || 0);
                const qty = it.quantity || 1;
                const name = esc(p.itemName || 'Product');
                const link = p.productId ? '<a href="./ItemDescription.php?productId=' + encodeURIComponent(p.productId) + '">' + name + '</a>' : '<strong>' + name + '</strong>';
                return '<div class="od-item">' +
                    '<img src="' + esc(p.imagePath || './images/item1.jpg') + '" alt="' + name + '" onerror="this.src=\'./images/item1.jpg\'">' +
                    '<div class="od-item-info">' + link +
                    '<p>Size: ' + esc(p.size || '—') + ' · Condition: ' + esc(p.itemCondition || '—') + '</p>' +
                    '<p>Qty: ' + esc(qty) + ' × ' + money(price) + '</p>' +
                    (delivered && p.productId ? reviewBtn(p.productId, orderId) : '') +
                    '</div><div class="od-item-price">' + money(price * qty) + '</div></div>';
            }).join('') : '<div style="color:#999;font-size:12px;">No items found for this order.</div>';

            const timeline = cancelled ? '' : `
                <div class="timeline">
                    <div class="timeline-progress" style="width:${PROGRESS_WIDTH[Math.max(stepIdx, 0)]}"></div>
                    ${STEPS.map((step, i) => `
                        <div class="step ${i <= stepIdx ? 'active' : ''}">
                            <div class="step-icon">${getStepIcon(step)}</div>
                            <div class="step-label">${step}</div>
                        </div>`).join('')}
                </div>`;

            const row = (label, value) => value ? '<dt>' + label + '</dt><dd>' + value + '</dd>' : '';
            const tracking = ship && ship.trackingNumber
                ? '<span id="od-track">' + esc(ship.trackingNumber) + '</span> <span class="copy-btn" onclick="copyTracking(\'od-track\')">Copy</span>'
                : (cancelled ? '' : 'Not yet assigned');

            const shippingRows =
                row('Ship to', esc(order.shippingAddress || '')) +
                row('Shipping option', esc(optLabel)) +
                (cancelled ? '' :
                    row('Courier', esc((ship && ship.courierCompany) || '')) +
                    row('Tracking number', tracking) +
                    row('Estimated delivery', ship && ship.estimatedDeliveryDate && !delivered ? esc(formatDate(ship.estimatedDeliveryDate)) : '') +
                    row('Shipped on', ship && ship.shippedDate ? esc(formatDateTime(ship.shippedDate)) : '') +
                    row('Delivered on', ship && ship.deliveredDate ? esc(formatDateTime(ship.deliveredDate)) : ''));

            odBody.innerHTML = `
                <div class="od-head">
                    <div>
                        <h2 id="odTitle">Order #${esc(order.orderNo || orderId)}</h2>
                        <div class="od-date">${placed ? 'Placed on ' + esc(placed) : ''}</div>
                    </div>
                    <span class="od-status status-${status.toLowerCase()}">${esc(status)}</span>
                </div>
                <div class="od-section" style="border-top:0;padding-top:0;">
                    ${timeline}
                    <div class="status-message">${esc(getStatusMessage(status))}</div>
                </div>
                <div class="od-section"><h3>Items (${items.length})</h3>${itemsHtml}</div>
                <div class="od-section"><h3>Shipping</h3><dl class="od-grid">${shippingRows}</dl></div>
                <div class="od-section"><h3>Payment</h3><dl class="od-grid">${row('Payment method', esc(order.paymentMethod || ''))}${row('Details', esc(order.paymentDetails || ''))}</dl></div>
                <div class="od-section">
                    <h3>Order summary</h3>
                    <div class="od-sum"><span>Items subtotal</span><span>${money(subtotal)}</span></div>
                    ${discount > 0 ? '<div class="od-sum discount"><span>Voucher' + (order.voucherCode ? ' (' + esc(order.voucherCode) + ')' : '') + '</span><span>-' + money(discount) + '</span></div>' : ''}
                    ${shipFee != null ? '<div class="od-sum"><span>Shipping fee</span><span>' + money(shipFee) + '</span></div>' : ''}
                    <div class="od-sum total"><span>Order total</span><span>${money(order.totalAmount)}</span></div>
                </div>
                ${status === 'PENDING' ? '<div class="od-actions"><button type="button" class="cancel-order-btn" onclick="cancelOrder(' + Number(orderId) + ', this, ' + Number(order.orderNo || orderId) + ')">Cancel order</button></div>' : ''}
            `;
        }

        function copyTracking(elemId) {
            const text = document.getElementById(elemId).textContent;
            navigator.clipboard.writeText(text)
                .then(() => ukayToast('Tracking number copied.', { type: 'success' }))
                .catch(() => ukayToast('Could not copy the tracking number.', { type: 'error' }));
        }

        // Load orders (API returns newest first)
        if (userId) {
            fetch('/api/orders/customer/' + userId, { headers: authHeader() })
                .then(r => {
                    if (!r.ok) throw new Error('Failed to load orders');
                    return r.json();
                })
                .then(orders => {
                    allOrders = orders || [];
                    renderOrders(filterOrders(allOrders, activeTab));
                })
                .catch(() => {
                    document.getElementById('ordersContainer').innerHTML =
                        '<div class="empty-state"><i class="fa-solid fa-circle-exclamation"></i><p>Could not load orders. Please try again.</p></div>';
                });
        }
    </script>
<script>
    // Triple-bar menu (tablet / mobile): shows or hides Orders, Edit Profile, My Cart, Contact Support and Logout
    (function () {
        var sidebar = document.querySelector('.sidebar');
        var toggle = document.getElementById('sidebarToggle');
        if (!sidebar || !toggle) return;
        var icon = toggle.querySelector('i');

        function setOpen(open) {
            sidebar.classList.toggle('menu-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            icon.className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
        }

        toggle.addEventListener('click', function () { setOpen(!sidebar.classList.contains('menu-open')); });
        // picking Edit Profile (opens a pop-up) or any other item closes the menu again
        sidebar.addEventListener('click', function (e) { if (e.target.closest('.sidebar-menu a')) setOpen(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    })();
</script>
<script src="./js/cart-badge.js"></script>
<script src="./js/notifications.js"></script>
</body>
</html>