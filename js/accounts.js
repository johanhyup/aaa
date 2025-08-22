// bot/js/accounts.js
document.addEventListener('DOMContentLoaded', () => {
    // Initialize tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    // View account details
    document.querySelectorAll('.viewAccount').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            // Mock details
            const details = `
                <p><strong>ID:</strong> ${id}</p>
                <p><strong>Exchange:</strong> Binance</p>
                <p><strong>API Key:</strong> ****************</p>
                <p><strong>Status:</strong> Active</p>
                <p><strong>Connected Since:</strong> 2025-01-01</p>
                <p><strong>Last Activity:</strong> 2025-08-22 10:00:00</p>
                <p><strong>Permissions:</strong> Trade, Withdraw</p>
                <p><strong>Balance:</strong> USDT: 5000, BTC: 0.1</p>
            `;
            document.getElementById('accountDetails').innerHTML = details;
            const modal = new bootstrap.Modal(document.getElementById('viewAccountModal'));
            modal.show();
        });
    });

    // Edit account (mock)
    document.querySelectorAll('.editAccount').forEach(button => {
        button.addEventListener('click', () => {
            alert('Edit functionality coming soon!');
        });
    });

    // Delete account (mock with confirmation)
    document.querySelectorAll('.deleteAccount').forEach(button => {
        button.addEventListener('click', () => {
            if (confirm('Are you sure you want to delete this account?')) {
                alert('Account deleted!');
            }
        });
    });

    // Save new account (mock)
    document.getElementById('saveAccount').addEventListener('click', () => {
        const form = document.getElementById('addAccountForm');
        if (form.checkValidity()) {
            alert('Account added successfully!');
            bootstrap.Modal.getInstance(document.getElementById('addAccountModal')).hide();
        } else {
            form.reportValidity();
        }
    });

    // Balance Chart
    const balanceCtx = document.getElementById('balanceChart').getContext('2d');
    const balanceChart = new Chart(balanceCtx, {
        type: 'bar',
        data: {
            labels: ['USDT', 'BTC', 'ETH', 'XRP', 'KRW'],
            datasets: [{
                label: 'Balance',
                data: [5000, 0.1, 1, 10000, 10000000],
                backgroundColor: ['#007bff', '#ffc107', '#28a745', '#dc3545', '#17a2b8']
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Real-time update simulation
    setInterval(() => {
        // Mock update status
        const statuses = document.querySelectorAll('.badge');
        statuses.forEach(status => {
            if (Math.random() > 0.8) {
                status.textContent = 'Active';
                status.classList.remove('bg-warning', 'bg-danger');
                status.classList.add('bg-success');
            }
        });
    }, 10000);

    // Form validation
    const form = document.getElementById('addAccountForm');
    form.addEventListener('submit', e => e.preventDefault());

    // Accessibility
    document.querySelectorAll('button').forEach(btn => btn.setAttribute('aria-label', btn.innerText || 'Button'));

    // Error handling
    window.addEventListener('error', e => console.error('Accounts JS error:', e.message));

    // Debounce resize for chart
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => balanceChart.resize(), 250);
    });

    // Track events (mock)
    function trackEvent(name) {
        console.log('Event tracked:', name);
    }

    trackEvent('Accounts Page Loaded');
});