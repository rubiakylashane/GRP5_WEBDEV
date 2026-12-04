<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Uky Uky</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/login.css">

    <script defer src="./js/password-visibility.js"></script>

    <style>
        /* Only what login.css does not already cover */
        #loginForm .forgot-note {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            color: #34495e;
            text-align: center;
            margin: 0 0 20px;
        }

        #loginForm .dev-link {
            display: none;
            margin-top: 14px;
            padding: 12px;
            background-color: var(--bg-cream);
            border: 1px dashed var(--border-gray);
            border-radius: 4px;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            text-align: left;
            word-break: break-all;
        }

        #loginForm .dev-link a {
            color: var(--link-orange);
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="logo-container">
            <img src="./images/LOGO.png" alt="Uky Uky Logo">
        </div>

        <h2><strong>Forgot</strong> your password?</h2>

        <form id="loginForm">

            <p class="forgot-note">
                Enter your email or username and we will email you a 6-digit code to reset your password.
            </p>

            <div class="form-group">
                <label for="email" class="login-label" style="font-size: 14px !important;">EMAIL OR USERNAME</label>
                <input
                    type="text"
                    id="email"
                    name="email"
                    placeholder="Enter your email or username"
                    autocomplete="username"
                    autocapitalize="none"
                    spellcheck="false"
                    required
                >
            </div>

            <div class="form-group" id="codeGroup" style="display:none;">
                <label for="code" class="login-label" style="font-size: 14px !important;">6-DIGIT CODE</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    placeholder="Enter the code from your email"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    pattern="[0-9]*"
                    style="letter-spacing:6px;text-align:center;font-size:18px;"
                >
                <p class="forgot-note" style="margin:8px 0 0;">
                    Didn't get it? Check spam, or <a href="#" id="resendLink" style="color:var(--link-orange);text-decoration:underline;">send a new code</a>.
                </p>
            </div>

            <button type="submit" class="btn-login" id="submitBtn">Send code</button>

            <div id="message" class="message" aria-live="polite"></div>

            <div id="devLink" class="dev-link"></div>

            <div class="signup-prompt">
                Remembered it? <a href="./login.php">Log in</a>
            </div>

        </form>
    </div>

    <script>
        let stage = 'request';   // 'request' = ask for a code, 'verify' = type the code

        function showMessage(text, type) {
            const el = document.getElementById('message');
            el.textContent = text;
            el.className = 'message ' + (type || 'error');
        }

        async function postJson(url, payload) {
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const text = await response.text();
            if (!response.ok) throw new Error(text || 'Something went wrong. Please try again.');
            return JSON.parse(text);
        }

        async function requestCode(login) {
            const data = await postJson('./api/auth/forgot-password', { login });
            showMessage(data.message, 'info');
            stage = 'verify';
            document.getElementById('codeGroup').style.display = 'block';
            document.getElementById('submitBtn').textContent = 'Verify code';
            document.getElementById('code').focus();

            // Only when the server is set to RESET_SHOW_LINK=1 (demo / no email server)
            if (data.devCode) {
                const box = document.getElementById('devLink');
                box.textContent = 'Demo mode (email is not set up on this server). Your code is: ' + data.devCode;
                box.style.display = 'block';
            }
        }

        document.getElementById('resendLink').addEventListener('click', async function (event) {
            event.preventDefault();
            const login = document.getElementById('email').value.trim();
            if (!login) { showMessage('Please enter your email or username.'); return; }
            document.getElementById('devLink').style.display = 'none';
            showMessage('Sending...', 'info');
            try { await requestCode(login); }
            catch (error) { showMessage(error.message || 'Something went wrong. Please try again.'); }
        });

        document.getElementById('loginForm').addEventListener('submit', async function (event) {
            event.preventDefault();
            const login = document.getElementById('email').value.trim();
            if (!login) { showMessage('Please enter your email or username.'); return; }

            const button = document.getElementById('submitBtn');
            const label = button.textContent;
            button.disabled = true;
            document.getElementById('devLink').style.display = 'none';

            try {
                if (stage === 'request') {
                    button.textContent = 'Sending...';
                    showMessage('Sending...', 'info');
                    await requestCode(login);
                } else {
                    const code = document.getElementById('code').value.replace(/\s+/g, '');
                    if (!/^\d{6}$/.test(code)) { showMessage('Enter the 6-digit code from your email.'); return; }
                    button.textContent = 'Checking...';
                    const data = await postJson('./api/auth/verify-reset-code', { login, code });
                    window.location.href = './resetpassword.php?token=' + encodeURIComponent(data.token);
                    return;
                }
            } catch (error) {
                showMessage(error.message || 'Something went wrong. Please try again.');
            } finally {
                button.disabled = false;
                if (stage === 'request') button.textContent = 'Send code';
                else button.textContent = 'Verify code';
            }
        });
    </script>

<script src="./js/back-button.js" data-target=".login-wrapper" data-fallback="./login.php"></script>
</body>
</html>
