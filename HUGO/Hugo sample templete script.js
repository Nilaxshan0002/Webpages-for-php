document.addEventListener('DOMContentLoaded', function() {
    // Navigation link functionality
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            alert(`Navigating to ${targetId.replace('#', '')} section`);
            // In a real implementation, you would navigate to the section
        });
    });

    // Search functionality
    const searchInput = document.querySelector('.search-bar input');
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && this.value.trim() !== '') {
            alert('Searching for: ' + this.value);
        }
    });

    // Quick Start button
    const ctaButton = document.querySelector('.cta-button');
    if (ctaButton) {
        ctaButton.addEventListener('click', function() {
            alert('Quick Start clicked!');
            // In a real implementation, redirect to quick start page
        });
    }
});