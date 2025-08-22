// bot/js/dashboard.js
document.addEventListener('DOMContentLoaded', function() {
    // Portfolio Pie Chart
    const portfolioCtx = document.getElementById('portfolioPieChart').getContext('2d');
    const portfolioChart = new Chart(portfolioCtx, {
        type: 'pie',
        data: {
            labels: ['USDT', 'BTC', 'ETH', 'XRP'],
            datasets: [{
                data: [10000.50, 0.25, 5.75, 15000],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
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

    // Profit Line Chart
    const profitCtx = document.getElementById('profitLineChart').getContext('2d');
    const profitChart = new Chart(profitCtx, {
        type: 'line',
        data: {
            labels: ['1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월'],
            datasets: [{
                label: '이익 ($)',
                data: [500, 750, 1000, 1250, 1500, 1750, 2000, 2500],
                borderColor: '#1cc88a',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(28, 200, 138, 0.2)'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Performance Doughnut Chart
    const performanceCtx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(performanceCtx, {
        type: 'doughnut',
        data: {
            labels: ['승리', '패배'],
            datasets: [{
                data: [78.3, 21.7],
                backgroundColor: ['#1cc88a', '#e74a3b'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                title: {
                    display: true,
                    text: '승률'
                }
            }
        }
    });

    // Execute Trade Button
    const executeButtons = document.querySelectorAll('.executeTrade');
    executeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const path = this.dataset.path;
            alert(`차익 거래 실행: ${path}`);
        });
    });

    // Real-time updates simulation
    setInterval(() => {
        location.reload(); // Mock refresh for balances
    }, 60000); // Every minute
});