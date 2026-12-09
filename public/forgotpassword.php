<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/LOGO.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Uky Uky</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/forgotpassword.css">
</head>

<body>

    <!-- Blurred homepage behind the form (same as the registration page) -->
    <iframe class="fp-bg" src="./index.php" title="" tabindex="-1" aria-hidden="true" loading="eager"></iframe>
    <div class="fp-bg-dim" aria-hidden="true"></div>

    <main class="fp-card">

        <a href="./index.php" class="fp-close" id="fpClose" aria-label="Close">&times;</a>

        <div class="fp-brand">
            <img src="./images/LOGO.png" alt="Uky Uky Logo">
        </div>

        <!-- ============ STEP 1: ask for a code ============ -->
        <section id="panelRequest" class="fp-panel">
            <h1>Forgot your password?</h1>
            <p class="fp-sub">No worries. Enter your registered email address and we&rsquo;ll send you a 6-digit code to reset your password.</p>

            <form id="requestForm" novalidate>
                <div class="fp-group">
                    <label for="login" class="fp-label">Email address</label>
                    <div class="fp-field" id="loginField">
                        <input
                            type="email"
                            id="login"
                            name="login"
                            placeholder="Enter your registered email"
                            autocomplete="email"
                            autocapitalize="none"
                            spellcheck="false"
                            maxlength="150"
                            required
                        >
                    </div>
                </div>

                <div id="requestAlert" class="fp-alert" role="alert" hidden></div>

                <button type="submit" class="fp-btn" id="requestBtn">
                    <span class="fp-spin" aria-hidden="true"></span>
                    <span class="fp-btn-label">Send code</span>
                </button>
            </form>
        </section>

        <!-- ============ STEP 2: type the code ============ -->
        <section id="panelVerify" class="fp-panel" hidden>
            <h1>Check your email</h1>
            <p class="fp-sub">If an account is registered with <strong id="whoEl"></strong>, we sent it a 6-digit code. Check your inbox.</p>
            <div class="fp-alert fp-alert--info fp-spam-note" role="note"><strong>Can’t find it?</strong> Check your <strong>Spam</strong> or <strong>Junk</strong> folder (in Gmail, also check Promotions). If it’s there, mark it as <strong>Not spam</strong> so our next emails reach your inbox.</div>

            <form id="verifyForm" novalidate>
                <label class="fp-label" id="otpLabel" for="otp1">6-digit code</label>
                <div class="fp-otp" id="otp" role="group" aria-labelledby="otpLabel">
                    <input id="otp1" type="text" inputmode="numeric" autocomplete="one-time-code" aria-label="Digit 1" autocapitalize="none" spellcheck="false">
                    <input type="text" inputmode="numeric" autocomplete="off" aria-label="Digit 2" spellcheck="false">
                    <input type="text" inputmode="numeric" autocomplete="off" aria-label="Digit 3" spellcheck="false">
                    <input type="text" inputmode="numeric" autocomplete="off" aria-label="Digit 4" spellcheck="false">
                    <input type="text" inputmode="numeric" autocomplete="off" aria-label="Digit 5" spellcheck="false">
                    <input type="text" inputmode="numeric" autocomplete="off" aria-label="Digit 6" spellcheck="false">
                </div>

                <div class="fp-meta">
                    <span id="expiryText" aria-live="off">Code expires in <b id="expiryClock">5:00</b></span>
                    <button type="button" class="fp-link-btn" id="resendBtn" disabled>Resend code</button>
                </div>

                <div id="devBox" class="fp-dev" hidden>
                    <strong id="devCode"></strong><br>
                    Demo mode: email isn&rsquo;t set up on this server.
                    <button type="button" class="fp-link-btn" id="devFill">Fill it in</button>
                </div>

                <div id="verifyAlert" class="fp-alert" role="alert" hidden></div>

                <button type="submit" class="fp-btn" id="verifyBtn">
                    <span class="fp-spin" aria-hidden="true"></span>
                    <span class="fp-btn-label">Verify code</span>
                </button>
            </form>

            <p class="fp-change">Wrong email? <button type="button" class="fp-link-btn" id="changeBtn">Change it</button></p>
        </section>

        <div class="fp-foot" id="loginFoot">
            <p>Remembered it? <a href="./login.php">Back to log in</a></p>
            <p>Need help? <a href="./contact.php">Contact us</a></p>
        </div>

    </main>

    <script>
    (function () {
        'use strict';

        var RESEND_COOLDOWN = 30;      // seconds before "Resend code" can be used again
        var DEFAULT_TTL = 300;         // seconds; replaced by the number in the server's message

        var $ = function (id) { return document.getElementById(id); };
        var login = '';
        var expiresAt = 0, resendAt = 0, ticker = null;
        var busy = false, locked = false;

        var boxes = [].slice.call(document.querySelectorAll('#otp input'));

        // ---------- helpers ----------
        function showAlert(el, text, type) {
            if (!text) { el.hidden = true; el.textContent = ''; return; }
            el.className = 'fp-alert fp-alert--' + (type || 'error');
            el.textContent = text;
            el.hidden = false;
        }

        function setBusy(btn, on, label) {
            busy = on;
            btn.disabled = on;
            btn.classList.toggle('is-loading', on);
            if (label) btn.querySelector('.fp-btn-label').textContent = label;
        }

        async function postJson(url, payload) {
            var response;
            try {
                response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
            } catch (e) {
                throw new Error('We can\u2019t reach the server. Check your connection and try again.');
            }
            var text = await response.text();
            if (!response.ok) {
                var err = new Error(text || 'Something went wrong. Please try again.');
                err.status = response.status;
                throw err;
            }
            try { return JSON.parse(text); } catch (e) { return {}; }
        }

        // ---------- code boxes ----------
        function otpValue() { return boxes.map(function (b) { return b.value; }).join(''); }

        function paint() {
            boxes.forEach(function (b) { b.classList.toggle('is-filled', b.value !== ''); });
        }

        function clearOtp(focusFirst) {
            boxes.forEach(function (b) { b.value = ''; });
            $('otp').classList.remove('is-error');
            paint();
            if (focusFirst) boxes[0].focus();
        }

        function failOtp() {
            var box = $('otp');
            box.classList.remove('is-error');
            void box.offsetWidth;                 // restart the shake animation
            box.classList.add('is-error');
        }

        function fillFrom(start, digits) {
            for (var j = 0; j < digits.length && start + j < boxes.length; j++) {
                boxes[start + j].value = digits.charAt(j);
            }
            paint();
            boxes[Math.min(start + digits.length, boxes.length - 1)].focus();
            if (otpValue().length === boxes.length) $('verifyBtn').click();
        }

        boxes.forEach(function (box, i) {
            box.addEventListener('input', function () {
                $('otp').classList.remove('is-error');
                var v = box.value.replace(/\D/g, '');
                if (v.length > 1) { box.value = ''; fillFrom(i, v); return; }
                box.value = v;
                paint();
                if (v && i < boxes.length - 1) boxes[i + 1].focus();
                if (otpValue().length === boxes.length) $('verifyBtn').click();
            });
            box.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !box.value && i > 0) {
                    e.preventDefault();
                    boxes[i - 1].value = '';
                    paint();
                    boxes[i - 1].focus();
                } else if (e.key === 'ArrowLeft' && i > 0) {
                    e.preventDefault(); boxes[i - 1].focus();
                } else if (e.key === 'ArrowRight' && i < boxes.length - 1) {
                    e.preventDefault(); boxes[i + 1].focus();
                }
            });
            box.addEventListener('focus', function () { box.select(); });
            box.addEventListener('paste', function (e) {
                var text = ((e.clipboardData || window.clipboardData).getData('text') || '').replace(/\D/g, '');
                if (!text) return;
                e.preventDefault();
                fillFrom(text.length >= boxes.length ? 0 : i, text);
            });
        });

        function lockOtp(on) {
            locked = on;
            boxes.forEach(function (b) { b.disabled = on; });
            $('verifyBtn').disabled = on;
        }

        // ---------- countdown + resend cooldown ----------
        function fmt(sec) {
            var m = Math.floor(sec / 60), s = sec % 60;
            return m + ':' + (s < 10 ? '0' : '') + s;
        }

        function tick() {
            var now = Date.now();
            var left = Math.max(0, Math.round((expiresAt - now) / 1000));
            var wait = Math.max(0, Math.ceil((resendAt - now) / 1000));
            var text = $('expiryText');

            if (left > 0) {
                text.innerHTML = 'Code expires in <b id="expiryClock">' + fmt(left) + '</b>';
            } else {
                text.innerHTML = '<span class="is-expired">Code expired. Request a new one.</span>';
                if (!locked) { lockOtp(true); locked = 'expired'; }
            }

            var resend = $('resendBtn');
            if (!resend.dataset.sending) {
                resend.disabled = wait > 0;
                resend.textContent = wait > 0 ? 'Resend in ' + wait + 's' : 'Resend code';
            }
            if (left === 0 && wait === 0) { clearInterval(ticker); ticker = null; }
        }

        function startTimer(ttl) {
            expiresAt = Date.now() + ttl * 1000;
            resendAt = Date.now() + RESEND_COOLDOWN * 1000;
            clearInterval(ticker);
            tick();
            ticker = setInterval(tick, 1000);
        }

        // ---------- screens ----------
        function showRequest() {
            clearInterval(ticker); ticker = null;
            $('panelVerify').hidden = true;
            $('panelRequest').hidden = false;
            showAlert($('verifyAlert'), '');
            showAlert($('requestAlert'), '');
            $('devBox').hidden = true;
            lockOtp(false);
            clearOtp(false);
            $('login').focus();
            $('login').select();
        }

        function showVerify() {
            $('panelRequest').hidden = true;
            $('panelVerify').hidden = false;
            $('whoEl').textContent = login;
        }

        async function requestCode() {
            var data = await postJson('./api/auth/forgot-password', { login: login });
            var m = /(\d+)\s*minute/i.exec(data.message || '');
            var ttl = m ? Number(m[1]) * 60 : DEFAULT_TTL;

            lockOtp(false);
            clearOtp(false);
            showAlert($('verifyAlert'), '');
            showVerify();
            startTimer(ttl);
            boxes[0].focus();

            // Only when the server runs with RESET_SHOW_LINK=1 (demo / no email server)
            if (data.devCode) {
                $('devCode').textContent = data.devCode;
                $('devFill').onclick = function () { clearOtp(false); fillFrom(0, String(data.devCode)); };
                $('devBox').hidden = false;
            } else {
                $('devBox').hidden = true;
            }
        }

        // ---------- step 1: send the code ----------
        $('requestForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            if (busy) return;
            var value = $('login').value.trim();
            $('loginField').classList.remove('has-error');
            if (!value) {
                $('loginField').classList.add('has-error');
                showAlert($('requestAlert'), 'Please enter your registered email address.', 'error');
                $('login').focus();
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                $('loginField').classList.add('has-error');
                showAlert($('requestAlert'), 'Please enter a valid email address.', 'error');
                $('login').focus();
                return;
            }
            login = value;
            showAlert($('requestAlert'), '');
            setBusy($('requestBtn'), true, 'Sending...');
            try {
                await requestCode();
            } catch (err) {
                showAlert($('requestAlert'), err.message || 'Something went wrong. Please try again.', 'error');
            } finally {
                setBusy($('requestBtn'), false, 'Send code');
            }
        });

        $('login').addEventListener('input', function () {
            $('loginField').classList.remove('has-error');
            showAlert($('requestAlert'), '');
        });

        // ---------- step 2: verify ----------
        $('verifyForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            if (busy || locked) return;
            var code = otpValue();
            if (code.length < boxes.length) {
                failOtp();
                showAlert($('verifyAlert'), 'Enter all 6 digits of the code from your email.', 'error');
                var firstEmpty = boxes.filter(function (b) { return !b.value; })[0];
                (firstEmpty || boxes[0]).focus();
                return;
            }
            showAlert($('verifyAlert'), '');
            setBusy($('verifyBtn'), true, 'Checking...');
            var redirecting = false;
            try {
                var data = await postJson('./api/auth/verify-reset-code', { login: login, code: code });
                redirecting = true;
                clearInterval(ticker);
                boxes.forEach(function (b) { b.disabled = true; });
                showAlert($('verifyAlert'), 'Code verified. Taking you to set a new password...', 'success');
                $('verifyBtn').querySelector('.fp-btn-label').textContent = 'Verified';
                window.location.href = './resetpassword.php?token=' + encodeURIComponent(data.token);
            } catch (err) {
                failOtp();
                showAlert($('verifyAlert'), err.message || 'Something went wrong. Please try again.', 'error');
                if (err.status === 429) {                       // too many wrong tries: only a new code helps
                    lockOtp(true);
                } else {
                    boxes.forEach(function (b) { b.value = ''; });
                    paint();
                    boxes[0].focus();
                }
            } finally {
                if (!redirecting) {
                    setBusy($('verifyBtn'), false, 'Verify code');
                    if (locked) $('verifyBtn').disabled = true;
                }
            }
        });

        // ---------- resend / change ----------
        $('resendBtn').addEventListener('click', async function () {
            var btn = this;
            if (btn.disabled || busy) return;
            btn.dataset.sending = '1';
            btn.disabled = true;
            btn.textContent = 'Sending...';
            showAlert($('verifyAlert'), '');
            try {
                await requestCode();
                showAlert($('verifyAlert'), 'A new code is on its way. The old one no longer works.', 'info');
            } catch (err) {
                showAlert($('verifyAlert'), err.message || 'Something went wrong. Please try again.', 'error');
            } finally {
                delete btn.dataset.sending;
                tick();
            }
        });

        $('changeBtn').addEventListener('click', showRequest);

        $('login').focus();
    })();
    </script>

</body>
</html>