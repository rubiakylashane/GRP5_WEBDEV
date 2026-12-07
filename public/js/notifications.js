/* Notification bell (customers and admins).
   Include at the bottom of any page with a header:  <script src="./js/notifications.js"></script>
   - Mounts into the first of: [data-notif-mount], .nav-right, .top-links, .topbar-right
   - Does nothing for guests (no login token)
   - Badge shows the unread count and refreshes every 30 s; a toast pops up when something new arrives. */
(function () {
    'use strict';
    if (window.__ukayNotifLoaded) return;
    window.__ukayNotifLoaded = true;

    var token = null, userId = null, role = '';
    try {
        token = sessionStorage.getItem('authToken');
        userId = sessionStorage.getItem('currentUserId');
        role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
    } catch (e) {}
    if (!token || !userId) {
        // Guests: no bell. Instead show an email icon (-> Contact Us) beside the profile icon,
        // and make the profile / cart icons open a log-in popup instead of navigating.
        (function guestTools() {
            var pendingDest = './index.php';
            var lastFocus = null;
            var overlay = null;

            function mountPoint() {
                return document.querySelector('[data-notif-mount]') || document.querySelector('.nav-right') ||
                    document.querySelector('.top-links') || document.querySelector('.topbar-right');
            }

            function addMailIcon() {
                var mount = mountPoint();
                if (!mount || mount.querySelector('.ukn-guest-msg')) return;
                var st = document.createElement('style');
                st.textContent =
                    '.ukn-guest-msg{position:relative;background:none;border:0;color:#fff;cursor:pointer;padding:4px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;transition:transform .2s}' +
                    '.ukn-guest-msg:hover{transform:scale(1.1)}' +
                    '.ukn-guest-msg:focus-visible{outline:2px solid #fbce60;outline-offset:2px;border-radius:4px}' +
                    '.ukn-guest-msg svg{width:22px;height:22px;display:block}';
                document.head.appendChild(st);
                var a = document.createElement('a');
                a.className = 'ukn-guest-msg';
                a.href = './contact.php';
                a.setAttribute('aria-label', 'Contact us');
                a.title = 'Contact us';
                a.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
                    '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';
                var profileEl = mount.querySelector('[data-nav-profile]');
                if (profileEl && profileEl.parentNode === mount) mount.insertBefore(a, profileEl); else mount.appendChild(a);
            }

            var LOGIN_CSS =
                '.ukg-overlay{position:fixed;inset:0;background:rgba(0,0,0,.55);display:none;align-items:center;justify-content:center;z-index:100010;padding:16px;font-family:Inter,Arial,sans-serif}' +
                '.ukg-overlay.open{display:flex}' +
                '.ukg-card{position:relative;background:#fff;width:100%;max-width:375px;max-height:94vh;overflow:auto;padding:28px 25px 25px;border:1px solid #ededed;border-radius:6px;box-shadow:0 16px 40px rgba(0,0,0,.28);text-align:center;color:#000}' +
                '.ukg-close{position:absolute;top:8px;right:10px;width:32px;height:32px;border:0;background:none;font-size:26px;line-height:30px;color:#444;cursor:pointer;border-radius:50%}' +
                '.ukg-close:hover{background:#f2f2f2;color:#000}' +
                '.ukg-logo{max-width:95px;height:auto;margin-bottom:14px}' +
                '.ukg-card h2{font-size:13px;font-weight:400;line-height:1.5;margin:0 0 18px}' +
                '.ukg-card h2 strong{font-weight:700}' +
                '.ukg-group{text-align:left;margin-bottom:14px}' +
                '.ukg-group label{display:block;font-size:12px;font-weight:700;letter-spacing:.02em;text-transform:uppercase;margin:0 0 6px}' +
                '.ukg-group input{display:block;width:100%;height:42px;padding:10px 12px;background:#fff;border:1px solid #e0e0e0;border-radius:4px;font:400 14px Inter,Arial,sans-serif;box-sizing:border-box;outline:none;color:#000}' +
                '.ukg-group input:focus{border-color:#fbce60}' +
                '.ukg-btn{display:block;width:100%;padding:12px;margin-top:10px;background:#fbce60;border:0;border-radius:4px;font:700 14px Inter,Arial,sans-serif;letter-spacing:.02em;color:#000;cursor:pointer;transition:background-color .2s}' +
                '.ukg-btn:hover{background:#f5c34f}' +
                '.ukg-btn:disabled{opacity:.7;cursor:default}' +
                '.ukg-msg{margin-top:14px;min-height:18px;font-size:12px}' +
                '.ukg-msg.error{color:#c0392b}.ukg-msg.info{color:#34495e}' +
                '.ukg-forgot{text-align:right;margin:-6px 0 4px;font-size:12px}' +
                '.ukg-forgot a{color:#f47a55;text-decoration:underline}' +
                '.ukg-foot{font-size:12px;margin-top:8px}' +
                '.ukg-foot a{color:#f47a55;font-weight:600;text-decoration:none}' +
                '.ukg-foot a:hover{text-decoration:underline}';

            function buildLogin() {
                if (overlay) return;
                var st = document.createElement('style');
                st.textContent = LOGIN_CSS;
                document.head.appendChild(st);

                overlay = document.createElement('div');
                overlay.className = 'ukg-overlay';
                overlay.innerHTML =
                    '<div class="ukg-card" role="dialog" aria-modal="true" aria-label="Log in">' +
                    '<button type="button" class="ukg-close" aria-label="Close">&times;</button>' +
                    '<img class="ukg-logo" src="./images/LOGO.png" alt="Uky Uky Logo">' +
                    '<h2><strong>Log in</strong> <span id="ukgIntro">to continue shopping</span></h2>' +
                    '<form id="ukgForm" novalidate>' +
                    '<div class="ukg-group"><label for="ukgEmail">Email or username</label><input type="text" id="ukgEmail" placeholder="Enter your email or username" autocomplete="username" autocapitalize="none" spellcheck="false"></div>' +
                    '<div class="ukg-group"><label for="ukgPass">Password</label><input type="password" id="ukgPass" placeholder="Enter your password" autocomplete="current-password"></div>' +
                    '<div class="ukg-forgot"><a href="./forgotpassword.php">Forgot password?</a></div>' +
                    '<button type="submit" class="ukg-btn">Log in</button>' +
                    '<div class="ukg-msg" id="ukgMsg" aria-live="polite"></div>' +
                    '<div class="ukg-foot">Don\u2019t have an account? <a href="./REGISTRATION.php">Sign up</a></div>' +
                    '<div class="ukg-foot">Need help? <a href="./contact.php">Contact us</a></div>' +
                    '</form></div>';
                document.body.appendChild(overlay);

                overlay.addEventListener('click', function (e) { if (e.target === overlay) closeLogin(); });
                overlay.querySelector('.ukg-close').addEventListener('click', closeLogin);
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && overlay.classList.contains('open')) closeLogin();
                });
                overlay.querySelector('#ukgForm').addEventListener('submit', submitLogin);
            }

            function setMsg(text, type) {
                var m = document.getElementById('ukgMsg');
                m.textContent = text || '';
                m.className = 'ukg-msg' + (type ? ' ' + type : '');
            }

            function openLogin(dest, intro) {
                pendingDest = dest || './index.php';
                buildLogin();
                var introEl = document.getElementById('ukgIntro');
                if (introEl) introEl.textContent = intro || 'to continue shopping';
                lastFocus = document.activeElement;
                setMsg('');
                overlay.classList.add('open');
                document.body.style.overflow = 'hidden';
                setTimeout(function () { var i = document.getElementById('ukgEmail'); if (i) i.focus(); }, 30);
            }

            function closeLogin() {
                if (!overlay) return;
                overlay.classList.remove('open');
                document.body.style.overflow = '';
                if (lastFocus && lastFocus.focus) try { lastFocus.focus(); } catch (e) {}
            }

            function submitLogin(e) {
                e.preventDefault();
                var email = document.getElementById('ukgEmail').value.trim();
                var pass = document.getElementById('ukgPass').value;
                if (!email || !pass) { setMsg('Email or username and password are required.', 'error'); return; }
                var btn = overlay.querySelector('.ukg-btn');
                btn.disabled = true; btn.textContent = 'Logging in...';
                setMsg('Logging in...', 'info');
                fetch('./api/auth/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ login: email, password: pass })
                }).then(function (res) {
                    if (!res.ok) return res.text().then(function (t) { throw new Error(t || 'Login failed'); });
                    return res.json();
                }).then(function (data) {
                    sessionStorage.setItem('authToken', data.token);
                    sessionStorage.setItem('currentUserId', data.userId);
                    sessionStorage.setItem('currentUserRole', data.role);
                    sessionStorage.setItem('currentUserEmail', data.email);
                    sessionStorage.setItem('currentUsername', data.username || '');
                    sessionStorage.setItem('currentUserFullName', data.fullName);
                    window.location.href = String(data.role || '').toLowerCase() === 'admin' ? './admin.php' : pendingDest;
                }).catch(function (err) {
                    setMsg('Login failed: ' + (err.message || 'Invalid credentials'), 'error');
                    btn.disabled = false; btn.textContent = 'Log in';
                });
            }

            // Lets other scripts (e.g. our-story.js) send a guest to this same log-in pop-up.
            window.ukayOpenGuestLogin = openLogin;

            // Capture phase, so this runs before each page's own profile / cart click handlers.
            document.addEventListener('click', function (e) {
                var el = e.target && e.target.closest ? e.target.closest('[data-nav-profile],[data-nav-cart]') : null;
                if (!el) return;
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                openLogin('./index.php');
            }, true);

            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', addMailIcon); else addMailIcon();
        })();
        return;
    }

    var POLL_MS = 30000;
    var isAdmin = role === 'admin';
    var lastUnread = null;
    var stopped = false;
    var panelOpen = false;
    var els = {};

    var CSS =
        '.ukn-wrap{position:relative;display:inline-flex;align-items:center}' +
        '.ukn-bell{position:relative;background:none;border:0;color:#fff;cursor:pointer;padding:4px;display:flex;align-items:center;justify-content:center;transition:transform .2s}' +
        '.ukn-bell:hover{transform:scale(1.1)}' +
        '.ukn-bell:focus-visible{outline:2px solid #fbce60;outline-offset:2px;border-radius:4px}' +
        '.ukn-bell svg{width:22px;height:22px;display:block}' +
        '.ukn-admin .ukn-bell{border:1px solid rgba(255,255,255,.25);border-radius:18px;padding:6px 10px}' +
        '.ukn-admin .ukn-bell svg{width:18px;height:18px}' +
        '.ukn-badge{position:absolute;top:-5px;right:-7px;min-width:17px;height:17px;padding:0 4px;border-radius:9px;background:#f47a55;color:#fff;font:800 10px/17px Inter,Arial,sans-serif;text-align:center;box-sizing:border-box;display:none;pointer-events:none}' +
        '.ukn-badge.show{display:block}' +
        '.ukn-admin .ukn-badge{top:-6px;right:-6px}' +
        '.ukn-panel{position:absolute;right:-8px;top:calc(100% + 16px);width:370px;max-width:92vw;max-height:72vh;display:none;flex-direction:column;background:#fff;color:#111;border:1px solid #e5e5e5;border-radius:8px;box-shadow:0 16px 40px rgba(0,0,0,.28);z-index:100002;font-family:Inter,Arial,sans-serif;text-align:left;cursor:default}' +
        '.ukn-panel.open{display:flex}' +
        '.ukn-head{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:14px 16px;border-bottom:1px solid #eee;background:#faf9ee;border-radius:8px 8px 0 0}' +
        '.ukn-head strong{font-size:14px;letter-spacing:.06em;font-weight:800}' +
        '.ukn-tools{display:flex;gap:6px}' +
        '.ukn-tools button{background:none;border:0;color:#555;font:700 11px Inter,Arial,sans-serif;cursor:pointer;padding:4px 6px;border-radius:4px}' +
        '.ukn-tools button:hover{background:#fbce60;color:#000}' +
        '.ukn-list{overflow-y:auto;flex:1}' +
        '.ukn-item{position:relative;display:block;width:100%;box-sizing:border-box;text-align:left;background:#fff;border:0;border-bottom:1px solid #f0f0f0;padding:12px 38px 12px 16px;cursor:pointer;font-family:inherit;color:inherit}' +
        '.ukn-item:hover{background:#faf9ee}' +
        '.ukn-item.unread{background:#fff9e6;box-shadow:inset 4px 0 0 #fbce60}' +
        '.ukn-item.unread:hover{background:#fff3cc}' +
        '.ukn-title{font-size:13px;font-weight:800;margin:0 0 2px}' +
        '.ukn-msg{font-size:13px;color:#444;line-height:1.45;margin:0 0 4px;word-break:break-word}' +
        '.ukn-time{font-size:11px;color:#888}' +
        '.ukn-del{position:absolute;top:8px;right:8px;background:none;border:0;color:#aaa;font-size:18px;line-height:1;cursor:pointer;padding:2px 6px;border-radius:4px}' +
        '.ukn-del:hover{color:#000;background:#eee}' +
        '.ukn-empty{padding:34px 16px;text-align:center;color:#777;font-size:13px}' +
        '@media (max-width:520px){.ukn-panel{position:fixed;left:8px;right:8px;top:80px;width:auto;max-width:none}}' +
        /* Same text sizes everywhere (page styles like ".navbar button{font-size:18px}" must not leak into the panel) */
        '.ukn-panel{-webkit-text-size-adjust:100%;text-size-adjust:100%}' +
        '.ukn-panel .ukn-head strong{font-size:14px!important}' +
        '.ukn-panel .ukn-tools button{font-size:12px!important;font-weight:700!important;line-height:1.2!important}' +
        '.ukn-panel .ukn-title{font-size:13px!important;line-height:1.3!important}' +
        '.ukn-panel .ukn-msg{font-size:13px!important}' +
        '.ukn-panel .ukn-time{font-size:11px!important}' +
        '.ukn-panel .ukn-del{font-size:18px!important}' +
        '.ukn-panel .ukn-empty{font-size:13px!important}';

    function svgBell() {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
            '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>';
    }

    function api(url, method) {
        return fetch(url, { method: method || 'GET', headers: { 'Authorization': 'Bearer ' + token } })
            .then(function (res) {
                if (res.status === 401 || res.status === 403) { stopped = true; throw new Error('auth'); }
                if (!res.ok) throw new Error('http ' + res.status);
                return res.json();
            });
    }

    function timeAgo(iso) {
        if (!iso) return '';
        var t = new Date(iso).getTime();
        if (isNaN(t)) return '';
        var s = Math.max(0, Math.floor((Date.now() - t) / 1000));
        if (s < 60) return 'just now';
        var m = Math.floor(s / 60);
        if (m < 60) return m + ' min ago';
        var h = Math.floor(m / 60);
        if (h < 24) return h + ' hr ago';
        var d = Math.floor(h / 24);
        if (d < 7) return d + (d === 1 ? ' day ago' : ' days ago');
        return new Date(iso).toLocaleDateString();
    }

    function go(link) { window.location.href = './' + String(link).replace(/^\.?\//, ''); }

    function setBadge(n) {
        var b = els.badge;
        if (n > 0) { b.textContent = n > 9 ? '9+' : String(n); b.classList.add('show'); }
        else { b.textContent = ''; b.classList.remove('show'); }
        els.bell.setAttribute('aria-label', n > 0 ? 'Notifications (' + n + ' unread)' : 'Notifications');
    }

    function mk(tag, cls, text) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (text != null) e.textContent = text;
        return e;
    }

    function renderList(items) {
        var list = els.list;
        list.innerHTML = '';
        if (!items.length) { list.appendChild(mk('div', 'ukn-empty', 'No notifications yet.')); return; }
        items.forEach(function (n) {
            var row = mk('div', 'ukn-item' + (n.isRead ? '' : ' unread'));
            row.setAttribute('role', 'button');
            row.tabIndex = 0;
            row.appendChild(mk('p', 'ukn-title', n.title));
            if (n.message) row.appendChild(mk('p', 'ukn-msg', n.message));
            row.appendChild(mk('span', 'ukn-time', timeAgo(n.createdAt)));

            var del = mk('button', 'ukn-del', '\u00d7');
            del.type = 'button';
            del.setAttribute('aria-label', 'Delete notification');
            del.addEventListener('click', function (e) {
                e.stopPropagation();
                api('/api/notifications/' + n.notificationId, 'DELETE').then(refreshAll).catch(function () {});
            });
            row.appendChild(del);

            function open() {
                var p = n.isRead ? Promise.resolve() : api('/api/notifications/' + n.notificationId + '/read', 'PUT').catch(function () {});
                p.then(function () {
                    if (n.link) go(n.link); else refreshAll();
                });
            }
            row.addEventListener('click', open);
            row.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
            list.appendChild(row);
        });
    }

    function loadList() {
        return api('/api/notifications/user/' + encodeURIComponent(userId)).then(function (items) {
            renderList(items.slice(0, 30));
            var unread = items.filter(function (n) { return !n.isRead; }).length;
            lastUnread = unread;
            setBadge(unread);
            return items;
        });
    }

    function loadCount() {
        return api('/api/notifications/unread-count').then(function (r) {
            var n = r.unread || 0;
            var increased = lastUnread !== null && n > lastUnread;
            setBadge(n);
            lastUnread = n;
            if (increased) onNew();
            return n;
        });
    }

    function refreshAll() { return panelOpen ? loadList().catch(function () {}) : loadCount().catch(function () {}); }

    // A new notification arrived while the page was open
    function onNew() {
        if (panelOpen) { loadList().catch(function () {}); return; }
        api('/api/notifications/user/' + encodeURIComponent(userId)).then(function (items) {
            var latest = items.filter(function (n) { return !n.isRead; })[0];
            if (!latest || !window.ukayToast) return;
            var opts = { type: 'info', duration: 5000 };
            if (latest.link) opts.action = { label: 'VIEW', href: './' + latest.link };
            window.ukayToast(latest.title + (latest.message ? ': ' + latest.message : ''), opts);
        }).catch(function () {});
    }

    function togglePanel(force) {
        panelOpen = typeof force === 'boolean' ? force : !panelOpen;
        els.panel.classList.toggle('open', panelOpen);
        els.bell.setAttribute('aria-expanded', panelOpen ? 'true' : 'false');
        if (panelOpen) {
            els.list.innerHTML = '';
            els.list.appendChild(mk('div', 'ukn-empty', 'Loading...'));
            loadList().catch(function () {
                els.list.innerHTML = '';
                els.list.appendChild(mk('div', 'ukn-empty', 'Could not load notifications.'));
            });
        }
    }

    function confirmClear() {
        var msg = 'Delete all of your notifications?';
        if (window.ukayConfirm) return window.ukayConfirm(msg, { title: 'Clear notifications?', confirmText: 'CLEAR', cancelText: 'CANCEL' });
        return Promise.resolve(window.confirm(msg));
    }

    function build() {
        var mount = document.querySelector('[data-notif-mount]') || document.querySelector('.nav-right') ||
            document.querySelector('.top-links') || document.querySelector('.topbar-right');
        if (!mount) return;

        var style = document.createElement('style');
        style.textContent = CSS;
        document.head.appendChild(style);

        var wrap = mk('span', 'ukn-wrap' + (isAdmin ? ' ukn-admin' : ''));
        var bell = mk('button', 'ukn-bell');
        bell.type = 'button';
        bell.setAttribute('aria-label', 'Notifications');
        bell.setAttribute('aria-haspopup', 'true');
        bell.setAttribute('aria-expanded', 'false');
        bell.innerHTML = svgBell();
        var badge = mk('span', 'ukn-badge');
        bell.appendChild(badge);

        var panel = mk('div', 'ukn-panel');
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-label', 'Notifications');
        var head = mk('div', 'ukn-head');
        head.appendChild(mk('strong', null, 'NOTIFICATIONS'));
        var tools = mk('div', 'ukn-tools');
        var markAll = mk('button', null, 'Mark all read'); markAll.type = 'button';
        var clear = mk('button', null, 'Clear all'); clear.type = 'button';
        tools.appendChild(markAll); tools.appendChild(clear);
        head.appendChild(tools);
        var list = mk('div', 'ukn-list');
        panel.appendChild(head); panel.appendChild(list);

        wrap.appendChild(bell); wrap.appendChild(panel);
        // Customers: Home, Cart, Notifications, Profile - so the bell goes just before the profile icon
        var profileEl = !isAdmin ? mount.querySelector('[data-nav-profile]') : null;
        if (profileEl && profileEl.parentNode === mount) mount.insertBefore(wrap, profileEl); else mount.appendChild(wrap);
        els = { wrap: wrap, bell: bell, badge: badge, panel: panel, list: list };

        bell.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); togglePanel(); });
        panel.addEventListener('click', function (e) { e.stopPropagation(); });
        document.addEventListener('click', function () { if (panelOpen) togglePanel(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && panelOpen) { togglePanel(false); bell.focus(); } });

        markAll.addEventListener('click', function () {
            api('/api/notifications/read-all', 'PUT').then(loadList).catch(function () {});
        });
        clear.addEventListener('click', function () {
            confirmClear().then(function (yes) {
                if (yes) api('/api/notifications', 'DELETE').then(loadList).catch(function () {});
            });
        });

        // toasts need notify.js; load it if the page doesn't already have it
        if (!window.ukayToast) {
            var s = document.createElement('script');
            s.src = './js/notify.js';
            document.body.appendChild(s);
        }

        loadCount().catch(function () {});
        setInterval(function () {
            if (stopped || document.hidden) return;
            loadCount().catch(function () {});
        }, POLL_MS);
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden && !stopped) loadCount().catch(function () {});
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', build);
    else build();
})();