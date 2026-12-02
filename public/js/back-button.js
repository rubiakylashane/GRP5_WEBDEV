/* Back button.
   Usage (before </body>):
     <script src="./js/back-button.js" data-target=".some-container" data-fallback="./index.php"></script>
   - data-target   : CSS selector of the content box to place the button in (inserted at the top of it).
                     If not found, the button floats in the top-left corner instead.
   - data-offset   : optional extra space (CSS margin, e.g. "20px 0 0 24px") when the box has no padding of its own.
   - data-fallback : page to open when there is no browser history to go back to. */
(function () {
    var tag = document.currentScript;
    var targetSel = tag && tag.getAttribute('data-target');
    var offset = tag && tag.getAttribute('data-offset');
    var fallback = (tag && tag.getAttribute('data-fallback')) || './index.php';

    var ICON =
        '<svg class="gbb-icon" viewBox="0 0 100 100" width="34" height="34" aria-hidden="true" focusable="false">' +
        '<path d="M44 20 Q47 17 49.5 20 L49.5 35 C69 35 83 50 83 77 C71 62 62 59 49.5 60 L49.5 76 ' +
        'Q47 80 44 77 L12 52 Q10 48 12 46 Z" fill="none" stroke="currentColor" stroke-width="4.5" ' +
        'stroke-linejoin="round" stroke-linecap="round"/></svg>';

    var CSS =
        '.gbb{display:flex;align-items:center;justify-content:center;width:fit-content;max-width:100%;align-self:flex-start;' +
        'justify-self:start;flex:none;height:auto;padding:0;margin:0 0 12px 0;border:0;background:none;box-shadow:none;' +
        'color:#000;cursor:pointer;line-height:0;z-index:5;transition:color .15s,transform .15s}' +
        '.gbb:hover{color:#fbce60;transform:translateX(-2px)}' +
        '.gbb:active{color:#fbce60;transform:scale(.94)}' +
        '.gbb:focus-visible{outline:2px solid #f7b92c;outline-offset:4px;border-radius:6px}' +
        '.gbb .gbb-icon{display:block}' +
        '.gbb.gbb-float{position:fixed;left:16px;margin:0;z-index:9998}';

    function goBack() {
        var sameSiteRef = false;
        try {
            if (document.referrer) {
                var ref = new URL(document.referrer);
                sameSiteRef = ref.origin === location.origin && ref.href !== location.href;
            }
        } catch (e) {
            sameSiteRef = false;
        }

        if (window.history.length > 1 && sameSiteRef) {
            window.history.back();
        } else {
            window.location.href = fallback;
        }
    }

    function build() {
        if (document.getElementById('globalBackBtn')) return;

        var style = document.createElement('style');
        style.textContent = CSS;
        document.head.appendChild(style);

        var btn = document.createElement('button');
        btn.id = 'globalBackBtn';
        btn.type = 'button';
        btn.className = 'gbb';
        btn.setAttribute('aria-label', 'Go back');
        btn.innerHTML = ICON;
        btn.addEventListener('click', goBack);

        var target = targetSel ? document.querySelector(targetSel) : null;
        if (target) {
            if (offset) btn.style.margin = offset;
            target.insertBefore(btn, target.firstChild);
        } else {
            btn.classList.add('gbb-float');
            document.body.appendChild(btn);
            var bar = document.querySelector('header.navbar, header.topbar, header');
            var top = 16;
            if (bar) {
                var cs = getComputedStyle(bar);
                if (cs.position === 'fixed' || cs.position === 'sticky') {
                    top = Math.round(bar.getBoundingClientRect().height) + 12;
                }
            }
            btn.style.top = top + 'px';
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', build);
    } else {
        build();
    }
})();