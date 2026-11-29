// Page navigation functionality
document.addEventListener('DOMContentLoaded', function() {
    // Set up page navigation
    const pageLinks = document.querySelectorAll('[data-page]');
    pageLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetPage = this.getAttribute('data-page');
            navigateToPage(targetPage);
        });
    });
    
    // Set up form submissions
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            loginUser(email, password);
        });
    }
    
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('register-name').value;
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('register-confirm-password').value;
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }
            
            registerUser(name, email, password);
        });
    }
    
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('newsletter-email').value;
            subscribeNewsletter(email);
        });
    }
    
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            if (password && password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }
            
            updateProfile(name, email, password);
        });
    }
    
    // Dashboard tabs
    const dashboardTabs = document.querySelectorAll('.dashboard-menu a');
    if (dashboardTabs.length > 0) {
        dashboardTabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs
                dashboardTabs.forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Hide all tab content
                const tabContents = document.querySelectorAll('.dashboard-tab');
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Show the selected tab content
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
    }
});

// Navigate to a specific page
function navigateToPage(pageId) {
    // Hide all pages
    const pages = document.querySelectorAll('.page-section');
    pages.forEach(page => {
        page.classList.remove('active');
    });
    
    // Show the target page
    document.getElementById(pageId).classList.add('active');
    
    // Scroll to top
    window.scrollTo(0, 0);
}

// Modal functionality
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

// Course enrollment
function enrollCourse(courseId, courseTitle) {
    document.getElementById('enrollment-course-title').textContent = courseTitle;
    
    // Check if user is logged in
    <?php if(isset($_SESSION['user_id'])): ?>
        // User is logged in, enroll directly
        enrollUserInCourse(<?php echo $_SESSION['user_id']; ?>, courseId);
    <?php else: ?>
        // User is not logged in, show enrollment modal
        openModal('enrollmentModal');
    <?php endif; ?>
}

// Show coming soon message
function showComingSoon() {
    alert('This feature is coming soon!');
}

// AJAX Functions
function loginUser(email, password) {
    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);
    formData.append('action', 'login');
    
    fetch('auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Login successful!');
            closeModal('loginModal');
            location.reload();
        } else {
            alert('Login failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during login.');
    });
}

function registerUser(name, email, password) {
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('password', password);
    formData.append('action', 'register');
    
    fetch('auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Registration successful! You can now login.');
            closeModal('registerModal');
            openModal('loginModal');
        } else {
            alert('Registration failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during registration.');
    });
}

function logout() {
    const formData = new FormData();
    formData.append('action', 'logout');
    
    fetch('auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Logged out successfully!');
            location.reload();
        } else {
            alert('Logout failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during logout.');
    });
}

function enrollUserInCourse(userId, courseId) {
    const formData = new FormData();
    formData.append('user_id', userId);
    formData.append('course_id', courseId);
    formData.append('action', 'enroll');
    
    fetch('enroll.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Enrollment successful!');
            // Redirect to dashboard or refresh page
            navigateToPage('dashboard');
        } else {
            alert('Enrollment failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during enrollment.');
    });
}

function subscribeNewsletter(email) {
    const formData = new FormData();
    formData.append('email', email);
    formData.append('action', 'subscribe');
    
    fetch('database.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Thank you for subscribing to our newsletter!');
            document.getElementById('newsletter-email').value = '';
        } else {
            alert('Subscription failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during subscription.');
    });
}

function updateProfile(name, email, password) {
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    if (password) {
        formData.append('password', password);
    }
    formData.append('action', 'update_profile');
    
    fetch('auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Profile updated successfully!');
            location.reload();
        } else {
            alert('Profile update failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during profile update.');
    });
}

function selectPlan(planId) {
    <?php if(isset($_SESSION['user_id'])): ?>
        const formData = new FormData();
        formData.append('user_id', <?php echo $_SESSION['user_id']; ?>);
        formData.append('plan_id', planId);
        formData.append('action', 'select_plan');
        
        fetch('database.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Plan selected successfully!');
            } else {
                alert('Plan selection failed: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred during plan selection.');
        });
    <?php else: ?>
        alert('Please login first to select a plan.');
        openModal('loginModal');
    <?php endif; ?>
}

function continueLearning(courseId) {
    alert('Continuing to course ' + courseId);
    // In a real application, this would redirect to the course player page
}