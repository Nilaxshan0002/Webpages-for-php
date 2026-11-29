// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts
    initCharts();
    
    // Setup smooth scrolling for navigation
    setupSmoothScrolling();
});

// Initialize charts
function initCharts() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: ['Q1', 'Q2', 'Q3', 'Q4'],
            datasets: [{
                label: 'Revenue (in Billions $)',
                data: [3.2, 3.8, 4.5, 4.7],
                backgroundColor: [
                    'rgba(104, 201, 224, 0.7)',
                    'rgba(104, 201, 224, 0.7)',
                    'rgba(104, 201, 224, 0.7)',
                    'rgba(76, 161, 175, 0.7)'
                ],
                borderColor: [
                    'rgba(104, 201, 224, 1)',
                    'rgba(104, 201, 224, 1)',
                    'rgba(104, 201, 224, 1)',
                    'rgba(76, 161, 175, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Quarterly Revenue (2050)',
                    font: {
                        size: 16
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Billions USD'
                    }
                }
            }
        }
    });
    
    // Growth Chart
    const growthCtx = document.getElementById('growthChart').getContext('2d');
    const growthChart = new Chart(growthCtx, {
        type: 'line',
        data: {
            labels: ['2045', '2046', '2047', '2048', '2049', '2050'],
            datasets: [{
                label: 'Annual Revenue Growth %',
                data: [12, 15, 18, 22, 25, 28],
                fill: true,
                backgroundColor: 'rgba(104, 201, 224, 0.2)',
                borderColor: 'rgba(76, 161, 175, 1)',
                tension: 0.3,
                pointBackgroundColor: 'rgba(76, 161, 175, 1)',
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Revenue Growth (2045-2050)',
                    font: {
                        size: 16
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Growth Percentage'
                    }
                }
            }
        }
    });
}

// Setup smooth scrolling for navigation
function setupSmoothScrolling() {
    document.querySelectorAll('nav a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
}