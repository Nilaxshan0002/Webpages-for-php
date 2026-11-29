// Sticky Header
window.addEventListener('scroll', function() {
    const header = document.querySelector('header');
    header.classList.toggle('sticky', window.scrollY > 0);
});

// Mobile Menu Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', function() {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', function() {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
    
    // Close menu when a link is clicked
    if (this.getAttribute('href') !== '#') {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
    }
}));

// Register Form Toggle
const registerBtn = document.getElementById('registerBtn');
const registerContainer = document.getElementById('registerContainer');

if (registerBtn && registerContainer) {
    registerBtn.addEventListener('click', function(e) {
        e.preventDefault();
        registerContainer.style.display = registerContainer.style.display === 'block' ? 'none' : 'block';
        window.scrollTo({
            top: registerContainer.offsetTop - 100,
            behavior: 'smooth'
        });
    });
}

// Form Submissions
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            message: document.getElementById('message').value
        };
        
        // In a real application, you would send this data to a server
        console.log('Contact Form Submitted:', formData);
        alert('Thank you for your message! I will get back to you soon.');
        this.reset();
    });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = {
            name: document.getElementById('reg-name').value,
            email: document.getElementById('reg-email').value,
            password: document.getElementById('reg-password').value
        };
        
        // In a real application, you would send this data to a server
        console.log('Registration Form Submitted:', formData);
        alert('Registration successful! Welcome to the community.');
        this.reset();
        if (registerContainer) {
            registerContainer.style.display = 'none';
        }
    });
}

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        if (this.getAttribute('href') === '#') return;
        
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            window.scrollTo({
                top: target.offsetTop - 100,
                behavior: 'smooth'
            });
        }
    });
});

// Typing Effect for Hero Text
function typeEffect() {
    const text = "It's Me CoderGirl";
    const heading = document.querySelector('.home-content h1');
    
    if (heading) {
        heading.innerHTML = '';
        let i = 0;
        const typing = setInterval(() => {
            if (i < text.length) {
                heading.innerHTML += text.charAt(i);
                i++;
            } else {
                clearInterval(typing);
            }
        }, 100);
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    typeEffect();
    
    // Add animation to elements on scroll
    const animateOnScroll = function() {
        const elements = document.querySelectorAll('.service-box, .project-box');
        
        elements.forEach(element => {
            const position = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (position < screenPosition) {
                element.style.opacity = 1;
                element.style.transform = 'translateY(0)';
            }
        });
    };
    
    // Set initial state for animation
    const services = document.querySelectorAll('.service-box, .project-box');
    services.forEach(service => {
        service.style.opacity = 0;
        service.style.transform = 'translateY(20px)';
        service.style.transition = 'all 0.5s ease';
    });
    
    window.addEventListener('scroll', animateOnScroll);
    // Trigger once on load
    animateOnScroll();
});