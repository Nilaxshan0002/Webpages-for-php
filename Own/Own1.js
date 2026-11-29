// Modal functionality
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside of modal content
window.onclick = function(event) {
    const modals = document.getElementsByClassName('modal');
    for (let i = 0; i < modals.length; i++) {
        if (event.target === modals[i]) {
            modals[i].style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
}

// Form submission handling with AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Signup form
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm(this, function(response) {
                if (response.success) {
                    alert('Thank you for signing up! You can now start creating your website.');
                    closeModal('signupModal');
                    window.location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            });
        });
    }

    // Login form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm(this, function(response) {
                if (response.success) {
                    alert('Login successful!');
                    closeModal('loginModal');
                    window.location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            });
        });
    }

    // Contact form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm(this, function(response) {
                if (response.success) {
                    alert('Thank you for your message! We will get back to you soon.');
                    closeModal('contactModal');
                    this.reset();
                } else {
                    alert('Error: ' + response.message);
                }
            });
        });
    }
});

// AJAX form submission
function submitForm(form, callback) {
    const formData = new FormData(form);
    
    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        callback(data);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}

// Template selection
function useTemplate(templateId) {
    fetch('process.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=select_template&template_id=' + templateId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Template selected successfully! Redirecting to editor...');
            window.location.href = 'editor.php?template=' + templateId;
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 20,
                behavior: 'smooth'
            });
        }
    });
});