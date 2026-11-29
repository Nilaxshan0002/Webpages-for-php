// Mazi Website JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the page
    console.log('Mazi website initialized');
    
    // Navigation functionality
    const navLinks = document.querySelectorAll('.nav-link');
    const pageContents = document.querySelectorAll('.page-content');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            const page = this.getAttribute('data-page');
            
            // Update active navigation link
            navLinks.forEach(navLink => navLink.classList.remove('active'));
            this.classList.add('active');
            
            // Show the corresponding page
            pageContents.forEach(content => content.classList.remove('active'));
            document.getElementById(`${page}-page`).classList.add('active');
        });
    });
    
    // Account links functionality
    const accountLinks = document.querySelectorAll('.account-link');
    
    accountLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const action = this.getAttribute('data-action');
            
            // Show the corresponding account page
            pageContents.forEach(content => content.classList.remove('active'));
            document.getElementById(`${action}-page`).classList.add('active');
            
            // Update navigation highlights
            navLinks.forEach(navLink => navLink.classList.remove('active'));
        });
    });
    
    // Category links functionality
    const categoryLinks = document.querySelectorAll('.category-link');
    
    categoryLinks.forEach(link => {
        link.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            alert(`Showing products for category: ${category}`);
            // In a real application, this would filter products
            
            // Navigate to products page
            pageContents.forEach(content => content.classList.remove('active'));
            document.getElementById('products-page').classList.add('active');
            
            // Update navigation highlights
            navLinks.forEach(navLink => navLink.classList.remove('active'));
            document.querySelector('.nav-link[data-page="products"]').classList.add('active');
        });
    });
    
    // Add to cart functionality
    const addToCartButtons = document.querySelectorAll('.btn-primary');
    let cartCount = 0;
    let cartTotal = 0;
    let cartItems = [];
    
    addToCartButtons.forEach(button => {
        if (button.textContent === 'Add to Cart') {
            button.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productTitle = productCard.querySelector('.product-title').textContent;
                const productPrice = parseFloat(productCard.querySelector('.product-price').textContent.replace(/[^\d.]/g, ''));
                
                cartCount++;
                cartTotal += productPrice;
                
                // Add item to cart array
                cartItems.push({
                    title: productTitle,
                    price: productPrice
                });
                
                document.getElementById('cart-count').textContent = cartCount;
                
                // Update cart display if cart page is active
                updateCartDisplay();
                
                // Show notification
                alert(`Added ${productTitle} to cart!`);
            });
        }
    });
    
    // Update cart display
    function updateCartDisplay() {
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotalElement = document.getElementById('cart-total-amount');
        
        if (cartItems.length === 0) {
            cartItemsContainer.innerHTML = '<p>Your cart is currently empty.</p>';
            cartTotalElement.textContent = '0.00';
            return;
        }
        
        let cartHTML = '';
        cartItems.forEach(item => {
            cartHTML += `
                <div class="cart-item">
                    <div class="cart-item-img">
                        <i class="fas fa-shopping-basket"></i>
                    </div>
                    <div class="cart-item-info">
                        <div class="cart-item-title">${item.title}</div>
                        <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                    </div>
                </div>
            `;
        });
        
        cartItemsContainer.innerHTML = cartHTML;
        cartTotalElement.textContent = cartTotal.toFixed(2);
    }
    
    // Add animation to news items when they come into view
    const newsItems = document.querySelectorAll('.news-item');
    newsItems.forEach((item, index) => {
        // Add slight delay based on index for staggered animation
        item.style.transitionDelay = `${index * 0.05}s`;
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        
        // Animate items into view
        setTimeout(() => {
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, 500);
    });
    
    // Add hover effect to feature cards
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });
    });
    
    // Simple form validation for newsletter
    const subscribeBtn = document.querySelector('.footer-content .btn-primary');
    const emailInput = document.querySelector('.footer-content input[type="email"]');
    
    if (subscribeBtn && emailInput) {
        subscribeBtn.addEventListener('click', () => {
            if (emailInput.value === '' || !emailInput.value.includes('@')) {
                alert('Please enter a valid email address');
                emailInput.focus();
                return;
            }
            
            alert('Thanks for subscribing to our newsletter!');
            emailInput.value = '';
        });
    }
    
    // Update time displays to show relative time
    const timeDisplays = document.querySelectorAll('.news-time');
    const now = new Date();
    
    timeDisplays.forEach(display => {
        const timeText = display.textContent;
        
        // For dates (like Sep 15)
        if (timeText.includes(' ')) {
            display.title = `Posted on ${timeText}`;
            return;
        }
        
        // For time strings (like 10:04)
        const [hours, minutes] = timeText.split(':');
        const newsTime = new Date(now);
        newsTime.setHours(parseInt(hours), parseInt(minutes), 0, 0);
        
        // Calculate difference in hours
        const diffHours = Math.abs(now - newsTime) / 36e5;
        
        // Update display with relative time if less than 24 hours
        if (diffHours < 24) {
            display.title = `Posted at ${timeText}`;
            
            if (diffHours < 1) {
                const diffMins = Math.floor(diffHours * 60);
                display.textContent = `${diffMins} min ago`;
            } else if (diffHours < 2) {
                display.textContent = '1 hour ago';
            } else {
                display.textContent = `${Math.floor(diffHours)} hours ago`;
            }
        }
    });
    
    // Form validation for contact form
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        const contactBtn = contactForm.querySelector('.btn-primary');
        contactBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const nameInput = contactForm.querySelector('input[placeholder="Your Name"]');
            const emailInput = contactForm.querySelector('input[placeholder="Your Email"]');
            const messageInput = contactForm.querySelector('textarea');
            
            let isValid = true;
            
            if (nameInput.value.trim() === '') {
                alert('Please enter your name');
                nameInput.focus();
                isValid = false;
            } else if (emailInput.value.trim() === '' || !emailInput.value.includes('@')) {
                alert('Please enter a valid email address');
                emailInput.focus();
                isValid = false;
            } else if (messageInput.value.trim() === '') {
                alert('Please enter your message');
                messageInput.focus();
                isValid = false;
            }
            
            if (isValid) {
                alert('Thank you for your message! We will get back to you soon.');
                nameInput.value = '';
                emailInput.value = '';
                messageInput.value = '';
            }
        });
    }
    
    // Form validation for sign in and register forms
    const authForms = document.querySelectorAll('#signin-page, #register-page');
    authForms.forEach(form => {
        const authBtn = form.querySelector('.btn-primary');
        authBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const isRegister = form.id === 'register-page';
            const nameInput = isRegister ? form.querySelector('input[placeholder="Full Name"]') : null;
            const emailInput = form.querySelector('input[type="email"]');
            const passwordInput = form.querySelector('input[type="password"]');
            const confirmInput = isRegister ? form.querySelector('input[placeholder="Confirm Password"]') : null;
            
            let isValid = true;
            
            if (isRegister && nameInput.value.trim() === '') {
                alert('Please enter your full name');
                nameInput.focus();
                isValid = false;
            } else if (emailInput.value.trim() === '' || !emailInput.value.includes('@')) {
                alert('Please enter a valid email address');
                emailInput.focus();
                isValid = false;
            } else if (passwordInput.value.trim() === '') {
                alert('Please enter your password');
                passwordInput.focus();
                isValid = false;
            } else if (isRegister && confirmInput.value !== passwordInput.value) {
                alert('Passwords do not match');
                confirmInput.focus();
                isValid = false;
            }
            
            if (isValid) {
                if (isRegister) {
                    alert('Account created successfully! You can now sign in.');
                    // Navigate to sign in page
                    pageContents.forEach(content => content.classList.remove('active'));
                    document.getElementById('signin-page').classList.add('active');
                } else {
                    alert('Signed in successfully!');
                    // Navigate to home page
                    pageContents.forEach(content => content.classList.remove('active'));
                    document.getElementById('home-page').classList.add('active');
                    navLinks.forEach(navLink => navLink.classList.remove('active'));
                    document.querySelector('.nav-link[data-page="home"]').classList.add('active');
                }
            }
        });
    });
    
    // Checkout functionality
    const checkoutBtn = document.querySelector('#cart-page .btn-primary');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function() {
            if (cartItems.length === 0) {
                alert('Your cart is empty. Add some products first!');
                return;
            }
            
            alert(`Thank you for your order! Total: $${cartTotal.toFixed(2)}`);
            
            // Reset cart
            cartCount = 0;
            cartTotal = 0;
            cartItems = [];
            document.getElementById('cart-count').textContent = '0';
            updateCartDisplay();
            
            // Navigate to home page
            pageContents.forEach(content => content.classList.remove('active'));
            document.getElementById('home-page').classList.add('active');
            navLinks.forEach(navLink => navLink.classList.remove('active'));
            document.querySelector('.nav-link[data-page="home"]').classList.add('active');
        });
    }
});