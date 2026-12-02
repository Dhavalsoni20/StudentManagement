/**
 * Client-side JavaScript Validation for Student Registration Form
 * Rules:
 * - Full Name: required, minimum 3 characters
 * - Email: required, valid email format
 * - Password: required, minimum 6 characters
 * - Mobile Number: required, exactly 10 digits
 * - Gender: required radio selection
 * - Course: required dropdown selection
 */

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('studentRegisterForm');
    if (!form) return;

    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const mobileInput = document.getElementById('mobile');
    const genderRadios = document.querySelectorAll('input[name="gender"]');
    const genderGroup = document.getElementById('genderGroup');
    const genderFeedback = document.getElementById('genderFeedback');
    const courseSelect = document.getElementById('course');
    const clientAlertBox = document.getElementById('clientValidationAlert');
    const resetBtn = document.getElementById('resetBtn');

    function setFieldState(input, isValid, message = '') {
        const feedbackEl = input.parentElement.querySelector('.invalid-feedback')
            || input.closest('.mb-3, .col-md-6')?.querySelector('.invalid-feedback');

        input.classList.remove('is-valid', 'is-invalid');
        input.classList.add(isValid ? 'is-valid' : 'is-invalid');

        if (feedbackEl && !isValid && message) {
            feedbackEl.textContent = message;
        }
        return isValid;
    }

    function validateName() {
        const value = nameInput.value.trim();
        if (value === '') {
            return setFieldState(nameInput, false, 'Full Name must not be empty.');
        }
        if (value.length < 3) {
            return setFieldState(nameInput, false, 'Full Name must be at least 3 characters.');
        }
        return setFieldState(nameInput, true);
    }

    function validateEmail() {
        const value = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (value === '') {
            return setFieldState(emailInput, false, 'Email address is required.');
        }
        if (!emailRegex.test(value)) {
            return setFieldState(emailInput, false, 'Please enter a valid email address.');
        }
        return setFieldState(emailInput, true);
    }

    function validatePassword() {
        const value = passwordInput.value;
        if (value.length < 6) {
            return setFieldState(passwordInput, false, 'Password must be at least 6 characters.');
        }
        return setFieldState(passwordInput, true);
    }

    function validateMobile() {
        const value = mobileInput.value.trim();
        const mobileRegex = /^\d{10}$/;
        if (!mobileRegex.test(value)) {
            return setFieldState(mobileInput, false, 'Mobile number must be exactly 10 digits.');
        }
        return setFieldState(mobileInput, true);
    }

    function validateGender() {
        const selected = Array.from(genderRadios).some((radio) => radio.checked);
        genderGroup.classList.remove('is-valid-group', 'is-invalid-group');

        if (!selected) {
            genderGroup.classList.add('is-invalid-group');
            genderFeedback.style.display = 'block';
            return false;
        }
        genderGroup.classList.add('is-valid-group');
        genderFeedback.style.display = 'none';
        return true;
    }

    function validateCourse() {
        if (courseSelect.value.trim() === '') {
            return setFieldState(courseSelect, false, 'Please select a course.');
        }
        return setFieldState(courseSelect, true);
    }

    function showClientAlert(type, message) {
        if (!clientAlertBox) return;
        clientAlertBox.className = `alert alert-${type} d-flex align-items-center gap-2`;
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        clientAlertBox.innerHTML = `<i class="bi ${icon}"></i><div>${message}</div>`;
        clientAlertBox.classList.remove('d-none');
    }

    function clearClientAlert() {
        if (!clientAlertBox) return;
        clientAlertBox.classList.add('d-none');
        clientAlertBox.innerHTML = '';
    }

    // Live validation listeners
    nameInput.addEventListener('input', validateName);
    emailInput.addEventListener('input', validateEmail);
    passwordInput.addEventListener('input', validatePassword);
    mobileInput.addEventListener('input', () => {
        // Restrict non-digit characters while typing for cleaner UX
        mobileInput.value = mobileInput.value.replace(/\D/g, '').slice(0, 10);
        validateMobile();
    });
    genderRadios.forEach((radio) => radio.addEventListener('change', validateGender));
    courseSelect.addEventListener('change', validateCourse);

    // Form submit validation
    form.addEventListener('submit', (event) => {
        const checks = [
            validateName(),
            validateEmail(),
            validatePassword(),
            validateMobile(),
            validateGender(),
            validateCourse()
        ];

        const allValid = checks.every(Boolean);
        if (!allValid) {
            event.preventDefault();
            showClientAlert('danger', 'Please fix the highlighted errors before submitting the form.');
            const firstInvalid = form.querySelector('.is-invalid, .is-invalid-group');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            showClientAlert('success', 'Validation passed! Submitting student registration...');
        }
    });

    // Reset button clears validation styling and alerts
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            form.querySelectorAll('.is-valid, .is-invalid').forEach((el) => {
                el.classList.remove('is-valid', 'is-invalid');
            });
            genderGroup.classList.remove('is-valid-group', 'is-invalid-group');
            genderFeedback.style.display = 'none';
            clearClientAlert();
        });
    }
});
