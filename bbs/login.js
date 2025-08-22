// bot/bbs/login.js
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const togglePassword = document.querySelector('.toggle-password');
    const passwordInput = document.getElementById('password');
    const eyeIcon = togglePassword.querySelector('i');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('bi-eye-fill');
        eyeIcon.classList.toggle('bi-eye-slash-fill');
    });

    // Form validation and submission
    const loginForm = document.getElementById('loginForm');
    const submitButton = loginForm.querySelector('button[type="submit"]');
    const spinner = submitButton.querySelector('.spinner-border');

    loginForm.addEventListener('submit', function(event) {
        if (!loginForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            loginForm.classList.add('was-validated');
            return;
        }

        // Show loading spinner
        submitButton.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Real-time validation feedback
    const inputs = loginForm.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (input.checkValidity()) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }
        });
    });

    // Remember me tooltip
    const rememberCheckbox = document.getElementById('remember');
    rememberCheckbox.setAttribute('data-bs-toggle', 'tooltip');
    rememberCheckbox.setAttribute('data-bs-placement', 'right');
    rememberCheckbox.setAttribute('title', 'Keep me logged in for 30 days on this device.');
    new bootstrap.Tooltip(rememberCheckbox);

    // Social login buttons (mock functionality)
    const socialButtons = document.querySelectorAll('.btn-social');
    socialButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            alert('Social login feature is coming soon!');
        });
    });

    // Keyboard accessibility enhancements
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Enter' && document.activeElement.tagName !== 'BUTTON') {
            loginForm.dispatchEvent(new Event('submit'));
        }
    });

    // Focus on username input
    document.getElementById('username').focus();

    // Fade in animation for form elements
    const formElements = loginForm.querySelectorAll('.form-group');
    formElements.forEach((el, index) => {
        el.style.opacity = 0;
        el.style.transform = 'translateY(20px)';
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            el.style.opacity = 1;
            el.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Error alert auto-dismiss after 5 seconds if present
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    }

    // Prevent multiple submissions
    let isSubmitting = false;
    loginForm.addEventListener('submit', function(event) {
        if (isSubmitting) {
            event.preventDefault();
            return;
        }
        isSubmitting = true;
        setTimeout(() => { isSubmitting = false; }, 2000);
    });

    // Browser compatibility check
    if (!('randomUUID' in crypto)) {
        console.warn('Your browser may not support all features. Please update to the latest version.');
    }

    // Add custom validation for username (e.g., no special chars)
    const usernameInput = document.getElementById('username');
    usernameInput.addEventListener('input', function() {
        const regex = /^[a-zA-Z0-9_-]+$/;
        if (!regex.test(usernameInput.value)) {
            usernameInput.setCustomValidity('Username can only contain letters, numbers, underscores, and hyphens.');
        } else {
            usernameInput.setCustomValidity('');
        }
    });

    // Password strength indicator
    const passwordStrength = document.createElement('div');
    passwordStrength.classList.add('small', 'text-muted', 'mt-1');
    passwordStrength.id = 'passwordStrength';
    passwordInput.parentNode.insertBefore(passwordStrength, passwordInput.nextSibling);

    passwordInput.addEventListener('input', function() {
        const value = passwordInput.value;
        let strength = 0;
        if (value.length > 8) strength++;
        if (/[A-Z]/.test(value)) strength++;
        if (/[a-z]/.test(value)) strength++;
        if (/[0-9]/.test(value)) strength++;
        if (/[^A-Za-z0-9]/.test(value)) strength++;

        let message = '';
        let color = '';
        switch (strength) {
            case 0:
            case 1:
                message = 'Very Weak';
                color = 'text-danger';
                break;
            case 2:
                message = 'Weak';
                color = 'text-warning';
                break;
            case 3:
                message = 'Medium';
                color = 'text-info';
                break;
            case 4:
                message = 'Strong';
                color = 'text-success';
                break;
            case 5:
                message = 'Very Strong';
                color = 'text-success';
                break;
        }
    passwordStrength.textContent = value ? `Password Strength: ${message}` : '';
        passwordStrength.className = `small mt-1 ${color}`;
    });
});