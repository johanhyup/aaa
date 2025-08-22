// bot/js/wallet.js
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Balance Pie Chart
    const balanceCtx = document.getElementById('balancePieChart').getContext('2d');
    const balanceChart = new Chart(balanceCtx, {
        type: 'pie',
        data: {
            labels: ['USDT', 'BTC', 'ETH', 'XRP', 'KRW', 'USD', 'BNB', 'SOL', 'ADA', 'DOGE', 'SHIB', 'LINK', 'DOT', 'UNI', 'AAVE', 'MKR', 'COMP', 'YFI', 'SNX', 'UMA'],
            datasets: [{
                data: [15000.75, 0.35, 7.25, 20000, 15000000, 5000, 10.5, 50, 1000, 50000, 100000000, 200, 150, 300, 20, 5, 10, 0.5, 400, 300],
                backgroundColor: [
                    '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796',
                    '#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff', '#ff9f40',
                    '#ffcd56', '#4ac0c0', '#36a2eb', '#ff6384', '#ff9f40', '#4bc0c0',
                    '#9966ff', '#ffce56'
                ],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 10,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw;
                            return label + ': ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Refresh Balance Button
    document.querySelector('.refreshBalance').addEventListener('click', function() {
        // Mock refresh
        alert('Balances refreshed!');
        // In real, fetch from API
    });

    // Deposit Form Validation and Submission
    const depositForm = document.getElementById('depositForm');
    depositForm.addEventListener('submit', function(e) {
        e.preventDefault();
        if (depositForm.checkValidity()) {
            alert('Deposit submitted!');
            // AJAX call in real
        } else {
            depositForm.reportValidity();
        }
    });

    // Withdrawal Form Validation and Submission
    const withdrawalForm = document.getElementById('withdrawalForm');
    withdrawalForm.addEventListener('submit', function(e) {
        e.preventDefault();
        if (withdrawalForm.checkValidity()) {
            if (confirm('Confirm withdrawal?')) {
                alert('Withdrawal submitted!');
                // AJAX call
            }
        } else {
            withdrawalForm.reportValidity();
        }
    });

    // Log Filter
    const logFilter = document.getElementById('logFilter');
    logFilter.addEventListener('change', function() {
        const type = this.value;
        document.querySelectorAll('#logsTable tbody tr').forEach(row => {
            if (!type || row.dataset.type === type) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Tooltips
    const tooltipTriggers = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggers.forEach(trigger => new bootstrap.Tooltip(trigger));

    // Real-time log update simulation
    setInterval(() => {
        // Mock add new log
        const tbody = document.querySelector('#logsTable tbody');
        const newId = tbody.children.length + 1;
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>${newId}</td>
            <td><span class="badge bg-success">Deposit</span></td>
            <td>USDT</td>
            <td>100</td>
            <td>0</td>
            <td><span class="badge bg-success">Completed</span></td>
            <td>${new Date().toLocaleString()}</td>
            <td>Credit Card</td>
            <td>Auto deposit</td>
        `;
        newRow.dataset.type = 'deposit';
        tbody.prepend(newRow);
    }, 30000);

    // Export Logs to CSV
    function exportLogs() {
        let csv = 'ID,Type,Asset,Amount,Fee,Status,Date,Method,Note\n';
        document.querySelectorAll('#logsTable tbody tr').forEach(row => {
            if (row.style.display !== 'none') {
                csv += Array.from(row.children).map(cell => cell.textContent.trim()).join(',') + '\n';
            }
        });
        const blob = new Blob([csv], {type: 'text/csv'});
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'wallet_logs.csv';
        a.click();
    }

    // Add export button if not in HTML
    const header = document.querySelector('.card-header.bg-secondary');
    const exportBtn = document.createElement('button');
    exportBtn.classList.add('btn', 'btn-light', 'btn-sm', 'ms-2');
    exportBtn.innerHTML = '<i class="bi bi-download"></i> Export';
    exportBtn.addEventListener('click', exportLogs);
    header.appendChild(exportBtn);

    // Chart update on resize
    window.addEventListener('resize', () => balanceChart.resize());

    // Accessibility: ARIA labels
    document.querySelectorAll('input, select').forEach(el => {
        if (!el.hasAttribute('aria-label')) {
            el.setAttribute('aria-label', el.id || el.name);
        }
    });

    // Error handling
    window.addEventListener('error', e => console.error('Wallet JS error:', e.message));

    // Form field focus effects
    document.querySelectorAll('.form-control, .form-select').forEach(field => {
        field.addEventListener('focus', () => field.classList.add('border-primary'));
        field.addEventListener('blur', () => field.classList.remove('border-primary'));
    });

    // Log row click to view details (mock modal)
    document.querySelectorAll('#logsTable tbody tr').forEach(row => {
        row.addEventListener('click', () => {
            alert('Log details: ' + row.children[0].textContent);
        });
    });

    // Currency formatter
    function formatCurrency(value, currency = 'USD') {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency }).format(value);
    }

    // Apply formatting to amounts
    document.querySelectorAll('.fw-bold').forEach(el => {
        const value = parseFloat(el.textContent);
        if (!isNaN(value)) {
            el.textContent = formatCurrency(value);
        }
    });
});