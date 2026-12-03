<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Ukay Ukay</title>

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
            <img src="./images/LOGO.png" alt="Ukay Ukay Logo">
        </div>

        <h2><strong>Forgot</strong> your password?</h2>

        <form id="loginForm">

            <p class="forgot-note">
                Enter your email or username and we will send you a link to choose a new password.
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

            <button type="submit" class="btn-login">Send reset link</button>

            <div id="message" class="message" aria-live="polite"></div>

            <div id="devLink" class="dev-link"></div>

            <div class="signup-prompt">
                Remembered it? <a href="./login.php">Log in</a>
            </div>

        </form>
    </div>

    <script>
        function showMessage(text, type) {
            const el = document.getElementById('message');
            el.textContent = text;
            el.className = 'message ' + (type || 'error');
        }

        document.getElementById('loginForm').addEventListener('submit', async function (event) {
            event.preventDefault();
            const login = document.getElementById('email').value.trim();
            if (!login) { showMessage('Please enter your email or username.'); return; }

            const button = this.querySelector('button[type="submit"]');
            const label = button.textContent;
            button.disabled = true;
            button.textContent = 'Sending...';
            document.getElementById('devLink').style.display = 'none';
            showMessage('Sending...', 'info');

            try {
                const response = await fetch('./api/auth/forgot-password', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ login })
                });
                const text = await response.text();
                if (!response.ok) throw new Error(text || 'Something went wrong. Please try again.');
                const data = JSON.parse(text);
                showMessage(data.message, 'info');

                // Only when the server is set to RESET_SHOW_LINK=1 (demo / no email server)
                if (data.devResetLink) {
                    const box = document.getElementById('devLink');
                    box.textContent = 'Demo mode (email is not set up on this server). Use this link: ';
                    const a = document.createElement('a');
                    a.href = data.devResetLink;
                    a.textContent = data.devResetLink;
                                        box.appendChild(a);
                    box.style.display = 'block';
                }
            } catch (error) {
                showMessage(error.message || 'Something went wrong. Please try again.');
            } finally {
                button.disabled = false;
                button.textContent = label;
            }
        });
    </script>

<script src="./js/back-button.js" data-target=".login-wrapper" data-fallback="./login.php"></script>
</body>
</html>
