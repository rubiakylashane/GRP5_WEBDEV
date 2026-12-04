<?php require_once __DIR__.'/../includes/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="./images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | Uky Uky</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/Registrationglobal.css">
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/REGISTRATION.css">

    <script defer src="./js/password-visibility.js"></script>
    <style>
        /* each page keeps the same 20px row spacing the form-body had originally */
        #registrationForm .reg-page { display: flex; flex-direction: column; gap: 20px; }
        #registrationForm .reg-page[hidden] { display: none !important; }
        #registrationForm .next-container[hidden] { display: none !important; }
        #registrationForm .next-container.two-btn { justify-content: space-between; }
        #registrationForm .btn-back-step { min-width: 130px; height: 45px; padding: 0 20px; border: 1px solid #222; background: #fff; color: #222; cursor: pointer; font-family: 'Inter', sans-serif !important; font-size: 16px !important; font-weight: 600; transition: 0.2s ease; }
        #registrationForm .btn-back-step:hover { background: #222; color: #fff; }
        #registrationForm select.invalid-input { border-color: #ef4444 !important; }
        #registrationForm .form-row select:focus { border-color: #fbce60; }
        #registrationForm .form-row select:disabled { background: #f3f3f3; color: #888; cursor: not-allowed; }
        .success-popup { background: rgba(0,0,0,.55) !important; padding: 16px; }
        .success-popup .success-popup-content { position: relative; width: 100%; max-width: 400px; padding: 40px 30px 30px; border-radius: 8px; box-shadow: 0 16px 40px rgba(0,0,0,.3); }
        .success-popup-close { position: absolute; top: 10px; right: 12px; width: 34px; height: 34px; border: 0; background: none; font-size: 28px; line-height: 32px; color: #444; cursor: pointer; border-radius: 50%; padding: 0; }
        .success-popup-close:hover { background: #f2f2f2; color: #000; }
        .success-popup-icon { width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 50%; background: #fbce60; display: flex; align-items: center; justify-content: center; }
        .success-popup .success-popup-content h3 { margin: 0 0 10px; font-size: 22px; font-weight: 700; }
        .success-popup .success-popup-content p { margin: 0 0 22px; }
        .success-popup-btn { display: block; width: 100%; padding: 12px; background: #fbce60; border: 0; border-radius: 4px; font-size: 14px; font-weight: 700; letter-spacing: .02em; color: #000; cursor: pointer; transition: background-color .2s; }
        .success-popup-btn:hover { background: #f5c34f; }
    </style>
</head>

<body>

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
                    Enter a password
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

        <div class="success-popup-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="34" height="34"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="#000" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>

        <h3 id="successTitle">Registration Successful</h3>

        <p>Your account was created and your address was saved. You can now log in and start shopping.</p>

        <button type="button" class="success-popup-btn" id="successLoginBtn">Go to log in</button>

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

function getPasswordStrength(password) {

    if (!password) {
        return {
            label: 'Enter a password',
            width: '0%',
            color: '#d1d5db'
        };
    }

    let score = 0;

    if (password.length >= 8) score++;
    if (password.length >= 10) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;

    if (password.length < 8) {
        return {
            label: 'Weak password',
            width: '30%',
            color: '#ef4444'
        };
    }

    if (score >= 5) {
        return {
            label: 'Strong password',
            width: '100%',
            color: '#22c55e'
        };
    }

    if (score >= 3) {
        return {
            label: 'Medium password',
            width: '65%',
            color: '#f59e0b'
        };
    }

    return {
        label: 'Weak password',
        width: '30%',
        color: '#ef4444'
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

function isPasswordAcceptable(password) {

    const strength = getPasswordStrength(password);

    return strength.label === 'Medium password' ||
           strength.label === 'Strong password';
}

/* VALIDATION */

const validationFields = [
    'firstName',
    'lastName',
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

function showValidationError(fieldId, message) {

    const button = document.getElementById(fieldId + 'Error');
    const input = document.getElementById(fieldId);

    if (!button || !input) return;

    button.title = message;
    button.setAttribute('aria-label', message || 'No error');

    if (message && formSubmitted) {

        button.hidden = false;
        button.classList.add('active');

        input.classList.add('invalid-input');
        input.setAttribute('aria-invalid', 'true');

    } else {

        button.hidden = true;
        button.classList.remove('active');

        input.classList.remove('invalid-input');
        input.removeAttribute('aria-invalid');

    }
}

function validateField(fieldId) {

    const input = document.getElementById(fieldId);

    const value = input.value.trim();

    let message = '';

    switch (fieldId) {

        case 'firstName':

            if (!value) {
                message = 'First name is required';
            }

            break;

        case 'lastName':

            if (!value) {
                message = 'Last name is required';
            }

            break;

        case 'email':

            if (!/^(?!\.)(?!.*\.\.)[A-Za-z0-9._%+-]{1,64}(?<!\.)@([A-Za-z0-9]([A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,24}$/.test(value)) {
                message = 'Enter a valid email address (e.g. name@gmail.com)';
            }

            break;

        case 'username':

            if (!/^[a-z][a-z0-9._]{2,18}[a-z0-9]$/i.test(value) || /[._]{2}/.test(value)) {
                message = 'Username: 4-20 characters, starts with a letter, ends with a letter or number; letters, numbers, . and _ only (no two in a row)';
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

const page1Fields = ['firstName', 'lastName', 'email', 'username', 'password', 'confirmPassword'];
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

function goToPage2() {

    formSubmitted = true;

    let ok = true;
    page1Fields.forEach(id => { if (!validateField(id)) ok = false; });

    if (!ok) {
        registerStatus.textContent = 'Please complete all required fields correctly.';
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

        registerStatus.textContent =
            'Please complete all required fields correctly.';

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

<script src="./js/back-button.js" data-target=".frame10" data-offset="22px 0 -6px 28px" data-fallback="./login.php"></script>
</body>
</html>