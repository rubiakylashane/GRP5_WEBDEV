/* In-page notifications (replaces the browser's "localhost says..." popups)
   ukayToast(message, {type:'success'|'error'|'info', duration:ms, action:{label, href}})
   ukayConfirm(message, {title, confirmText, cancelText}) -> Promise<boolean>
   ukayLogout() -> asks to confirm, then logs out to the guest homepage with the login popup */
(function () {
    if (window.ukayToast) return;

    var ICONS = {
        success: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="#fbce60"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        error: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="#ff9365"/><path d="M12 7v6M12 16.5v.5" fill="none" stroke="#000" stroke-width="2.2" stroke-linecap="round"/></svg>',
        info: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="#fff"/><path d="M12 11v6M12 7.5v.5" fill="none" stroke="#000" stroke-width="2.2" stroke-linecap="round"/></svg>'
    };

    var CSS =
        '.ukay-toast-wrap{position:fixed;left:50%;bottom:28px;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:10px;z-index:100000;pointer-events:none;width:max-content;max-width:calc(100vw - 32px)}' +
        '.ukay-toast{pointer-events:auto;display:flex;align-items:center;gap:12px;background:#111;color:#fff;padding:13px 16px;border-radius:6px;box-shadow:0 8px 24px rgba(0,0,0,.28);font:600 14px/1.35 Inter,Arial,sans-serif;border-left:4px solid #fbce60;opacity:0;transform:translateY(12px);transition:opacity .25s,transform .25s}' +
        '.ukay-toast.show{opacity:1;transform:none}' +
        '.ukay-toast.error{border-left-color:#ff9365}' +
        '.ukay-toast.info{border-left-color:#fff}' +
        '.ukay-toast .ukay-ico{display:flex;flex:none}' +
        '.ukay-toast .ukay-msg{word-break:break-word}' +
        '.ukay-toast a{color:#fbce60;font-weight:800;font-size:12px;letter-spacing:.06em;text-decoration:none;white-space:nowrap;margin-left:6px}' +
        '.ukay-toast a:hover{text-decoration:underline}' +
        '.ukay-toast .ukay-x{background:none;border:0;color:#aaa;font-size:18px;line-height:1;cursor:pointer;padding:0 0 0 4px}' +
        '.ukay-toast .ukay-x:hover{color:#fff}' +
        '.ukay-overlay{position:fixed;inset:0;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center;z-index:100001;padding:16px;opacity:0;transition:opacity .2s}' +
        '.ukay-overlay.show{opacity:1}' +
        '.ukay-dialog{position:relative;text-align:left;background:#fff;color:#111;width:100%;max-width:380px;border-radius:8px;padding:32px 24px 24px;box-shadow:0 16px 40px rgba(0,0,0,.3);font-family:Inter,Arial,sans-serif;transform:translateY(8px);transition:transform .2s}' +
        '.ukay-overlay.show .ukay-dialog{transform:none}' +
        '.ukay-dialog h3{padding-right:28px;margin:0 0 8px;font-size:18px;font-weight:800;letter-spacing:.02em}' +
        '.ukay-dialog p{margin:0 0 22px;font-size:14px;line-height:1.5;color:#444}' +
        '.ukay-actions{display:flex;gap:10px;justify-content:flex-end}' +
        '.ukay-dialog .ukay-dclose{position:absolute;top:8px;right:10px;width:32px;height:32px;border:0;background:none;font-size:26px;line-height:30px;color:#444;cursor:pointer;border-radius:50%;padding:0}' +
        '.ukay-dialog .ukay-dclose:hover{background:#f2f2f2;color:#000}' +
        '.ukay-dialog .ukay-dclose:focus-visible{outline:2px solid #fbce60;outline-offset:2px}' +
        '.ukay-actions button{min-width:104px;padding:11px 16px;font:800 12px Inter,Arial,sans-serif;letter-spacing:.06em;border-radius:4px;cursor:pointer;transition:background .15s,color .15s,border-color .15s}' +
        '.ukay-cancel{background:#fff;color:#000;border:1px solid #000}' +
        '.ukay-cancel:hover{background:#f2f2f2}' +
        '.ukay-ok{background:#000;color:#fff;border:1px solid #000}' +
        '.ukay-ok:hover,.ukay-ok:active{background:#fbce60;color:#000}' +
        '.ukay-actions button:focus-visible{outline:2px solid #fbce60;outline-offset:2px}';

    var styleEl = document.createElement('style');
    styleEl.textContent = CSS;
    (document.head || document.documentElement).appendChild(styleEl);

    var wrap = null;
    function getWrap() {
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.className = 'ukay-toast-wrap';
            wrap.setAttribute('aria-live', 'polite');
            document.body.appendChild(wrap);
        }
        return wrap;
    }

    window.ukayToast = function (message, opts) {
        opts = opts || {};
        var type = opts.type === 'error' || opts.type === 'info' ? opts.type : 'success';
        var duration = opts.duration || (type === 'error' ? 4500 : 3200);

        var t = document.createElement('div');
        t.className = 'ukay-toast ' + type;
        t.setAttribute('role', type === 'error' ? 'alert' : 'status');

        var ico = document.createElement('span');
        ico.className = 'ukay-ico';
        ico.innerHTML = ICONS[type];
        t.appendChild(ico);

        var msg = document.createElement('span');
        msg.className = 'ukay-msg';
        msg.textContent = String(message == null ? '' : message);   // textContent: product names can't inject HTML
        t.appendChild(msg);

        if (opts.action && opts.action.href) {
            var a = document.createElement('a');
            a.href = opts.action.href;
            a.textContent = opts.action.label || 'VIEW';
            t.appendChild(a);
        }

        var x = document.createElement('button');
        x.type = 'button';
        x.className = 'ukay-x';
        x.setAttribute('aria-label', 'Dismiss');
        x.innerHTML = '&times;';
        t.appendChild(x);

        var w = getWrap();
        w.appendChild(t);
        requestAnimationFrame(function () { t.classList.add('show'); });

        var timer = setTimeout(close, duration);
        function close() {
            clearTimeout(timer);
            t.classList.remove('show');
            setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 260);
        }
        x.addEventListener('click', close);
        t.addEventListener('mouseenter', function () { clearTimeout(timer); });
        t.addEventListener('mouseleave', function () { timer = setTimeout(close, 1500); });
        return close;
    };

    var activeConfirm = null;
    window.ukayConfirm = function (message, opts) {
        if (activeConfirm) return activeConfirm;      // never stack two dialogs
        opts = opts || {};

        activeConfirm = new Promise(function (resolve) {
            var previousFocus = document.activeElement;

            var overlay = document.createElement('div');
            overlay.className = 'ukay-overlay';
            var dlg = document.createElement('div');
            dlg.className = 'ukay-dialog';
            dlg.setAttribute('role', 'dialog');
            dlg.setAttribute('aria-modal', 'true');

            var h = document.createElement('h3');
            h.textContent = opts.title || 'Are you sure?';
            var p = document.createElement('p');
            p.textContent = String(message || '');
            var actions = document.createElement('div');
            actions.className = 'ukay-actions';
            var cancel = document.createElement('button');
            cancel.type = 'button';
            cancel.className = 'ukay-cancel';
            cancel.textContent = opts.cancelText || 'CANCEL';
            var ok = document.createElement('button');
            ok.type = 'button';
            ok.className = 'ukay-ok';
            ok.textContent = opts.confirmText || 'CONFIRM';

            var xBtn = document.createElement('button');
            xBtn.type = 'button';
            xBtn.className = 'ukay-dclose';
            xBtn.setAttribute('aria-label', 'Close');
            xBtn.innerHTML = '&times;';

            actions.appendChild(cancel);
            actions.appendChild(ok);
            dlg.appendChild(xBtn);
            dlg.appendChild(h);
            dlg.appendChild(p);
            dlg.appendChild(actions);
            overlay.appendChild(dlg);
            document.body.appendChild(overlay);
            requestAnimationFrame(function () { overlay.classList.add('show'); });
            ok.focus();

            function finish(result) {
                document.removeEventListener('keydown', onKey, true);
                overlay.classList.remove('show');
                setTimeout(function () { if (overlay.parentNode) overlay.parentNode.removeChild(overlay); }, 200);
                activeConfirm = null;
                if (previousFocus && previousFocus.focus) { try { previousFocus.focus(); } catch (e) {} }
                resolve(result);
            }
            function onKey(e) {
                if (e.key === 'Escape') { e.preventDefault(); finish(false); }
                else if (e.key === 'Tab') {          // keep focus inside the dialog
                    e.preventDefault();
                    (document.activeElement === ok ? cancel : ok).focus();
                }
            }
            document.addEventListener('keydown', onKey, true);
            ok.addEventListener('click', function () { finish(true); });
            cancel.addEventListener('click', function () { finish(false); });
            xBtn.addEventListener('click', function () { finish(false); });
            overlay.addEventListener('click', function (e) { if (e.target === overlay) finish(false); });
        });
        return activeConfirm;
    };

    window.ukayLogout = function () {
        return window.ukayConfirm('You will need to log in again to keep shopping.', {
            title: 'Log out?',
            confirmText: 'LOG OUT',
            cancelText: 'STAY'
        }).then(function (yes) {
            if (!yes) return;
            // Tell the server first so the logout shows up in the audit logs (never blocks logging out).
            var token = null;
            try { token = sessionStorage.getItem('authToken'); } catch (e) {}
            var recorded = token
                ? Promise.race([
                    fetch('/api/auth/logout', { method: 'POST', headers: { 'Authorization': 'Bearer ' + token }, keepalive: true }).catch(function () {}),
                    new Promise(function (r) { setTimeout(r, 1500); })
                  ])
                : Promise.resolve();
            return recorded.then(function () {
                try { sessionStorage.removeItem('pendingRedirect'); sessionStorage.clear(); } catch (e) {}
                window.location.replace('./index.php?modal=login');
            });
        });
    };

    // ---- Deactivated-account notice (shown inside the app) ----
    // If an admin deactivates an account while the person is logged in, the API answers 403 "...deactivated...".
    // Any page that includes this file then shows a notice and signs them out, instead of failing silently.
    var DEACTIVATED_RE = /account has been deactivated/i;
    var deactivatedShown = false;

    window.ukayAccountDeactivated = function () {
        if (deactivatedShown) return;
        deactivatedShown = true;
        var overlay = document.createElement('div');
        overlay.className = 'ukay-overlay';
        var dlg = document.createElement('div');
        dlg.className = 'ukay-dialog';
        dlg.setAttribute('role', 'alertdialog');
        dlg.setAttribute('aria-modal', 'true');
        var h = document.createElement('h3');
        h.textContent = 'Account deactivated';
        var p = document.createElement('p');
        p.textContent = 'This account has been deactivated, so you can no longer use it. Please contact support if you think this is a mistake.';
        var actions = document.createElement('div');
        actions.className = 'ukay-actions';
        var ok = document.createElement('button');
        ok.type = 'button';
        ok.className = 'ukay-ok';
        ok.textContent = 'OK';
        actions.appendChild(ok);
        dlg.appendChild(h); dlg.appendChild(p); dlg.appendChild(actions);
        overlay.appendChild(dlg);
        (document.body || document.documentElement).appendChild(overlay);
        requestAnimationFrame(function () { overlay.classList.add('show'); });
        ok.focus();
        function leave() {
            try { sessionStorage.removeItem('pendingRedirect'); sessionStorage.clear(); } catch (e) {}
            window.location.replace('./index.php?modal=login');
        }
        ok.addEventListener('click', leave);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === 'Escape') { e.preventDefault(); leave(); }
        }, true);
    };

    if (window.fetch && !window.__ukayFetchWrapped) {
        window.__ukayFetchWrapped = true;
        var nativeFetch = window.fetch.bind(window);
        window.fetch = function () {
            var args = arguments;
            return nativeFetch.apply(null, args).then(function (res) {
                try {
                    var hasToken = !!sessionStorage.getItem('authToken');
                    var url = String(args[0] && args[0].url ? args[0].url : args[0]);
                    if (hasToken && res.status === 403 && url.indexOf('/api/auth/login') === -1) {
                        res.clone().text().then(function (t) {
                            if (DEACTIVATED_RE.test(t)) window.ukayAccountDeactivated();
                        }).catch(function () {});
                    }
                } catch (e) {}
                return res;
            });
        };
    }
})();
