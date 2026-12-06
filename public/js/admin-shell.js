/* Admin Portal shell behaviour: name pill, mobile menu, logout, sidebar badges,
   and double-submit protection for forms. Loaded at the end of every admin page. */
(function () {
  'use strict';

  function store(key) {
    try { return sessionStorage.getItem(key); } catch (e) { return null; }
  }

  // ---- Who is logged in ----
  var nameEl = document.getElementById('adminName');
  if (nameEl) nameEl.textContent = store('currentUserFullName') || 'Admin User';

  // ---- Logout (sidebar) ----
  function doLogout() {
    if (window.ukayLogout) { window.ukayLogout(); return; }
    try { sessionStorage.clear(); } catch (e) {}
    window.location.replace('./index.php?modal=login');
  }
  var logoutLink = document.getElementById('adLogout');
  if (logoutLink) {
    logoutLink.addEventListener('click', function (e) { e.preventDefault(); doLogout(); });
  }

  // ---- Account menu (user icon) ----
  var userBox = document.getElementById('adUser');
  var userBtn = document.getElementById('adUserBtn');
  function setUserMenu(open) {
    if (!userBox) return;
    userBox.classList.toggle('open', open);
    if (userBtn) userBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  function refreshMenuHead() {
    var n = document.getElementById('adMenuName'), m = document.getElementById('adMenuEmail');
    if (n) n.textContent = store('currentUserFullName') || 'Admin User';
    var un = store('currentUsername');
    if (m) m.textContent = (un ? '@' + un + ' \u00b7 ' : '') + (store('currentUserEmail') || '');
  }
  refreshMenuHead();
  if (userBtn) {
    userBtn.addEventListener('click', function (e) { e.stopPropagation(); setUserMenu(!userBox.classList.contains('open')); });
    document.addEventListener('click', function (e) { if (userBox && !userBox.contains(e.target)) setUserMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setUserMenu(false); } });
  }
  var menuLogout = document.getElementById('adUserLogout');
  if (menuLogout) menuLogout.addEventListener('click', function () { setUserMenu(false); doLogout(); });

  // ---- Edit profile dialog (available on every admin page) ----
  var profModal = null;
  function pf(id) { return document.getElementById(id); }
  function toast(msg, type) { if (window.ukayToast) window.ukayToast(msg, type ? { type: type } : undefined); }
  function profError(msg) { var e = pf('apError'); e.textContent = msg || ''; e.classList.toggle('show', !!msg); }
  function closeProfile() { if (profModal) profModal.classList.remove('open'); }

  function buildProfile() {
    if (profModal) return;
    profModal = document.createElement('div');
    profModal.className = 'ukp-overlay';
    profModal.id = 'adProfModal';
    profModal.setAttribute('role', 'dialog');
    profModal.setAttribute('aria-modal', 'true');
    profModal.setAttribute('aria-labelledby', 'apTitle');
    profModal.innerHTML =
      '<div class="ukp-dialog ukp-prof-dialog">' +
        '<div class="ukp-prof-head"><h2 id="apTitle">Edit profile</h2><p>Update your admin account details.</p><button type="button" class="ukp-prof-close" id="apClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>' +
        '<div class="field"><label for="apName">Full name</label><input id="apName" type="text" maxlength="150" autocomplete="name"></div>' +
        '<div class="field"><label for="apUsername">Username</label><input id="apUsername" type="text" maxlength="30" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="e.g. admin"></div>' +
        '<div class="field"><label for="apEmail">Email</label><input id="apEmail" type="email" maxlength="150" autocomplete="email"></div>' +
        '<div class="field"><label for="apContact">Contact number</label><input id="apContact" type="text" maxlength="30" autocomplete="tel"></div>' +
        '<div class="field"><label for="apAddress">Address</label><input id="apAddress" type="text" maxlength="255" autocomplete="street-address"></div>' +
        '<div class="section-label">Change password (leave blank to keep your current one)</div>' +
        '<div class="field-row">' +
          '<div class="field"><label for="apPass">New password</label><input id="apPass" type="password" maxlength="72" autocomplete="new-password"></div>' +
          '<div class="field"><label for="apPass2">Confirm password</label><input id="apPass2" type="password" maxlength="72" autocomplete="new-password"></div>' +
        '</div>' +
        '<div class="form-error" id="apError" role="alert"></div>' +
        '<div class="ukp-prof-actions"><button type="button" class="btn" id="apCancel">Cancel</button><button type="button" class="btn ok" id="apSave">Save changes</button></div>' +
      '</div>';
    document.body.appendChild(profModal);
    pf('apCancel').addEventListener('click', closeProfile);
    pf('apClose').addEventListener('click', closeProfile);
    pf('apSave').addEventListener('click', saveProfile);
    profModal.addEventListener('click', function (e) { if (e.target === profModal) closeProfile(); });
    profModal.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeProfile();
      if (e.key === 'Enter' && e.target.tagName === 'INPUT') { e.preventDefault(); saveProfile(); }
    });
  }

  function authHeaders(json) {
    var h = { 'Authorization': 'Bearer ' + store('authToken') };
    if (json) h['Content-Type'] = 'application/json';
    return h;
  }

  function openProfile() {
    var id = store('currentUserId');
    if (!id || !store('authToken')) { toast('Please log in again.', 'error'); return; }
    buildProfile();
    profError('');
    pf('apName').value = store('currentUserFullName') || '';
    pf('apUsername').value = store('currentUsername') || '';
    pf('apEmail').value = store('currentUserEmail') || '';
    pf('apContact').value = ''; pf('apAddress').value = '';
    pf('apPass').value = ''; pf('apPass2').value = '';
    profModal.classList.add('open');
    setTimeout(function () { pf('apName').focus(); }, 30);
    // fill in the rest of the saved details
    fetch('/api/profile/' + encodeURIComponent(id), { headers: authHeaders(false) })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (u) {
        if (!u || !profModal.classList.contains('open')) return;
        pf('apName').value = u.fullName || ''; pf('apUsername').value = u.username || ''; pf('apEmail').value = u.email || '';
        pf('apContact').value = u.contactNo || ''; pf('apAddress').value = u.address || '';
      })
      .catch(function () {});
  }

  function saveProfile() {
    var id = store('currentUserId');
    var btn = pf('apSave');
    var body = {
      fullName: pf('apName').value.trim(),
      username: pf('apUsername').value.trim().toLowerCase(),
      email: pf('apEmail').value.trim(),
      contactNo: pf('apContact').value.trim(),
      address: pf('apAddress').value.trim()
    };
    if (!body.fullName) return profError('Full name is required.');
    if (!/^[a-z0-9][a-z0-9._]{2,29}$/.test(body.username)) return profError('Username must be 3-30 characters: letters, numbers, dots or underscores.');
    if (!body.email) return profError('Email is required.');
    var p1 = pf('apPass').value, p2 = pf('apPass2').value;
    if (p1 || p2) {
      if (p1 !== p2) return profError('Passwords do not match.');
      body.password = p1;
    }
    profError('');
    btn.disabled = true;
    fetch('/api/profile/' + encodeURIComponent(id), { method: 'PUT', headers: authHeaders(true), body: JSON.stringify(body) })
      .then(function (r) {
        if (!r.ok) return r.text().then(function (t) { throw new Error(t || 'Could not save your profile.'); });
        return r.json();
      })
      .then(function (u) {
        try {
          sessionStorage.setItem('currentUserFullName', u.fullName || body.fullName);
          sessionStorage.setItem('currentUserEmail', u.email || body.email);
          sessionStorage.setItem('currentUsername', u.username || body.username);
        } catch (e) {}
        if (nameEl) nameEl.textContent = u.fullName || body.fullName;
        refreshMenuHead();
        closeProfile();
        toast('Profile updated.');
      })
      .catch(function (err) { profError(err.message || 'Could not save your profile.'); })
      .then(function () { btn.disabled = false; });
  }

  var editLink = document.getElementById('adEditProfile');
  if (editLink) editLink.addEventListener('click', function () {
    setUserMenu(false);
    if (document.activeElement && document.activeElement.blur) document.activeElement.blur();
    openProfile();
  });

  // ---- Mobile menu ----
  var body = document.body;
  var menuBtn = document.getElementById('adMenuBtn');
  var scrim = document.getElementById('adScrim');
  function setMenu(open) {
    body.classList.toggle('ukp-menu-open', open);
    if (menuBtn) menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (menuBtn) menuBtn.addEventListener('click', function () { setMenu(!body.classList.contains('ukp-menu-open')); });
  if (scrim) scrim.addEventListener('click', function () { setMenu(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
  window.addEventListener('resize', function () { if (window.innerWidth > 900) setMenu(false); });

  // ---- Sidebar badges (new messages / pending orders) ----
  function setBadge(key, count) {
    var el = document.querySelector('[data-badge="' + key + '"]');
    if (!el) return;
    var n = Number(count) || 0;
    el.textContent = n > 99 ? '99+' : String(n);
    el.hidden = n <= 0;
  }
  function loadBadges() {
    var token = store('authToken');
    if (!token || (store('currentUserRole') || '').toLowerCase() !== 'admin') return;
    fetch('/api/admin/stats', { headers: { 'Authorization': 'Bearer ' + token } })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (st) {
        if (!st) return;
        setBadge('messages', st.newMessages);
        setBadge('orders', st.pendingOrders);
        setBadge('reviews', st.pendingReviews);
      })
      .catch(function () {});
  }
  loadBadges();
  setInterval(loadBadges, 60000);

  // ---- Prevent double form submits ----
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (e.defaultPrevented) return;
      var submit = form.querySelector('button[type="submit"], input[type="submit"]');
      if (!submit || submit.disabled) return;
      var isInput = submit.tagName === 'INPUT';
      var original = isInput ? submit.value : submit.textContent;
      submit.disabled = true;
      if (isInput) submit.value = 'Please wait...'; else submit.textContent = 'Please wait...';
      setTimeout(function () {
        if (!submit.disabled) return;
        submit.disabled = false;
        if (isInput) submit.value = original; else submit.textContent = original;
      }, 8000);
    });
  });
})();