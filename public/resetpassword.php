<?php require_once __DIR__.'/../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | Uky Uky</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/login.css">

    <script defer src="./js/password-visibility.js"></script>
</head>

<body>

    <div class="login-wrapper">

        <div class="logo-container">
            <img src="./images/LOGO.png" alt="Uky Uky Logo">
        </div>

        <h2><strong>Choose</strong> a new password</h2>

        <form id="loginForm" style="display:none;">

            <div class="form-group">
                <label for="password" class="login-label">NEW PASSWORD</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="At least 8 characters, letters and numbers"
                    autocomplete="new-password"
                    maxlength="72"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirmPassword" class="login-label">CONFIRM PASSWORD</label>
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

            <button type="submit" class="btn-login">Change password</button>

            <div class="signup-prompt">
                <a href="./login.php">Back to log in</a>
            </div>

        </form>

        <div id="message" class="message" aria-live="polite" style="font-family:'Inter',sans-serif; font-size:12px; text-align:center; margin-top:16px;">Checking your link...</div>
        <div id="newLink" class="signup-prompt" style="display:none; text-align:center; font-family:'Inter',sans-serif; font-size:12px;">
            <a href="./forgotpassword.php" style="color:var(--link-orange); text-decoration:underline;">Request a new code</a>
        </div>
    </div>

    <script>
        const token = new URLSearchParams(window.location.search).get('token') || '';
        const form = document.getElementById('loginForm');
        const messageEl = document.getElementById('message');

        function showMessage(text, type) {
            messageEl.textContent = text;
            messageEl.style.color = type === 'error' ? '#c0392b' : '#34495e';
        }

        function linkProblem(text) {
            form.style.display = 'none';
            showMessage(text, 'error');
            document.getElementById('newLink').style.display = 'block';
        }

        // Is the link still good?
        if (!/^[a-f0-9]{64}$/.test(token)) {
            linkProblem('This reset link is invalid or has expired. Please request a new one.');
        } else {
            fetch('./api/auth/reset-password/check?token=' + encodeURIComponent(token))
                .then(r => r.ok ? r.json() : r.text().then(t => { throw new Error(t); }))
                .then(() => { form.style.display = ''; showMessage(''); })
                .catch(err => linkProblem(err.message || 'This reset link is invalid or has expired. Please request a new one.'));
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirmPassword').value;

            if (password.length < 8) return showMessage('Password must be at least 8 characters.', 'error');
            if (/\s/.test(password)) return showMessage('Password cannot contain spaces.', 'error');
            if (!/[a-z]/.test(password) || !/[A-Z]/.test(password)) return showMessage('Password must contain both uppercase and lowercase letters.', 'error');
            if (!/\d/.test(password)) return showMessage('Password must contain at least one number.', 'error');
            if (!/[^A-Za-z0-9]/.test(password)) return showMessage('Password must contain at least one symbol (! @ # $ %).', 'error');
            if (password !== confirm) return showMessage('Passwords do not match.', 'error');

            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            showMessage('Saving...');

            try {
                const response = await fetch('./api/auth/reset-password', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ token, password, confirmPassword: confirm })
                });
                if (!response.ok) throw new Error((await response.text()) || 'Could not change your password.');
                form.style.display = 'none';
                showMessage('Password changed. Taking you to log in...');
                setTimeout(function () { window.location.href = './login.php?reset=1'; }, 1500);
            } catch (error) {
                button.disabled = false;
                showMessage(error.message || 'Could not change your password.', 'error');
            }
        });
    </script>

<script src="./js/back-button.js" data-target=".login-wrapper" data-fallback="./login.php"></script>
</body>
</html>
