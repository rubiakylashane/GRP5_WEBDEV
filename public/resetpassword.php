<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | Ukay Ukay</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/forgotpassword.css">

    <script defer src="./js/password-visibility.js"></script>
</head>

<body>

    <!-- Blurred homepage behind the form (same as the registration page) -->
    <iframe class="fp-bg" src="./index.php" title="" tabindex="-1" aria-hidden="true" loading="eager"></iframe>
    <div class="fp-bg-dim" aria-hidden="true"></div>

    <main class="fp-card">

        <a href="./index.php" class="fp-close" id="fpClose" aria-label="Close">&times;</a>

        <div class="fp-brand">
            <img src="./images/LOGO.png" alt="Ukay Ukay Logo">
        </div>

        <!-- Checking the link -->
        <section id="panelChecking" class="fp-panel">
            <div class="fp-loading" role="status">
                <div class="fp-ring" aria-hidden="true"></div>
                Checking your link...
            </div>
        </section>

        <!-- Bad / expired link -->
        <section id="panelInvalid" class="fp-panel" hidden>
            <h1>Link no longer works</h1>
            <p class="fp-sub" id="invalidText" role="alert">This reset link is invalid or has expired. Please request a new one.</p>
            <a class="fp-btn" href="./forgotpassword.php">Request a new code</a>
        </section>

        <!-- New password form -->
        <section id="panelForm" class="fp-panel" hidden>
            <h1>Create a new password</h1>
            <p class="fp-sub">Your code is verified. Choose a strong password you haven&rsquo;t used before.</p>

            <form id="resetForm" novalidate>
                <div class="fp-group">
                    <label for="password" class="fp-label">New password</label>
                    <div class="fp-field">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a strong password"
                            autocomplete="new-password"
                            maxlength="72"
                            aria-describedby="rules"
                            required
                        >
                    </div>

                    <div class="fp-meter" id="meter" data-level="0" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
                    <div class="fp-strength" id="strength" aria-live="polite"></div>

                    <ul class="fp-rules" id="rules">
                        <li data-rule="len">8+ characters</li>
                        <li data-rule="case">Upper &amp; lowercase</li>
                        <li data-rule="num">At least 1 number</li>
                        <li data-rule="sym">1 symbol (! @ # $ %)</li>
                        <li data-rule="space">No spaces</li>
                    </ul>
                </div>

                <div class="fp-group">
                    <label for="confirmPassword" class="fp-label">Confirm password</label>
                    <div class="fp-field">
                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirmPassword"
                            placeholder="Type the new password again"
                            autocomplete="new-password"
                            maxlength="72"
                            required
                        >
                    </div>
                    <p class="fp-hint" id="matchHint" aria-live="polite"></p>
                </div>

                <div id="formAlert" class="fp-alert" role="alert" hidden></div>

                <button type="submit" class="fp-btn" id="saveBtn">
                    <span class="fp-spin" aria-hidden="true"></span>
                    <span class="fp-btn-label">Change password</span>
                </button>
            </form>

            <div class="fp-foot">
                <p><a href="./login.php">Back to log in</a></p>
            </div>
        </section>

        <!-- Done -->
        <section id="panelDone" class="fp-panel" hidden>
            <h1>Password changed</h1>
            <p class="fp-sub" role="status">All set. Taking you to the homepage to log in...</p>
            <a class="fp-btn is-dark" href="./index.php?modal=login">Log in now</a>
        </section>

    </main>

    <script>
    (function () {
        'use strict';

        var $ = function (id) { return document.getElementById(id); };
        var token = new URLSearchParams(window.location.search).get('token') || '';
        var PANELS = ['panelChecking', 'panelInvalid', 'panelForm', 'panelDone'];
        var INVALID = 'This reset link is invalid or has expired. Please request a new one.';

        function show(name) {
            PANELS.forEach(function (id) { $(id).hidden = (id !== name); });
            $('fpClose').style.display = (name === 'panelDone') ? 'none' : '';   // no X on the "Password changed" notice
        }

        function showAlert(text, type) {
            var el = $('formAlert');
            if (!text) { el.hidden = true; el.textContent = ''; return; }
            el.className = 'fp-alert fp-alert--' + (type || 'error');
            el.textContent = text;
            el.hidden = false;
        }

        function linkProblem(text) {
            $('invalidText').textContent = text || INVALID;
            show('panelInvalid');
        }

        // ---------- is the link still good? ----------
        if (!/^[a-f0-9]{64}$/.test(token)) {
            linkProblem(INVALID);
        } else {
            fetch('./api/auth/reset-password/check?token=' + encodeURIComponent(token))
                .then(function (r) { return r.ok ? r.json() : r.text().then(function (t) { throw new Error(t); }); })
                .then(function () { show('panelForm'); $('password').focus(); })
                .catch(function (err) {
                    linkProblem(err instanceof TypeError
                        ? 'We can\u2019t reach the server. Check your connection and request a new code if this keeps happening.'
                        : (err.message || INVALID));
                });
        }

        // ---------- live checklist (same rules the server enforces) ----------
        var RULES = {
            len:   function (p) { return p.length >= 8; },
            'case': function (p) { return /[a-z]/.test(p) && /[A-Z]/.test(p); },
            num:   function (p) { return /\d/.test(p); },
            sym:   function (p) { return /[^A-Za-z0-9\s]/.test(p); },
            space: function (p) { return p.length > 0 && !/\s/.test(p); }
        };
        var LABELS = ['', 'Weak', 'Fair', 'Good', 'Strong'];

        function updateRules() {
            var p = $('password').value, passed = 0;
            [].forEach.call($('rules').querySelectorAll('li'), function (li) {
                var ok = RULES[li.getAttribute('data-rule')](p);
                li.classList.toggle('is-ok', ok);
                if (ok) passed++;
            });
            var level = !p ? 0 : passed <= 2 ? 1 : passed === 3 ? 2 : passed === 4 ? 3 : 4;
            $('meter').setAttribute('data-level', String(level));
            $('strength').textContent = level ? 'Strength: ' + LABELS[level] : '';
            updateMatch();
        }

        function updateMatch() {
            var p = $('password').value, c = $('confirmPassword').value, hint = $('matchHint');
            hint.className = 'fp-hint';
            if (!c) { hint.textContent = ''; return; }
            if (p === c) { hint.textContent = 'Passwords match.'; hint.classList.add('is-ok'); }
            else { hint.textContent = 'Passwords do not match yet.'; hint.classList.add('is-bad'); }
        }

        $('password').addEventListener('input', function () { showAlert(''); updateRules(); });
        $('confirmPassword').addEventListener('input', function () { showAlert(''); updateMatch(); });

        // ---------- save ----------
        $('resetForm').addEventListener('submit', async function (event) {
            event.preventDefault();
            var password = $('password').value;
            var confirm = $('confirmPassword').value;

            function bad(msg, focusId) { showAlert(msg, 'error'); if (focusId) $(focusId).focus(); }

            if (password.length < 8) return bad('Password must be at least 8 characters.', 'password');
            if (/\s/.test(password)) return bad('Password cannot contain spaces.', 'password');
            if (!/[a-z]/.test(password) || !/[A-Z]/.test(password)) return bad('Password must contain both uppercase and lowercase letters.', 'password');
            if (!/\d/.test(password)) return bad('Password must contain at least one number.', 'password');
            if (!/[^A-Za-z0-9]/.test(password)) return bad('Password must contain at least one symbol (! @ # $ %).', 'password');
            if (password !== confirm) return bad('Passwords do not match.', 'confirmPassword');

            var button = $('saveBtn');
            button.disabled = true;
            button.classList.add('is-loading');
            button.querySelector('.fp-btn-label').textContent = 'Saving...';
            showAlert('');

            try {
                var response = await fetch('./api/auth/reset-password', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ token: token, password: password, confirmPassword: confirm })
                });
                if (!response.ok) throw new Error((await response.text()) || 'Could not change your password.');
                show('panelDone');
                window.location.replace('./index.php?modal=login');   // straight to the homepage with the log in box open
            } catch (error) {
                button.disabled = false;
                button.classList.remove('is-loading');
                button.querySelector('.fp-btn-label').textContent = 'Change password';
                showAlert(error instanceof TypeError
                    ? 'We can\u2019t reach the server. Check your connection and try again.'
                    : (error.message || 'Could not change your password.'), 'error');
            }
        });
    })();
    </script>

</body>
</html>