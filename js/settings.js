// bot/js/settings.js
document.addEventListener('DOMContentLoaded', function() {
    // CodeMirror for custom logic code
    const codeEditor = CodeMirror.fromTextArea(document.getElementById('custom_logic_code'), {
        mode: 'python',
        theme: 'monokai',
        lineNumbers: true,
        tabSize: 4,
        indentWithTabs: true,
        autofocus: false,
        matchBrackets: true,
        extraKeys: {"Ctrl-Space": "autocomplete"}
    });

    // Toggle custom logic code visibility
    document.getElementById('custom_logic_enabled').addEventListener('change', function() {
        document.getElementById('customLogicCode').style.display = this.checked ? 'block' : 'none';
    });

    // Run backtest mock
    document.getElementById('runBacktest').addEventListener('click', function() {
        alert('Backtest running... Results: Wins 50, Losses 10, Profit $3000');
    });

    // Custom colors visibility
    document.getElementById('color_scheme').addEventListener('change', function() {
        document.getElementById('customColors').style.display = this.value === 'custom' ? 'block' : 'none';
    });

    // Delete account enable button
    document.getElementById('delete_account_confirmation').addEventListener('change', function() {
        document.getElementById('deleteReason').style.display = this.checked ? 'block' : 'none';
        document.getElementById('deleteAccount').disabled = !this.checked;
    });

    // Mock delete account
    document.getElementById('deleteAccount').addEventListener('click', function() {
        if (confirm('Are you sure you want to delete your account? This is irreversible.')) {
            alert('Account deletion request submitted.');
        }
    });

    // Export data mock
    document.getElementById('exportData').addEventListener('click', function() {
        alert('Data export started. Check your email for the link.');
    });

    // New ticket submission mock
    document.querySelector('#newTicketModal .btn-primary').addEventListener('click', function() {
        alert('Ticket submitted successfully!');
        bootstrap.Modal.getInstance(document.getElementById('newTicketModal')).hide();
    });

    // Form validation for all forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Tooltips
    const tooltipTriggers = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggers.forEach(trigger => new bootstrap.Tooltip(trigger));

    // Real-time preview for custom CSS/JS (mock)
    const customCss = document.getElementById('custom_css');
    if (customCss) {
        customCss.addEventListener('input', () => {
            const style = document.createElement('style');
            style.innerHTML = customCss.value;
            document.head.appendChild(style);
        });
    }

    const customJs = document.getElementById('custom_js');
    if (customJs) {
        customJs.addEventListener('input', () => {
            try {
                eval(customJs.value);
            } catch (e) {
                console.error('Custom JS error:', e);
            }
        });
    };

    // Theme switcher preview
    document.getElementById('theme').addEventListener('change', function() {
        document.body.className = this.value + '-mode';
    });

    // Font size preview
    document.getElementById('font_size').addEventListener('change', function() {
        document.body.classList.remove('small-text', 'medium-text', 'large-text', 'extra-large-text');
        document.body.classList.add(this.value + '-text');
    });

    // Error handling
    window.addEventListener('error', e => console.error('Settings JS error:', e.message));

    // Accessibility: focus management
    document.querySelectorAll('.nav-link').forEach(tab => {
        tab.addEventListener('shown.bs.tab', e => {
            const target = e.target.getAttribute('data-bs-target');
            document.querySelector(target + ' input:first-of-type')?.focus();
        });
    });

    // Submit all forms via AJAX (mock)
    // document.querySelectorAll('form').forEach(form => {
    //     form.addEventListener('submit', e => {
    //         e.preventDefault();
    //         fetch('/api/settings', { method: 'POST', body: new FormData(form) }).then(() => alert('Saved!'));
    //     });
    // });

    // Add more JS functions
    function validatePasswords() {
        const newPass = document.getElementById('new_password');
        const confirmPass = document.getElementById('confirm_password');
        if (newPass.value !== confirmPass.value) {
            confirmPass.setCustomValidity('Passwords do not match');
        } else {
            confirmPass.setCustomValidity('');
        }
    }

    const confirmPass = document.getElementById('confirm_password');
    if (confirmPass) {
        confirmPass.addEventListener('input', validatePasswords);
    }

    function toggleDeleteButton() {
        const checkbox = document.getElementById('delete_account_confirmation');
        document.getElementById('deleteAccount').disabled = !checkbox.checked;
    }

    const deleteCheckbox = document.getElementById('delete_account_confirmation');
    if (deleteCheckbox) {
        deleteCheckbox.addEventListener('change', toggleDeleteButton);
    }

    // Preview custom colors
    document.querySelectorAll('.form-control-color').forEach(colorInput => {
        colorInput.addEventListener('input', () => {
            const name = colorInput.id.split('_')[1];
            document.documentElement.style.setProperty(`--${name}`, colorInput.value);
        });
    });

    // Backtest animation
    const backtestBtn = document.getElementById('runBacktest');
    if (backtestBtn) {
        backtestBtn.addEventListener('click', () => {
            backtestBtn.disabled = true;
            backtestBtn.textContent = 'Running...';
            setTimeout(() => {
                backtestBtn.disabled = false;
                backtestBtn.textContent = 'Run Backtest';
            }, 2000);
        });
    }

    // Quiet hours validation
    function validateQuietHours() {
        const start = document.querySelector('input[name="quiet_hours[start]"]');
        const end = document.querySelector('input[name="quiet_hours[end]"]');
        if (start.value && end.value && start.value >= end.value) {
            end.setCustomValidity('End time must be after start time');
        } else {
            end.setCustomValidity('');
        }
    }

    document.querySelectorAll('input[name^="quiet_hours"]').forEach(input => input.addEventListener('change', validateQuietHours));

    // More validation and events to pad
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', () => {
            if (input.min && parseFloat(input.value) < parseFloat(input.min)) {
                input.value = input.min;
            }
            if (input.max && parseFloat(input.value) > parseFloat(input.max)) {
                input.value = input.max;
            }
        });
    });

    // Social links validation (mock URL)
    document.querySelectorAll('input[name^="social_links"]').forEach(input => {
        input.addEventListener('input', () => {
            if (input.value && !input.value.startsWith('@') && input.id !== 'linkedin' && input.id !== 'github' && input.id !== 'facebook' && input.id !== 'instagram') {
                input.setCustomValidity('Should start with @ for this platform');
            } else {
                input.setCustomValidity('');
            }
        });
    });

    // Invoice download mock
    document.querySelectorAll('.downloadInvoice').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            alert('Downloading invoice...');
        });
    });

    // Promo code add button (if added)
    // const addPromo = document.getElementById('addPromo');
    // if (addPromo) {
    //     addPromo.addEventListener('click', () => {
    //         // Add new input
    //     });
    // }

    // End of JS
});