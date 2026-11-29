// Modal functionality
const loginBtn = document.getElementById('loginBtn');
const signupBtn = document.getElementById('signupBtn');
const loginModal = document.getElementById('loginModal');
const signupModal = document.getElementById('signupModal');
const closeModalButtons = document.querySelectorAll('.close-modal');
const getStartedBtn = document.getElementById('getStartedBtn');
const viewDemosBtn = document.getElementById('viewDemosBtn');
const pricingButtons = document.querySelectorAll('.pricing-btn');

// Open modals
if (loginBtn) {
    loginBtn.addEventListener('click', function(e) {
        e.preventDefault();
        loginModal.style.display = 'flex';
    });
}

if (signupBtn) {
    signupBtn.addEventListener('click', function(e) {
        e.preventDefault();
        signupModal.style.display = 'flex';
    });
}

// Close modals
closeModalButtons.forEach(button => {
    button.addEventListener('click', function() {
        loginModal.style.display = 'none';
        signupModal.style.display = 'none';
    });
});

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    if (e.target === loginModal) {
        loginModal.style.display = 'none';
    }
    if (e.target === signupModal) {
        signupModal.style.display = 'none';
    }
});

// Form submissions
if (document.getElementById('loginForm')) {
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        // Form will be submitted to auth.php
        // JavaScript validation can be added here if needed
    });
}

if (document.getElementById('signupForm')) {
    document.getElementById('signupForm').addEventListener('submit', function(e) {
        // Form will be submitted to auth.php
        // JavaScript validation can be added here if needed
    });
}

if (document.getElementById('contactForm')) {
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        // Form will be submitted to contact.php
        // JavaScript validation can be added here if needed
    });
}

// Button functionality
if (getStartedBtn) {
    getStartedBtn.addEventListener('click', function(e) {
        e.preventDefault();
        signupModal.style.display = 'flex';
    });
}

if (viewDemosBtn) {
    viewDemosBtn.addEventListener('click', function(e) {
        e.preventDefault();
        alert('Viewing website demos!');
    });
}

if (pricingButtons) {
    pricingButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const plan = this.getAttribute('data-plan');
            signupModal.style.display = 'flex';
            // You could pre-select the plan in the signup form
        });
    });
}

// Social Media Sharing Functionality
if (document.getElementById('shareFacebook')) {
    document.getElementById('shareFacebook').addEventListener('click', function(e) {
        e.preventDefault();
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent("Check out WebCraft - the amazing website builder!");
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${text}`, 'facebook-share-dialog', 'width=626,height=436');
    });
}

if (document.getElementById('shareTwitter')) {
    document.getElementById('shareTwitter').addEventListener('click', function(e) {
        e.preventDefault();
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent("Check out WebCraft - the amazing website builder!");
        window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, 'twitter-share-dialog', 'width=626,height=436');
    });
}

if (document.getElementById('shareLinkedIn')) {
    document.getElementById('shareLinkedIn').addEventListener('click', function(e) {
        e.preventDefault();
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent("WebCraft - Create Websites Without Limits");
        const summary = encodeURIComponent("The most powerful website builder for creating stunning websites without coding.");
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, 'linkedin-share-dialog', 'width=626,height=436');
    });
}

if (document.getElementById('sharePinterest')) {
    document.getElementById('sharePinterest').addEventListener('click', function(e) {
        e.preventDefault();
        const url = encodeURIComponent(window.location.href);
        const description = encodeURIComponent("WebCraft - Create Websites Without Limits");
        const media = encodeURIComponent("https://images.unsplash.com/photo-1565106430482-8f6e74349ca1?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=600&q=80");
        window.open(`https://pinterest.com/pin/create/button/?url=${url}&description=${description}&media=${media}`, 'pinterest-share-dialog', 'width=626,height=436');
    });
}

// Footer social media links
const footerSocialLinks = document.querySelectorAll('.social-links a');
footerSocialLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        // Allow default behavior (opening in new tab) but add a confirmation
        if(!confirm('You are about to visit our social media page. Continue?')) {
            e.preventDefault();
        }
    });
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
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

// Simple animation on scroll
const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.1
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate');
        }
    });
}, observerOptions);

document.querySelectorAll('.feature-card, .testimonial-card, .pricing-card').forEach(el => {
    observer.observe(el);
});

// AJAX form submissions
document.addEventListener('DOMContentLoaded', function() {
    // Login form AJAX
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(loginForm);
            
            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Login successful
                    showAlert(data.message, 'success');
                    loginModal.style.display = 'none';
                    // Redirect or update UI as needed
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    // Login failed
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('An error occurred. Please try again.', 'error');
            });
        });
    }
    
    // Signup form AJAX
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(signupForm);
            
            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Signup successful
                    showAlert(data.message, 'success');
                    signupModal.style.display = 'none';
                    // Redirect or update UI as needed
                } else {
                    // Signup failed
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('An error occurred. Please try again.', 'error');
            });
        });
    }
    
    // Contact form AJAX
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(contactForm);
            
            fetch('contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Message sent successfully
                    showAlert(data.message, 'success');
                    contactForm.reset();
                } else {
                    // Message failed to send
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('An error occurred. Please try again.', 'error');
            });
        });
    }
});

// Show alert message
function showAlert(message, type) {
    // Remove any existing alerts
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());
    
    // Create new alert
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    // Add alert to the top of the page
    document.body.insertBefore(alertDiv, document.body.firstChild);
    
    // Remove alert after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}