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
    if (!token || !userId) return;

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
        '@media (max-width:520px){.ukn-panel{position:fixed;left:8px;right:8px;top:80px;width:auto;max-width:none}}';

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
        mount.appendChild(wrap);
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