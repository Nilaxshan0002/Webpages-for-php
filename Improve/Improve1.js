// Mobile Navigation Toggle
const hamburger = document.querySelector('.hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
});

// Close mobile nav when clicking on a link
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
    });
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });
});

// Download functionality
const downloadButtons = document.querySelectorAll('.download-btn');
const downloadModal = document.getElementById('downloadModal');
const modalAppName = document.getElementById('modalAppName');
const macDownload = document.getElementById('macDownload');
const iosDownload = document.getElementById('iosDownload');
const ipadDownload = document.getElementById('ipadDownload');
const closeModal = document.getElementById('closeModal');

downloadButtons.forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const appName = this.getAttribute('data-app');
        modalAppName.textContent = `Download ${appName}`;
        
        // Set download links based on the app
        macDownload.href = `downloads.php?app=${appName}&platform=mac`;
        iosDownload.href = `downloads.php?app=${appName}&platform=ios`;
        ipadDownload.href = `downloads.php?app=${appName}&platform=ipad`;
        
        downloadModal.style.display = 'flex';
    });
});

// Close modal when clicking cancel
closeModal.addEventListener('click', function() {
    downloadModal.style.display = 'none';
});

// Close modal when clicking outside the modal content
window.addEventListener('click', function(e) {
    if (e.target === downloadModal) {
        downloadModal.style.display = 'none';
    }
});