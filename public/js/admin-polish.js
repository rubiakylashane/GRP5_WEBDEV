/* Shared Admin portal topbar, logo, active state, consistent scale, and form polish (Admin pages only). */
(function () {
  'use strict';

  var current = (location.pathname.split('/').pop() || 'admin.php').toLowerCase();
  var ADMIN_PAGES = [
    'admin.php',
    'admincustomers.php',
    'adminproducts.php',
    'admincategories.php',
    'inventorymanagement.php',
    'revenue.php',
    'adminorders.php',
    'adminmessages.php',
    'adminauditlogs.php',
    'addproduct.php',
    'editproduct.php'
  ];

  if (ADMIN_PAGES.indexOf(current) === -1) {
    return;
  }

  document.body.classList.add('admin-polish');

  var NAV_ITEMS = [
    { href: 'admin.php', label: 'Dashboard' },
    { href: 'admincustomers.php', label: 'Customer Records' },
    { href: 'adminproducts.php', label: 'Products' },
    { href: 'admincategories.php', label: 'Categories' },
    { href: 'revenue.php', label: 'Analytics' },
    { href: 'adminorders.php', label: 'Orders' },
    { href: 'adminmessages.php', label: 'Messages' },
    { href: 'adminauditlogs.php', label: 'Audit Logs' }
  ];

  function ensureTopbarStyle() {
    if (document.getElementById('adminUnifiedTopbarStyle')) return;
    var style = document.createElement('style');
    style.id = 'adminUnifiedTopbarStyle';
    style.textContent = [
      'html { font-size: 16px !important; zoom: 1 !important; transform: none !important; }',
      'body.admin-polish { padding-top: 0 !important; font-size: 14px !important; line-height: 1.45 !important; zoom: 1 !important; transform: none !important; overflow-x: hidden; }',
      'body.admin-polish header.topbar { position: sticky; top: 0; left: 0; width: 100%; min-height: 64px; z-index: 9990; background: rgba(28, 28, 28, 0.96) !important; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); color: #fff; display: flex; justify-content: space-between; align-items: center; padding: 10px 20px !important; gap: 12px; flex-wrap: nowrap; box-sizing: border-box; visibility: hidden; transform: none !important; zoom: 1 !important; }',
      'body.admin-polish header.topbar.topbar-ready { visibility: visible; }',
      'body.admin-polish header.topbar .admin-brand-wrap { display: flex; align-items: center; gap: 10px; flex: 0 0 auto; white-space: nowrap; }',
      'body.admin-polish header.topbar .admin-brand-logo { width: auto; height: 30px; max-width: 90px; display: block; object-fit: contain; flex-shrink: 0; }',
      'body.admin-polish header.topbar .admin-brand-label { font-weight: 800; letter-spacing: 0.05em; font-size: 15px; color: #fff; white-space: nowrap; line-height: 1; }',
      'body.admin-polish header.topbar .top-links, body.admin-polish header.topbar .topbar-right { display: flex; align-items: center; gap: 6px; flex-wrap: nowrap; justify-content: flex-end; min-width: 0; }',
      'body.admin-polish header.topbar .admin-user-pill { background: #fff; color: #1f1f1f; border-radius: 999px; padding: 5px 10px; font-size: 11px; font-weight: 700; white-space: nowrap; line-height: 1.2; flex-shrink: 0; }',
      'body.admin-polish header.topbar a.admin-nav-pill { color: #fff; text-decoration: none; font-size: 12px; font-weight: 700; border: 1px solid rgba(255, 255, 255, 0.24); padding: 6px 10px; border-radius: 999px; white-space: nowrap; line-height: 1.2; flex-shrink: 0; transition: background .15s, color .15s, border-color .15s; }',
      'body.admin-polish header.topbar a.admin-nav-pill:hover { background: rgba(255, 255, 255, 0.14); color: #fff; }',
      'body.admin-polish header.topbar a.admin-nav-pill.current, body.admin-polish header.topbar a.admin-nav-pill.active, body.admin-polish header.topbar a.admin-nav-pill[aria-current="page"] { background: #f2c24d !important; border-color: #dbac3c !important; color: #171717 !important; }',
      'body.admin-polish .dashboard-container, body.admin-polish .wrap { width: min(1240px, calc(100% - 32px)) !important; max-width: 1240px !important; margin: 22px auto 36px !important; padding: 0 !important; display: block !important; transform: none !important; zoom: 1 !important; }',
      'body.admin-polish .sidebar { display: none !important; }',
      'body.admin-polish .main-content { width: 100% !important; display: flex; flex-direction: column; gap: 18px; transform: none !important; zoom: 1 !important; }',
      'body.admin-polish h1 { font-size: 28px !important; line-height: 1.2 !important; margin: 0 0 6px !important; }',
      'body.admin-polish h2 { font-size: 18px !important; line-height: 1.3 !important; }',
      'body.admin-polish .card, body.admin-polish .panel { padding: 20px !important; border-radius: 12px !important; }',
      '@media (max-width: 1240px) {',
      '  body.admin-polish header.topbar { flex-wrap: wrap; }',
      '  body.admin-polish header.topbar .top-links, body.admin-polish header.topbar .topbar-right { flex-wrap: wrap; justify-content: flex-start; }',
      '}'
    ].join('\n');
    document.head.appendChild(style);
  }

  function normalizeAdminTopbar() {
    ensureTopbarStyle();

    var header = document.querySelector('header.topbar') || document.querySelector('header');
    if (!header) {
      header = document.createElement('header');
      header.className = 'topbar';
      document.body.insertBefore(header, document.body.firstChild);
    } else {
      header.classList.add('topbar');
      header.removeAttribute('style');
    }

    var adminName =
      sessionStorage.getItem('currentUserFullName') ||
      (document.getElementById('adminName') && document.getElementById('adminName').textContent.trim()) ||
      'Admin User';

    var activeTarget = current;
    if (current === 'addproduct.php' || current === 'editproduct.php') {
      activeTarget = 'adminproducts.php';
    }

    var linksHtml = NAV_ITEMS.map(function (item) {
      var isActive = item.href.toLowerCase() === activeTarget;
      var cls = isActive ? 'admin-nav-pill current active' : 'admin-nav-pill';
      var aria = isActive ? ' aria-current="page"' : '';
      return '<a href="' + item.href + '" class="' + cls + '"' + aria + '>' + item.label + '</a>';
    }).join('');

    var brandWrap = document.createElement('div');
    brandWrap.className = 'admin-brand-wrap';

    var logoImg = document.createElement('img');
    logoImg.src = './images/LOGO.png';
    logoImg.alt = 'Ukay Ukay Logo';
    logoImg.className = 'admin-brand-logo';
    logoImg.onerror = function () {
      if (this.dataset.triedFallback !== '1') {
        this.dataset.triedFallback = '1';
        this.src = './images/logo.png';
      } else {
        this.style.display = 'none';
      }
    };

    var brandLabel = document.createElement('span');
    brandLabel.className = 'admin-brand-label';
    brandLabel.textContent = 'ADMIN PORTAL';

    brandWrap.appendChild(logoImg);
    brandWrap.appendChild(brandLabel);

    var rightWrap = document.createElement('div');
    rightWrap.className = 'top-links';
    rightWrap.setAttribute('data-notif-mount', '');
    rightWrap.innerHTML =
      '<span id="adminName" class="admin-user-pill">' + adminName + '</span>' +
      linksHtml +
      '<a href="#" class="admin-nav-pill" onclick="if (typeof logout === \'function\') { logout(); } else if (window.ukayLogout) { window.ukayLogout(); } else { sessionStorage.clear(); window.location.replace(\'./index.php?modal=login\'); } return false;">Logout</a>';

    header.innerHTML = '';
    header.appendChild(brandWrap);
    header.appendChild(rightWrap);
    header.classList.add('topbar-ready');
  }

  function preventDoubleSubmit() {
    document.querySelectorAll('form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        var submit = form.querySelector('button[type="submit"], input[type="submit"]');
        if (submit && !submit.disabled) {
          submit.disabled = true;
          submit.dataset.originalLabel = submit.textContent || submit.value || '';

          if ('value' in submit) {
            submit.value = 'Please wait...';
          } else {
            submit.textContent = 'Please wait...';
          }

          setTimeout(function () {
            if (submit.disabled && submit.dataset.originalLabel) {
              submit.disabled = false;
              if ('value' in submit) {
                submit.value = submit.dataset.originalLabel;
              } else {
                submit.textContent = submit.dataset.originalLabel;
              }
            }
          }, 8000);
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      normalizeAdminTopbar();
      preventDoubleSubmit();
    });
  } else {
    normalizeAdminTopbar();
    preventDoubleSubmit();
  }
})();