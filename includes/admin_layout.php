<?php
// Shared Admin Portal shell: top bar + left sidebar navigation.
//
// Every admin page uses it in this order (call names only - see any admin page for a full example):
//   1. require this file at the top of the page
//   2. admin_head()            at the END of <head>
//   3. <body class="admin-shell">, then admin_open('<nav key>')
//   4. ...page content...
//   5. admin_close()
//   6. the page's own <script> blocks
//   7. admin_scripts()         just before </body>
//
// To add or rename a sidebar link, edit admin_nav_items() - it updates every page at once.

function admin_nav_items(): array
{
    // key => [href, label, Font Awesome icon]
    return [
        'dashboard' => ['admin.php',              'Dashboard',        'fa-solid fa-gauge-high'],
        'products'  => ['adminproducts.php',      'Products',         'fa-solid fa-shirt'],
        'categories' => ['admincategories.php',   'Categories',       'fa-solid fa-tags'],
        'analytics' => ['revenue.php',            'Analytics',        'fa-solid fa-chart-simple'],
        'customers' => ['admincustomers.php',     'User Records', 'fa-solid fa-users'],
        'orders'    => ['adminorders.php',        'Orders',           'fa-solid fa-truck-fast'],
        'reviews'   => ['adminreviews.php',       'Reviews',          'fa-solid fa-star'],
        'vouchers'  => ['adminvouchers.php',      'Vouchers',         'fa-solid fa-ticket'],
        'messages'  => ['adminmessages.php',      'Messages',         'fa-regular fa-envelope'],
        'audit'     => ['adminauditlogs.php',     'Audit Logs',       'fa-solid fa-clipboard-list'],
    ];
}

// Put this at the END of <head> so the shared styles win over a page's own <style>.
function admin_head(): void
{
    echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">' . "\n";
    echo '    <link rel="stylesheet" href="./css/ui-consistency.css">' . "\n";
    echo '    <link rel="stylesheet" href="./css/admin-shell.css">' . "\n";
}

// Opens: top bar, sidebar, and <main class="ukp-main">. Close with admin_close().
function admin_open(string $active): void
{
    echo '<script src="./js/notify.js"></script>' . "\n";
    echo '<header class="ukp-topbar">' . "\n";
    echo '    <div class="ukp-topbar-left">' . "\n";
    echo '        <button type="button" class="ukp-menu-btn" id="adMenuBtn" aria-label="Open navigation" aria-controls="adSidebar" aria-expanded="false"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>' . "\n";
    echo '        <a href="admin.php" class="ukp-brand" aria-label="Admin Portal home">' . "\n";
    echo '            <img src="./images/LOGO.png" alt="Uky Uky" class="ukp-brand-logo">' . "\n";
    echo '            <span class="ukp-brand-label">ADMIN PORTAL</span>' . "\n";
    echo '        </a>' . "\n";
    echo '    </div>' . "\n";
    echo '    <div class="ukp-topbar-right">' . "\n";
    echo '        <span id="adminName" class="ukp-user-pill">Admin User</span>' . "\n";
    // Account menu (replaces the old notification bell): opens on hover, click or keyboard focus.
    echo '        <div class="ukp-user" id="adUser">' . "\n";
    echo '            <button type="button" class="ukp-user-btn" id="adUserBtn" aria-label="Account menu" aria-haspopup="true" aria-expanded="false"><i class="fa-regular fa-user" aria-hidden="true"></i></button>' . "\n";
    echo '            <div class="ukp-user-menu" id="adUserMenu" role="menu" aria-label="Account">' . "\n";
    echo '                <div class="ukp-user-card">' . "\n";
    echo '                    <div class="ukp-user-card-head"><span id="adMenuName">Admin User</span><small id="adMenuEmail"></small></div>' . "\n";
    echo '                    <button type="button" class="ukp-user-item" id="adEditProfile" role="menuitem"><i class="fa-solid fa-user-pen"></i><span>Edit profile</span></button>' . "\n";
    echo '                    <button type="button" class="ukp-user-item" id="adUserLogout" role="menuitem"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></button>' . "\n";
    echo '                </div>' . "\n";
    echo '            </div>' . "\n";
    echo '        </div>' . "\n";
    echo '    </div>' . "\n";
    echo '</header>' . "\n";
    echo '<div class="ukp-scrim" id="adScrim"></div>' . "\n";
    echo '<div class="ukp-layout">' . "\n";
    echo '    <aside class="ukp-sidebar" id="adSidebar" aria-label="Admin navigation">' . "\n";
    echo '        <nav class="ukp-nav">' . "\n";
    foreach (admin_nav_items() as $key => [$href, $label, $icon]) {
        $isActive = ($key === $active);
        echo '            <a href="' . $href . '" class="ukp-nav-item' . ($isActive ? ' active' : '') . '"'
            . ($isActive ? ' aria-current="page"' : '') . ' data-nav="' . $key . '">'
            . '<i class="' . $icon . '"></i><span>' . $label . '</span>'
            . '<b class="ukp-nav-badge" data-badge="' . $key . '" hidden></b></a>' . "\n";
    }
    echo '        </nav>' . "\n";
    echo '        <div class="ukp-nav-foot">' . "\n";
    echo '            <a href="#" class="ukp-nav-item ukp-nav-logout" id="adLogout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>' . "\n";
    echo '        </div>' . "\n";
    echo '    </aside>' . "\n";
    echo '    <main class="ukp-main" id="adMain">' . "\n";
}

function admin_close(): void
{
    echo '    </main>' . "\n";
    echo '</div>' . "\n";
}

// Put these just before </body>.
function admin_scripts(): void
{
    echo '<script src="./js/admin-shell.js"></script>' . "\n";
}