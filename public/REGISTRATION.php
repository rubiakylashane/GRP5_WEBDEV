<?php require_once __DIR__.'/../includes/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | Ukay Ukay</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/Registrationglobal.css">
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/REGISTRATION.css">

    <script defer src="./js/password-visibility.js"></script>
    <style>
        /* each page keeps the same 20px row spacing the form-body had originally */
        #registrationForm .reg-page { display: flex; flex-direction: column; gap: 14px; }
        #registrationForm .reg-page[hidden] { display: none !important; }
        #registrationForm .next-container[hidden] { display: none !important; }
        #registrationForm .next-container.two-btn { justify-content: space-between; }
        #registrationForm .btn-back-step { flex: 1; min-width: 0; padding: 12px; line-height: 1.2; border: 1px solid #222; border-radius: 4px; background: #fff; color: #222; cursor: pointer; font-family: 'Inter', sans-serif !important; font-size: 14px !important; font-weight: 700; transition: 0.2s ease; }
        #registrationForm .btn-back-step:hover { background: #222; color: #fff; }
        #registrationForm select.invalid-input { border-color: #ef4444 !important; }
        #registrationForm .form-row select:focus { border-color: #fbce60; }
        #registrationForm .form-row select:disabled { background: #f3f3f3; color: #888; cursor: not-allowed; }
        .success-popup { background: rgba(0,0,0,.55) !important; padding: 16px; }
        .success-popup .success-popup-content { position: relative; width: 100%; max-width: 420px; padding: 36px 32px 28px; border-radius: 4px; border-top: 4px solid #fbce60; box-shadow: 0 16px 40px rgba(0,0,0,.3); text-align: center; }
        .success-popup-close { position: absolute; top: 10px; right: 12px; width: 34px; height: 34px; border: 0; background: none; font-size: 26px; line-height: 32px; color: #666; cursor: pointer; border-radius: 4px; padding: 0; }
        .success-popup-close:hover { background: #f2f2f2; color: #000; }
        .success-popup .success-popup-content h3 { margin: 0 0 12px; font-size: 18px; font-weight: 700; letter-spacing: .01em; color: #111; }
        .success-popup .success-popup-content p { margin: 0 0 8px; font-size: 14px; line-height: 1.6; color: #444; }
        .success-popup .success-popup-content .success-popup-note { margin: 0 0 24px; font-size: 13px; color: #777; }
        .success-popup-btn { display: block; width: 100%; padding: 12px; background: #fbce60; border: 0; border-radius: 4px; font-size: 14px; font-weight: 700; letter-spacing: .02em; color: #000; cursor: pointer; transition: background-color .2s; }
        .success-popup-btn:hover { background: #f5c34f; }
    </style>
</head>

<body>

<!-- Blurred homepage behind the form, same as the login popup on the homepage -->
<iframe class="reg-bg" src="./index.php" title="" tabindex="-1" aria-hidden="true" loading="eager"></iframe>
<div class="reg-bg-dim" aria-hidden="true"></div>

<form id="registrationForm" class="frame9">

    <section class="frame10">

        <div class="logo-container">
            <img src="./images/LOGO.png" alt="Logo" class="form-logo">
        </div>

        <div class="form-body">

            <h2 class="form-title">Create your account</h2>

            <p class="form-subtitle">
                Please fill in the details below to register.
            </p>

            <!-- ===== PAGE 1: ACCOUNT ===== -->
            <div class="reg-page" id="regPage1">

            <!-- FIRST NAME -->

            <div class="form-row">
                <label for="firstName">First Name</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="firstName"
                        name="firstName"
                        placeholder="Enter your first name"
                        required
                    >
                    <button type="button" class="validation-icon" id="firstNameError" hidden></button>
                </div>
            </div>

            <!-- MIDDLE NAME -->

            <div class="form-row">
                <label for="middleName">Middle Name</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="middleName"
                        name="middleName"
                        placeholder="Optional middle name"
                    >
                    <button type="button" class="validation-icon" id="middleNameError" hidden></button>
                </div>
            </div>

            <!-- LAST NAME -->

            <div class="form-row">
                <label for="lastName">Last Name</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="lastName"
                        name="lastName"
                        placeholder="Enter your last name"
                        required
                    >
                    <button type="button" class="validation-icon" id="lastNameError" hidden></button>
                </div>
            </div>

            <!-- SUFFIX -->

            <div class="form-row">
                <label for="suffix">Suffix</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="suffix"
                        name="suffix"
                        placeholder="Optional suffix (e.g. Jr., III)"
                    >
                    <button type="button" class="validation-icon" id="suffixError" hidden></button>
                </div>
            </div>

            <!-- EMAIL -->

            <div class="form-row">
                <label for="email">Email Address</label>

                <div class="input-with-icon">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        autocomplete="email"
                        required
                    >
                    <button type="button" class="validation-icon" id="emailError" hidden></button>
                </div>
            </div>

            <!-- USERNAME -->

            <div class="form-row">
                <label for="username">Username</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Choose a unique username"
                        autocomplete="username"
                        maxlength="30"
                        autocapitalize="none"
                        spellcheck="false"
                        required
                    >
                    <button type="button" class="validation-icon" id="usernameError" hidden></button>
                </div>
            </div>

            <!-- PASSWORD -->

            <div class="form-row">
                <label for="password">Password</label>

                <div class="input-with-icon has-eye">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="8+ chars: Aa, 1, symbol"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="validation-icon" id="passwordError" hidden></button>
                </div>
            </div>

            <!-- PASSWORD STRENGTH METER -->

            <div class="password-strength-row">

                <div class="strength-track">
                    <div
                        class="password-strength-bar"
                        id="passwordStrengthBar"
                    ></div>
                </div>

                <div
                    class="password-strength-label"
                    id="passwordStrengthLabel"
                    aria-live="polite"
                >
                    Use 8+ characters with uppercase, lowercase, a number and a symbol (! @ # $ %)
                </div>

            </div>

            <!-- CONFIRM PASSWORD -->

            <div class="form-row">
                <label for="confirmPassword">Confirm Password</label>

                <div class="input-with-icon has-eye">
                    <input
                        type="password"
                        id="confirmPassword"
                        name="confirmPassword"
                        placeholder="Confirm your password"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="validation-icon" id="confirmPasswordError" hidden></button>
                </div>
            </div>

            </div>
            <!-- ===== END PAGE 1 ===== -->

            <!-- ===== PAGE 2: CONTACT & ADDRESS ===== -->
            <div class="reg-page" id="regPage2" hidden>

            <!-- CONTACT NUMBER -->

            <div class="form-row">
                <label for="contactNumber">Contact Number</label>

                <div class="input-with-icon">
                    <input
                        type="tel"
                        id="contactNumber"
                        name="contactNumber"
                        inputmode="numeric"
                        pattern="09[0-9]{9}"
                        maxlength="11"
                        placeholder="Enter your contact number"
                        required
                    >
                    <button type="button" class="validation-icon" id="contactNumberError" hidden></button>
                </div>
            </div>

            <!-- SHIPPING ADDRESS -->

            <div class="form-row">
                <label for="street">House No. / Street</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="street"
                        name="street"
                        placeholder="House no., street, subdivision"
                        autocomplete="address-line1"
                        required
                    >
                    <button type="button" class="validation-icon" id="streetError" hidden></button>
                </div>
            </div>

            <div class="form-row">
                <label for="province">Province</label>

                <div class="input-with-icon">
                    <select id="province" name="province" required>
                        <option value="">Loading provinces...</option>
                    </select>
                    <button type="button" class="validation-icon" id="provinceError" hidden></button>
                </div>
            </div>

            <div class="form-row">
                <label for="city">City / Municipality</label>

                <div class="input-with-icon">
                    <select id="city" name="city" required disabled>
                        <option value="">Select province first</option>
                    </select>
                    <button type="button" class="validation-icon" id="cityError" hidden></button>
                </div>
            </div>

            <div class="form-row">
                <label for="barangay">Barangay</label>

                <div class="input-with-icon">
                    <select id="barangay" name="barangay" required disabled>
                        <option value="">Select city / municipality first</option>
                    </select>
                    <button type="button" class="validation-icon" id="barangayError" hidden></button>
                </div>
            </div>

            <div class="form-row">
                <label for="zipCode">ZIP Code</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="zipCode"
                        name="zipCode"
                        placeholder="e.g. 1000"
                        inputmode="numeric"
                        maxlength="4"
                        autocomplete="postal-code"
                        required
                    >
                    <button type="button" class="validation-icon" id="zipCodeError" hidden></button>
                </div>
            </div>

            </div>
            <!-- ===== END PAGE 2 ===== -->

            <!-- REGISTRATION STATUS -->

            <div id="registerStatus" role="status"></div>

            <!-- LOGIN LINK -->

            <div class="signup-prompt">
                Already have an account?
                <a href="./index.php?modal=login">Log in</a>
            </div>

            <div class="signup-prompt" style="margin-top: 8px;">
                Need help? <a href="./contact.php">Contact us</a>
            </div>

            <!-- BUTTONS -->

            <div class="next-container" id="page1Actions">
                <button type="button" class="frame-2367variant12" id="stepNextBtn">NEXT</button>
            </div>

            <div class="next-container two-btn" id="page2Actions" hidden>
                <button type="button" class="btn-back-step" id="stepBackBtn">BACK</button>
                <button type="submit" class="frame-2367variant12" id="nextBtn">REGISTER</button>
            </div>

        </div>

    </section>

</form>

<!-- SUCCESS POPUP -->

<div id="successPopup" class="success-popup" hidden role="dialog" aria-modal="true" aria-labelledby="successTitle">

    <div class="success-popup-content">

        <button type="button" class="success-popup-close" id="successClose" aria-label="Close">&times;</button>

        <h3 id="successTitle">Registration Successful</h3>

        <p>Thank you for registering with Ukay Ukay. Your account has been created successfully.</p>

        <p class="success-popup-note">You may now log in using your username or email address.</p>

        <button type="button" class="success-popup-btn" id="successLoginBtn">Proceed to Log In</button>

    </div>

</div>

<script>

const registrationForm = document.getElementById('registrationForm');
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirmPassword');
const passwordStrengthBar = document.getElementById('passwordStrengthBar');
const passwordStrengthLabel = document.getElementById('passwordStrengthLabel');
const contactNumberInput = document.getElementById('contactNumber');
const registerStatus = document.getElementById('registerStatus');
const registerButton = document.getElementById('nextBtn');

let formSubmitted = false;

/* PASSWORD STRENGTH */

/* PASSWORD STRENGTH
   Weak   = breaks at least one rule below (the label says which)
   Good   = follows every rule (8-11 characters)
   Strong = follows every rule AND is 12+ characters
   Rules: 8-72 characters, upper + lower case, a number, a symbol, no spaces,
   no 4 same characters in a row, not your username / email name. */

function passwordMissing(p) {
    const miss = [];
    if (p.length < 8) miss.push('at least 8 characters');
    if (!/[a-z]/.test(p)) miss.push('a lowercase letter');
    if (!/[A-Z]/.test(p)) miss.push('an uppercase letter');
    if (!/\d/.test(p)) miss.push('a number');
    if (!/[^A-Za-z0-9\s]/.test(p)) miss.push('a symbol (! @ # $ %)');
    return miss;
}

function getPasswordStrength(password) {

    if (!password) {
        return {
            label: 'Use 8+ characters with uppercase, lowercase, a number and a symbol (! @ # $ %)',
            width: '0%',
            color: '#d1d5db'
        };
    }

    const missing = passwordMissing(password);
    const other = passwordProblem(
        password,
        document.getElementById('username').value,
        document.getElementById('email').value
    );

    if (missing.length) {
        return {
            label: 'Weak - still needs ' + missing.join(', ')
                + (/\s/.test(password) ? '. Spaces are not allowed' : ''),
            width: '30%',
            color: '#ef4444'
        };
    }

    if (other) {
        return {
            label: 'Weak - ' + other.charAt(0).toLowerCase() + other.slice(1),
            width: '30%',
            color: '#ef4444'
        };
    }

    if (password.length >= 12) {
        return {
            label: 'Strong - meets every rule and is 12+ characters',
            width: '100%',
            color: '#22c55e'
        };
    }

    return {
        label: 'Good - meets every rule. Use 12+ characters to make it Strong',
        width: '65%',
        color: '#f59e0b'
    };
}

function setPasswordStrength(password) {

    const result = getPasswordStrength(password);

    passwordStrengthBar.style.width = result.width;
    passwordStrengthBar.style.backgroundColor = result.color;

    passwordStrengthLabel.textContent = result.label;
}

function updatePasswordMeter() {
    setPasswordStrength(passwordInput.value);
}

passwordInput.addEventListener('input', updatePasswordMeter);
passwordInput.addEventListener('change', updatePasswordMeter);
passwordInput.addEventListener('focus', updatePasswordMeter);
['username', 'email'].forEach(id => document.getElementById(id).addEventListener('input', updatePasswordMeter));

window.addEventListener('load', () => {

    updatePasswordMeter();

    setTimeout(updatePasswordMeter, 500);
    setTimeout(updatePasswordMeter, 1500);

});

// Same rules as the server (check_password in includes/routes/auth.php). Returns '' when OK.
function passwordProblem(p, username, email) {
    if (p.length < 8) return 'Password must be at least 8 characters';
    if (p.length > 72) return 'Password must be at most 72 characters';
    if (/\s/.test(p)) return 'Password cannot contain spaces';
    if (!/[a-z]/.test(p) || !/[A-Z]/.test(p)) return 'Password needs both uppercase and lowercase letters';
    if (!/\d/.test(p)) return 'Password needs at least one number';
    if (!/[^A-Za-z0-9]/.test(p)) return 'Password needs at least one symbol (! @ # $ %)';
    if (/(.)\1{3,}/.test(p)) return 'Password cannot repeat a character 4+ times in a row';
    const low = p.toLowerCase();
    const parts = [(username || '').trim().toLowerCase(), ((email || '').split('@')[0] || '').trim().toLowerCase()];
    for (const part of parts) {
        if (part.length >= 4 && low.includes(part)) return 'Password cannot contain your username or email name';
    }
    return '';
}

/* NAMES: letters only (no numbers), a real minimum, not just spaces or symbols */

function nameProblem(label, value, required, minLetters) {
    if (!value) return required ? label + ' is required' : '';
    if (/\d/.test(value)) return label + ' cannot contain numbers';
    if (!/^\p{L}[\p{L}\p{M}'\u2019.\- ]*$/u.test(value)) {
        return label + " can only use letters, spaces, apostrophes ('), hyphens (-) and periods, and must start with a letter";
    }
    const letters = (value.match(/\p{L}/gu) || []).length;
    if (letters < minLetters) return label + ' must have at least ' + minLetters + (minLetters === 1 ? ' letter' : ' letters');
    if (/['\u2019.\-]{2,}/.test(value)) return label + ' has repeated punctuation';
    if (/(\p{L})\1{3,}/iu.test(value)) return label + ' does not look like a real name';
    return '';
}

/* VALIDATION */

const validationFields = [
    'firstName',
    'middleName',
    'lastName',
    'suffix',
    'email',
    'username',
    'password',
    'confirmPassword',
    'contactNumber',
    'street',
    'barangay',
    'city',
    'province',
    'zipCode'
];

function showValidationError(fieldId, message, force) {

    const button = document.getElementById(fieldId + 'Error');
    const input = document.getElementById(fieldId);

    if (!button || !input) return;

    button.title = message;
    button.setAttribute('aria-label', message || 'No error');

    // The reason is written under the field, so nobody has to hover the red x
    const row = input.closest('.form-row, .address-row');
    let note = row ? row.querySelector('.field-error') : null;

    if (row && !note) {
        note = document.createElement('div');
        note.className = 'field-error';
        note.id = fieldId + 'Reason';
        note.setAttribute('role', 'alert');
        row.appendChild(note);
    }

    if (message && (formSubmitted || force)) {

        button.hidden = false;
        button.classList.add('active');

        input.classList.add('invalid-input');
        input.setAttribute('aria-invalid', 'true');

        if (note) { note.className = 'field-error'; note.textContent = message; note.hidden = false; }

    } else {

        button.hidden = true;
        button.classList.remove('active');

        input.classList.remove('invalid-input');
        input.removeAttribute('aria-invalid');

        if (note) { note.textContent = ''; note.hidden = true; }

    }
}

// Tells the person which field is blocking them and why
function blockedMessage() {
    const bad = registrationForm.querySelector('.invalid-input');
    const note = bad && bad.closest('.form-row, .address-row') && bad.closest('.form-row, .address-row').querySelector('.field-error');
    const label = bad && bad.closest('.form-row, .address-row') && bad.closest('.form-row, .address-row').querySelector('label');
    if (note && note.textContent) {
        return "Can't continue - " + (label ? label.textContent.trim() + ': ' : '') + note.textContent + '.';
    }
    return 'Please complete all required fields correctly.';
}

function validateField(fieldId) {

    const input = document.getElementById(fieldId);

    const value = input.value.trim();

    let message = '';

    switch (fieldId) {

        case 'firstName':

            message = nameProblem('First name', value, true, 2);

            break;

        case 'middleName':

            message = nameProblem('Middle name', value, false, 1);

            break;

        case 'lastName':

            message = nameProblem('Last name', value, true, 2);

            break;

        case 'suffix':

            if (value && !/^(jr|sr|ii|iii|iv|v|vi|vii|viii|ix|x)\.?$/i.test(value)) {
                message = 'Suffix must be like Jr., Sr., II, III or IV';
            }

            break;

        case 'email':

            if (takenValues.email.has(value.toLowerCase())) {
                message = 'That email is already registered. Try logging in instead';
            } else if (!/^(?!\.)(?!.*\.\.)[A-Za-z0-9._%+-]{1,64}(?<!\.)@([A-Za-z0-9]([A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,24}$/.test(value)) {
                message = 'Enter a valid email address (e.g. name@gmail.com)';
            }

            break;

        case 'username':

            if (!value) {
                message = 'Username is required';
            } else if (value.length < 4 || value.length > 20) {
                message = 'Username must be 4-20 characters (now ' + value.length + ')';
            } else if (!/^[a-z0-9._]+$/i.test(value)) {
                message = 'Username can only use letters, numbers, . and _ (no spaces or other symbols)';
            } else if (!/^[a-z]/i.test(value)) {
                message = 'Username must start with a letter';
            } else if (!/[a-z0-9]$/i.test(value)) {
                message = 'Username must end with a letter or a number';
            } else if (/[._]{2}/.test(value)) {
                message = 'Username cannot have two dots or underscores in a row';
            } else if (takenValues.username.has(value.toLowerCase())) {
                message = 'That username is already taken. Please choose another one';
            }

            break;

        case 'password':

            if (!input.value) {

                message = 'Password is required';

            } else {

                message = passwordProblem(input.value, document.getElementById('username').value, document.getElementById('email').value);

            }

            break;

        case 'confirmPassword':

            if (!input.value ||
                input.value !== passwordInput.value) {

                message = 'Passwords do not match';

            }

            break;

        case 'contactNumber':

            if (!/^09\d{9}$/.test(value)) {

                message = 'Contact number must contain 11 digits and start with 09';

            }

            break;

        case 'street':

            if (!value) {
                message = 'House no. / street is required';
            }

            break;

        case 'barangay':

            if (!value) {
                message = 'Barangay is required';
            }

            break;

        case 'city':

            if (!value) {
                message = 'City or municipality is required';
            }

            break;

        case 'province':

            if (!value) {
                message = 'Province is required';
            }

            break;

        case 'zipCode':

            if (!/^\d{4}$/.test(value)) {
                message = 'ZIP code must be 4 digits';
            }

            break;
    }

    showValidationError(fieldId, message);

    return message === '';
}

function validateForm() {

    let valid = true;

    validationFields.forEach(fieldId => {

        if (!validateField(fieldId)) {
            valid = false;
        }

    });

    return valid;
}

function bindFieldValidation(fieldId) {

    const input = document.getElementById(fieldId);

    const handler = () => {

        if (formSubmitted) {

            validateField(fieldId);

            if (fieldId === 'password') {
                validateField('confirmPassword');
            }

        }

    };

    input.addEventListener('input', handler);
    input.addEventListener('change', handler);

}

validationFields.forEach(bindFieldValidation);

/* ---------- NO DUPLICATES: ask the server if the username / email is free ---------- */

const takenValues = { username: new Set(), email: new Set() };
const availabilityCache = {};

// true = free, false = already used, null = could not check (the server still checks when you register)
async function isAvailable(kind, value) {
    const v = value.trim().toLowerCase();
    if (!v) return null;
    const key = kind + ':' + v;
    if (key in availabilityCache) return availabilityCache[key];
    try {
        const r = await fetch('./api/auth/check-availability?' + kind + '=' + encodeURIComponent(v));
        if (!r.ok) return null;
        const data = await r.json();
        const free = !!(data[kind] && data[kind].available);
        availabilityCache[key] = free;
        if (!free) takenValues[kind].add(v);
        return free;
    } catch (e) {
        return null;
    }
}

function setFieldNote(fieldId, text, ok) {
    const input = document.getElementById(fieldId);
    const row = input && input.closest('.form-row, .address-row');
    const note = row && row.querySelector('.field-error');
    if (!note) return;
    note.className = 'field-error' + (ok ? ' ok' : '');
    note.textContent = text;
    note.hidden = !text;
}

// Runs while typing (after a short pause) and when leaving the field
function liveAvailability(fieldId) {
    const input = document.getElementById(fieldId);
    let timer = null;

    const takenMsg = fieldId === 'username'
        ? 'That username is already taken. Please choose another one'
        : 'That email is already registered. Try logging in instead';

    const run = async () => {
        const value = input.value.trim();
        if (!value) return;

        // validateField only shows its message after the first NEXT / REGISTER click
        const formatOk = validateField(fieldId);
        if (!formatOk) {
            if (takenValues[fieldId].has(value.toLowerCase())) showValidationError(fieldId, takenMsg, true);
            return;
        }

        setFieldNote(fieldId, 'Checking...', true);
        const free = await isAvailable(fieldId, value);
        if (input.value.trim() !== value) return;   // typed something else meanwhile

        if (free === false) {
            showValidationError(fieldId, takenMsg, true);
        } else if (free === true) {
            showValidationError(fieldId, '');
            setFieldNote(fieldId, fieldId === 'username' ? 'Username is available' : '', true);
        } else {
            setFieldNote(fieldId, '', false);
        }
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        if (!formSubmitted) showValidationError(fieldId, '');
        setFieldNote(fieldId, '', false);
        timer = setTimeout(run, 450);
    });
    input.addEventListener('blur', () => { clearTimeout(timer); run(); });
}


// Names: tell the person right away (when leaving the box), not only on NEXT
['firstName', 'middleName', 'lastName', 'suffix'].forEach(id => {
    const el = document.getElementById(id);
    el.addEventListener('blur', () => {
        if (!el.value.trim()) return;
        const saved = formSubmitted;
        formSubmitted = true;
        validateField(id);
        formSubmitted = saved;
    });
    el.addEventListener('input', () => { if (!formSubmitted) showValidationError(id, ''); });
});

liveAvailability('username');
liveAvailability('email');


/* LINKED ADDRESS DROPDOWNS: Province -> City / Municipality -> Barangay
   Data: official Philippine Standard Geographic Code (PSGC) API. If it can't be reached,
   the affected dropdowns turn into normal text boxes so registration still works. */

const PSGC_API = 'https://psgc.gitlab.io/api';
const NCR_CODE = '130000000';
const psgcCache = {};

const addrSel = {
    province: document.getElementById('province'),
    city: document.getElementById('city'),
    barangay: document.getElementById('barangay')
};

const addrPlaceholders = {
    province: ['Select province', 'Enter your province'],
    city: ['Select city / municipality', 'Enter your city or municipality'],
    barangay: ['Select barangay', 'Enter your barangay']
};

async function psgcGet(path) {

    if (psgcCache[path]) return psgcCache[path];

    const res = await fetch(PSGC_API + path);
    if (!res.ok) throw new Error('PSGC ' + res.status);

    const data = await res.json();
    if (!Array.isArray(data) || !data.length) throw new Error('PSGC empty');

    psgcCache[path] = data;
    return data;
}

function lockSelect(id, text) {
    const sel = addrSel[id];
    if (!sel || sel.tagName !== 'SELECT') return;
    sel.innerHTML = '';
    sel.add(new Option(text, ''));
    sel.value = '';
    sel.disabled = true;
}

function fillSelect(id, items) {
    const sel = addrSel[id];
    sel.innerHTML = '';
    sel.add(new Option(addrPlaceholders[id][0], ''));
    items
        .slice()
        .sort((x, y) => x.name.localeCompare(y.name))
        .forEach(item => {
            const opt = new Option(item.name, item.name);
            opt.dataset.code = item.code;
            sel.add(opt);
        });
    sel.disabled = false;
}

function selectedCode(id) {
    const sel = addrSel[id];
    const opt = sel && sel.selectedOptions ? sel.selectedOptions[0] : null;
    return opt ? (opt.dataset.code || '') : '';
}

/* API unreachable: turn this dropdown (and the ones after it) into text boxes */
function useManualEntry(fromId) {

    const order = ['province', 'city', 'barangay'];

    order.slice(order.indexOf(fromId)).forEach(id => {

        const old = document.getElementById(id);
        if (!old || old.tagName !== 'SELECT') return;

        const input = document.createElement('input');
        input.type = 'text';
        input.id = id;
        input.name = id;
        input.required = true;
        input.placeholder = addrPlaceholders[id][1];
        if (id === 'province') input.autocomplete = 'address-level1';
        if (id === 'city') input.autocomplete = 'address-level2';

        old.replaceWith(input);
        addrSel[id] = input;
        bindFieldValidation(id);
    });
}

async function loadProvinces() {

    try {
        const provinces = await psgcGet('/provinces.json');
        // Metro Manila has no provinces in PSGC (it is made of districts), so list it as its own entry
        const list = provinces.map(p => ({ code: p.code, name: p.name }));
        list.push({ code: NCR_CODE, name: 'Metro Manila (NCR)' });
        fillSelect('province', list);
    } catch (e) {
        useManualEntry('province');
    }
}

async function loadCities() {

    const code = selectedCode('province');
    lockSelect('city', 'Loading cities / municipalities...');
    lockSelect('barangay', 'Select city / municipality first');

    try {
        const path = code === NCR_CODE
            ? '/regions/' + NCR_CODE + '/cities-municipalities.json'
            : '/provinces/' + code + '/cities-municipalities.json';
        fillSelect('city', await psgcGet(path));
    } catch (e) {
        useManualEntry('city');
    }
}

async function loadBarangays() {

    const code = selectedCode('city');
    lockSelect('barangay', 'Loading barangays...');

    try {
        fillSelect('barangay', await psgcGet('/cities-municipalities/' + code + '/barangays.json'));
    } catch (e) {
        useManualEntry('barangay');
    }
}

addrSel.province.addEventListener('change', () => {

    if (addrSel.province.tagName !== 'SELECT') return;

    if (!addrSel.province.value) {
        lockSelect('city', 'Select province first');
        lockSelect('barangay', 'Select city / municipality first');
        return;
    }

    loadCities();
});

addrSel.city.addEventListener('change', () => {

    if (addrSel.city.tagName !== 'SELECT') return;

    if (!addrSel.city.value) {
        lockSelect('barangay', 'Select city / municipality first');
        return;
    }

    loadBarangays();
});

/* after the form is reset (successful registration) go back to the first step of the chain */
registrationForm.addEventListener('reset', () => {
    setTimeout(() => {
        if (addrSel.province.tagName === 'SELECT') {
            addrSel.province.value = '';
            lockSelect('city', 'Select province first');
            lockSelect('barangay', 'Select city / municipality first');
        }
    }, 0);
});

loadProvinces();

/* CONTACT NUMBER */

contactNumberInput.addEventListener('input', () => {

    contactNumberInput.value = contactNumberInput.value
        .replace(/[^0-9]/g, '')
        .slice(0, 11);

});

/* ZIP CODE */

document.getElementById('zipCode').addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);
});

/* FULL NAME */

function combineFullName() {

    const first = document.getElementById('firstName').value.trim();
    const middle = document.getElementById('middleName').value.trim();
    const last = document.getElementById('lastName').value.trim();
    const suffix = document.getElementById('suffix').value.trim();

    return [first, middle, last, suffix]
        .filter(Boolean)
        .join(' ');

}

/* REGISTRATION */

registrationForm.noValidate = true;

/* TWO-PAGE FLOW */

const page1Fields = ['firstName', 'middleName', 'lastName', 'suffix', 'email', 'username', 'password', 'confirmPassword'];
const page2Fields = ['contactNumber', 'street', 'barangay', 'city', 'province', 'zipCode'];
let currentPage = 1;

function showPage(n) {

    currentPage = n;

    document.getElementById('regPage1').hidden = n !== 1;
    document.getElementById('regPage2').hidden = n !== 2;
    document.getElementById('page1Actions').hidden = n !== 1;
    document.getElementById('page2Actions').hidden = n !== 2;


    registerStatus.textContent = '';

    const first = document.getElementById(n === 1 ? 'firstName' : 'contactNumber');
    if (first) first.focus();
}

async function goToPage2() {

    formSubmitted = true;

    let ok = true;
    page1Fields.forEach(id => { if (!validateField(id)) ok = false; });

    if (!ok) {
        registerStatus.textContent = blockedMessage();
        const bad = registrationForm.querySelector('#regPage1 .invalid-input');
        if (bad) bad.focus();
        return;
    }

    // Not allowed to continue with a username / email that already has an account
    const nextBtn = document.getElementById('stepNextBtn');
    nextBtn.disabled = true;
    const [uFree, eFree] = [await isAvailable('username', document.getElementById('username').value),
                            await isAvailable('email', document.getElementById('email').value)];
    nextBtn.disabled = false;
    if (uFree === false || eFree === false) {
        validateField('username'); validateField('email');
        registerStatus.textContent = blockedMessage();
        const bad = registrationForm.querySelector('#regPage1 .invalid-input');
        if (bad) bad.focus();
        return;
    }

    // Page 2 starts clean: errors only show after the person tries to register
    formSubmitted = false;
    page2Fields.forEach(id => showValidationError(id, ''));
    showPage(2);
}

document.getElementById('stepNextBtn').addEventListener('click', goToPage2);
document.getElementById('stepBackBtn').addEventListener('click', () => showPage(1));

registrationForm.addEventListener('submit', async (event) => {

    event.preventDefault();

    // Enter key on page 1 = NEXT
    if (currentPage === 1) {
        goToPage2();
        return;
    }

    formSubmitted = true;

    if (!validateForm()) {

        if (page1Fields.some(id => !validateField(id))) {
            showPage(1);
        }

        registerStatus.textContent = blockedMessage();

        const invalidInput = registrationForm.querySelector('.invalid-input');

        if (invalidInput) {
            invalidInput.focus();
        }

        return;
    }

    const payload = {

        firstName: document.getElementById('firstName').value.trim(),

        middleName: document.getElementById('middleName').value.trim(),

        lastName: document.getElementById('lastName').value.trim(),

        suffix: document.getElementById('suffix').value.trim(),

        email: document.getElementById('email').value.trim(),

        username: document.getElementById('username').value.trim().toLowerCase(),

        password: passwordInput.value,

        confirmPassword: confirmPasswordInput.value,

        contactNo: contactNumberInput.value.trim(),

        address: [
            document.getElementById('street').value.trim(),
            'Brgy. ' + document.getElementById('barangay').value.trim().replace(/^brgy\.?\s*/i, ''),
            document.getElementById('city').value.trim(),
            document.getElementById('province').value.trim()
        ].join(', '),

        zipCode: document.getElementById('zipCode').value.trim(),

        fullName: combineFullName()

    };

    registerStatus.textContent = 'Registering...';

    registerButton.disabled = true;

    try {

        const response = await fetch('./api/auth/register', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json'
            },

            body: JSON.stringify(payload)

        });

        if (!response.ok) {

            const errorText = await response.text();

            // Username / email problems are on page 1: take the person back there
            if (/username|email/i.test(errorText)) {
                showPage(1);
                if (/username is already taken/i.test(errorText)) {
                    takenValues.username.add(document.getElementById('username').value.trim().toLowerCase());
                    formSubmitted = true; validateField('username');
                } else if (/email is already registered/i.test(errorText)) {
                    takenValues.email.add(document.getElementById('email').value.trim().toLowerCase());
                    formSubmitted = true; validateField('email');
                }
            }

            registerStatus.textContent =
                'Registration failed: ' + errorText;

            return;

        }

        registrationForm.reset();

        formSubmitted = false;

        showPage(1);

        validationFields.forEach(fieldId => {
            showValidationError(fieldId, '');
        });

        setPasswordStrength('');

        registerStatus.textContent = '';

        showSuccessPopup();

    } catch (error) {

        registerStatus.textContent =
            'Registration failed: ' + error.message;

    } finally {

        registerButton.disabled = false;

    }

});

/* SUCCESS POPUP */

function goToLogin() {
    window.location.href = './index.php?modal=login';
}

function showSuccessPopup() {

    const popup = document.getElementById('successPopup');

    popup.hidden = false;
    popup.classList.add('visible');

    document.getElementById('successLoginBtn').focus();
    document.getElementById('successLoginBtn').addEventListener('click', goToLogin);
    document.getElementById('successClose').addEventListener('click', goToLogin);
    popup.addEventListener('click', e => { if (e.target === popup) goToLogin(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') goToLogin(); });

    // leaves on its own if nobody clicks
    setTimeout(goToLogin, 6000);

}

</script>

<script src="./js/back-button.js" data-target=".frame10" data-fallback="./login.php"></script>
</body>
</html>