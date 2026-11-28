<?php require_once __DIR__.'/../includes/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/Registrationglobal.css">
    <link rel="stylesheet" href="./css/ui-consistency.css">
    <link rel="stylesheet" href="./css/REGISTRATION.css">

    <script defer src="./js/password-visibility.js"></script>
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

            <!-- PASSWORD -->

            <div class="form-row">
                <label for="password">Password</label>

                <div class="input-with-icon has-eye">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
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

            <!-- ADDRESS -->

            <div class="form-row address-row">
                <label for="address">Address</label>

                <div class="input-with-icon">
                    <input
                        type="text"
                        id="address"
                        name="address"
                        placeholder="Enter your complete address"
                        autocomplete="street-address"
                        required
                    >
                    <button type="button" class="validation-icon" id="addressError" hidden></button>
                </div>
            </div>

            <!-- REGISTRATION STATUS -->

            <div id="registerStatus" role="status"></div>

            <!-- LOGIN LINK -->

            <div class="signup-prompt">
                Already have an account?
                <a href="./index.php?modal=login">Log in</a>
            </div>

            <!-- REGISTER BUTTON -->

            <div class="next-container">
                <button
                    type="submit"
                    class="frame-2367variant12"
                    id="nextBtn"
                >
                    REGISTER
                </button>
            </div>

        </div>

    </section>

</form>

<!-- SUCCESS POPUP -->

<div id="successPopup" class="success-popup" hidden>

    <div class="success-popup-content">

        <h3>Registration Successful</h3>

        <p>Your account was created. Redirecting to login...</p>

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
    'password',
    'confirmPassword',
    'contactNumber',
    'address'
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

            if (!/^\S+@\S+\.\S+$/.test(value)) {
                message = 'Enter a valid email address';
            }

            break;

        case 'password':

            if (!input.value) {

                message = 'Password is required';

            } else if (!isPasswordAcceptable(input.value)) {

                message = 'Password must be medium or strong';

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

        case 'address':

            if (!value) {
                message = 'Address is required';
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

validationFields.forEach(fieldId => {

    const input = document.getElementById(fieldId);

    input.addEventListener('input', () => {

        if (formSubmitted) {

            validateField(fieldId);

            if (fieldId === 'password') {
                validateField('confirmPassword');
            }

        }

    });

});

/* CONTACT NUMBER */

contactNumberInput.addEventListener('input', () => {

    contactNumberInput.value = contactNumberInput.value
        .replace(/[^0-9]/g, '')
        .slice(0, 11);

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

registrationForm.addEventListener('submit', async (event) => {

    event.preventDefault();

    formSubmitted = true;

    if (!validateForm()) {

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

        password: passwordInput.value,

        confirmPassword: confirmPasswordInput.value,

        contactNo: contactNumberInput.value.trim(),

        address: document.getElementById('address').value.trim(),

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

            registerStatus.textContent =
                'Registration failed: ' + errorText;

            return;

        }

        registrationForm.reset();

        formSubmitted = false;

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

function showSuccessPopup() {

    const popup = document.getElementById('successPopup');

    popup.hidden = false;
    popup.classList.add('visible');

    setTimeout(() => {

        window.location.href = './index.php?modal=login';

    }, 2000);

}

</script>

</body>
</html>