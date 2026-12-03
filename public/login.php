<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Log In | Ukay Ukay</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/login.css">

    <script defer src="./js/password-visibility.js"></script>
</head>

<body>

    <div class="login-wrapper">

        <div class="logo-container">
            <img src="./images/LOGO.png" alt="Ukay Ukay Logo">
        </div>

        <h2><strong>Log in</strong> to continue shopping</h2>

        <form id="loginForm">

            <div class="form-group">
                <label for="email" class="login-label"
                  style="font-size: 14px !important;">
                     EMAIL OR USERNAME
</label>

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

            <div class="form-group">
                <label for="password" class="login-label">PASSWORD</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div style="text-align:right; margin:-6px 0 16px;">
                <a href="./forgotpassword.php" style="font-family:'Inter',sans-serif; font-size:12px; color:var(--link-orange); text-decoration:underline;">Forgot password?</a>
            </div>

            <button type="submit" class="btn-login">
                Log in
            </button>

            <div id="message" class="message" aria-live="polite"></div>

            <div class="signup-prompt">
                Don’t have an account?
                <a href="./REGISTRATION.php">Sign up</a>
            </div>

            <div class="signup-prompt" style="margin-top: 10px;">
                Need help? <a href="./contact.php">Contact us</a>
            </div>

        </form>
    </div>

    <script>
        // After logging in, admins open the admin portal and customers always land on the homepage.
        const HOME_URL = './index.php';

        // Already logged in -> go straight to the right place.
        if (sessionStorage.getItem('authToken')) {
            const role = (sessionStorage.getItem('currentUserRole') || '').toLowerCase();
            window.location.href = role === 'admin' ? './admin.php' : HOME_URL;
        }

        async function loginUser(login, password) {
            const response = await fetch('./api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ login, password })
            });

            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(errorText || 'Login failed');
            }

            return response.json();
        }

        function showMessage(text, type = 'error') {
            const messageElement = document.getElementById('message');
            messageElement.textContent = text;
            messageElement.className = `message ${type}`;
        }

        const urlParams = new URLSearchParams(window.location.search);

        if (urlParams.get('reset') === '1') {
            showMessage('Password changed. Log in with your new password.', 'info');
        }

        if (urlParams.get('loggedOut') === '1') {
            showMessage('You have been logged out successfully.', 'info');
        }

        document.getElementById('loginForm')
            .addEventListener('submit', async function(event) {
                event.preventDefault();

                const email = document.getElementById('email').value.trim();
                const password = document.getElementById('password').value;

                if (!email || !password) {
                    showMessage('Email or username and password are required.');
                    return;
                }

                const submitButton = document.querySelector('#loginForm button[type="submit"]');
                submitButton.disabled = true;
                submitButton.dataset.label = submitButton.textContent;
                submitButton.textContent = 'Logging in...';
                showMessage('Logging in...', 'info');

                try {
                    const data = await loginUser(email, password);

                    sessionStorage.setItem('authToken', data.token);
                    sessionStorage.setItem('currentUserId', data.userId);
                    sessionStorage.setItem('currentUserRole', data.role);
                    sessionStorage.setItem('currentUserEmail', data.email);
                    sessionStorage.setItem('currentUsername', data.username || '');
                    sessionStorage.setItem('currentUserFullName', data.fullName);

                    if (String(data.role || '').toLowerCase() === 'admin') {
                        window.location.href = './admin.php';   // admins land on the admin portal
                    } else {
                        window.location.href = HOME_URL;         // customers always start on the homepage
                    }
                } catch (error) {
                    showMessage('Login failed: ' + (error.message || 'Invalid credentials'));
                    submitButton.disabled = false;
                    submitButton.textContent = submitButton.dataset.label || 'Log in';
                }
            });
    </script>

<script src="./js/back-button.js" data-target=".login-wrapper" data-fallback="./index.php"></script>
</body>
</html>