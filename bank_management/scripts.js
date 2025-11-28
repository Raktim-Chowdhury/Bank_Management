// Revenue Flow Chart
const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
new Chart(ctxRevenue, {
    type: 'bar',
    data: {
        labels: ['Mar','Apr','May','Jun','Jul','Aug'],
        datasets: [{
            label: 'Revenue',
            data: [1500, 1800, 1200, 2200, 2400, 2000],
            backgroundColor: '#22c55e',
            borderRadius: 12
        }]
    },
    options: {
        plugins: { legend: { display: false }},
        scales: {
            x: { grid: { display: false }},
            y: { ticks: { color: '#9ca3af' }}
        }
    }
});

// Expense Chart
const ctxExpense = document.getElementById('expenseChart').getContext('2d');
new Chart(ctxExpense, {
    type: 'doughnut',
    data: {
        labels: ['Transfer', 'Withdrawl', 'Deposit'],
        datasets: [{
            data: [950, 420, 480],
            backgroundColor: ['#1f52fbff','#f20c14ff','#13f964ff'],
            borderWidth: 0
        }]
    },
    options: {
        plugins: {
            legend: { labels: { color: '#fff' }}
        },
        cutout: '70%'
    }
});
