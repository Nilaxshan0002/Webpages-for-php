// Modal functionality
const loginBtn = document.getElementById('loginBtn');
const signupBtn = document.getElementById('signupBtn');
const loginModal = document.getElementById('loginModal');
const signupModal = document.getElementById('signupModal');
const closeBtns = document.querySelectorAll('.close-btn');

if (loginBtn) {
    loginBtn.addEventListener('click', () => {
        loginModal.style.display = 'flex';
    });
}

if (signupBtn) {
    signupBtn.addEventListener('click', () => {
        signupModal.style.display = 'flex';
    });
}

closeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        loginModal.style.display = 'none';
        signupModal.style.display = 'none';
    });
});

window.addEventListener('click', (e) => {
    if (e.target === loginModal) {
        loginModal.style.display = 'none';
    }
    if (e.target === signupModal) {
        signupModal.style.display = 'none';
    }
});

// Navigation functionality
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const target = this.getAttribute('data-target');
        const element = document.getElementById(target);
        
        if (element) {
            element.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Category filtering
document.querySelectorAll('.category').forEach(category => {
    category.addEventListener('click', function() {
        document.querySelector('.category.active').classList.remove('active');
        this.classList.add('active');
        
        const selectedCategory = this.getAttribute('data-category');
        const cards = document.querySelectorAll('.card');
        
        cards.forEach(card => {
            if (selectedCategory === 'all' || card.getAttribute('data-category') === selectedCategory) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// Footer category links
document.querySelectorAll('.footer-col a[data-category]').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const category = this.getAttribute('data-category');
        
        // Find and click the corresponding category button
        const categoryBtn = document.querySelector(`.category[data-category="${category}"]`);
        if (categoryBtn) {
            categoryBtn.click();
            
            // Scroll to categories section
            document.getElementById('categories').scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Like functionality
document.querySelectorAll('.icon-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if (this.querySelector('.fa-heart')) {
            this.classList.toggle('liked');
        }
    });
});

// Search functionality
document.querySelector('.search-bar button').addEventListener('click', function() {
    const searchTerm = document.querySelector('.search-bar input').value;
    if (searchTerm) {
        alert(`Searching for: ${searchTerm}`);
    }
});

// Social login buttons
document.querySelectorAll('.social-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        let platform = '';
        if (this.classList.contains('fb-btn')) {
            platform = 'Facebook';
        } else if (this.classList.contains('google-btn')) {
            platform = 'Google';
        } else if (this.classList.contains('twitter-btn')) {
            platform = 'Twitter';
        }
        alert(`Redirecting to ${platform} login`);
    });
});

// Auto-hide alerts after 5 seconds
setTimeout(() => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.style.display = 'none';
    });
}, 5000);