// Mobile Navigation
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking on a nav link
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('active');
    });
});

// Language selector functionality
const languageSelector = document.querySelector('.language-selector');
const languageDropdown = document.querySelector('.language-dropdown');
const languageText = document.querySelector('.language-selector span');

languageSelector.addEventListener('click', (e) => {
    e.stopPropagation();
    languageDropdown.classList.toggle('active');
});

document.querySelectorAll('.language-option').forEach(option => {
    option.addEventListener('click', () => {
        languageText.textContent = option.dataset.lang;
        languageDropdown.classList.remove('active');
        showNotification('Language changed to ' + option.textContent);
    });
});

// Close language dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!languageSelector.contains(e.target)) {
        languageDropdown.classList.remove('active');
    }
});

// Tab functionality
const tabBtns = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');

tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        // Remove active class from all buttons and contents
        tabBtns.forEach(b => b.classList.remove('active'));
        tabContents.forEach(c => c.classList.remove('active'));
        
        // Add active class to clicked button and corresponding content
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab).classList.add('active');
    });
});

// Form submission
const contactForm = document.getElementById('contactForm');

contactForm.addEventListener('submit', (e) => {
    e.preventDefault();
    showNotification('Message sent successfully!');
    contactForm.reset();
});

// Smooth scrolling for anchor links and show hidden sections
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            // Show the section if it's hidden
            if (targetElement.classList.contains('hidden-section')) {
                targetElement.classList.add('visible');
            }
            
            // Hide other sections
            document.querySelectorAll('.hidden-section').forEach(section => {
                if (section.id !== targetId.substring(1)) {
                    section.classList.remove('visible');
                }
            });
            
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });
});

// Show section based on data-section attribute
document.querySelectorAll('[data-section]').forEach(element => {
    element.addEventListener('click', function(e) {
        e.preventDefault();
        
        const sectionId = this.getAttribute('data-section');
        const targetElement = document.getElementById(sectionId);
        
        if (targetElement) {
            // Hide all sections first
            document.querySelectorAll('.hidden-section').forEach(section => {
                section.classList.remove('visible');
            });
            
            // Show the target section
            targetElement.classList.add('visible');
            
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });
});

// PHP Simulation
document.getElementById('simulatePhp').addEventListener('click', function() {
    const name = document.querySelector('input[name="name"]').value;
    const email = document.querySelector('input[name="email"]').value;
    const message = document.querySelector('textarea[name="message"]').value;
    
    let output = '';
    
    if (name && email && message) {
        output = `<div class="success">Thank you for your message, ${name}! We'll get back to you at ${email} soon.</div>`;
        output += "\n\n// Simulated database query: INSERT INTO contacts (name, email, message) ";
        output += `VALUES ('${name}', '${email}', '${message}')`;
        
        // Show success notification
        showNotification('Form processed successfully!');
    } else {
        output = `<div class="error">Please fill in all required fields.</div>`;
    }
    
    document.getElementById('phpOutput').innerHTML = output;
});

// Notification function
function showNotification(message) {
    const notification = document.getElementById('notification');
    notification.textContent = message;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Make phone number clickable
document.querySelector('.contact-title a').addEventListener('click', function() {
    showNotification('Calling +880.762.009');
});
