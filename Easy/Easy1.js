// DOM Elements
const getStartedBtn = document.getElementById('getStartedBtn');
const getStartedModal = document.getElementById('getStartedModal');
const closeModal = document.querySelector('.close-modal');
const contactForm = document.getElementById('contactForm');
const signupForm = document.getElementById('signupForm');
const loginForm = document.getElementById('loginForm');
const notification = document.getElementById('notification');
const logoutBtn = document.getElementById('logoutBtn');
const saveWebsiteBtn = document.getElementById('saveWebsiteBtn');
const previewWebsiteBtn = document.getElementById('previewWebsiteBtn');
const publishWebsiteBtn = document.getElementById('publishWebsiteBtn');

// State management
let currentUser = null;
let currentWebsite = null;
let isLoggedIn = false;

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    checkAuthStatus();
    initEventListeners();
    initBuilder();
});

// Check if user is logged in
function checkAuthStatus() {
    // In a real app, this would check with the server
    const userData = localStorage.getItem('user');
    if (userData) {
        currentUser = JSON.parse(userData);
        isLoggedIn = true;
        updateUIForAuthState();
    }
}

// Update UI based on authentication state
function updateUIForAuthState() {
    const authElements = document.querySelectorAll('.auth-only');
    const unauthElements = document.querySelectorAll('.unauth-only');
    const userMenu = document.getElementById('userMenu');
    const usernameSpan = document.getElementById('usernameSpan');
    
    if (isLoggedIn && currentUser) {
        authElements.forEach(el => el.style.display = 'block');
        unauthElements.forEach(el => el.style.display = 'none');
        if (usernameSpan) usernameSpan.textContent = currentUser.username;
        if (userMenu) userMenu.style.display = 'flex';
        
        // Load user's websites if on dashboard
        if (document.getElementById('websitesGrid')) {
            loadUserWebsites();
        }
    } else {
        authElements.forEach(el => el.style.display = 'none');
        unauthElements.forEach(el => el.style.display = 'block');
        if (userMenu) userMenu.style.display = 'none';
        
        // Redirect to home if on protected pages
        if (window.location.pathname.includes('dashboard') || 
            window.location.pathname.includes('builder')) {
            window.location.href = 'index.php';
        }
    }
}

// Initialize event listeners
function initEventListeners() {
    // Auth modals
    if (getStartedBtn) {
        getStartedBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showModal('getStartedModal');
        });
    }
    
    if (closeModal) {
        closeModal.addEventListener('click', function() {
            hideModal('getStartedModal');
        });
    }
    
    // Close modal when clicking outside
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.style.display = 'none';
            });
        }
    });
    
    // Form submissions
    if (signupForm) {
        signupForm.addEventListener('submit', handleSignup);
    }
    
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    if (contactForm) {
        contactForm.addEventListener('submit', handleContact);
    }
    
    // Logout
    if (logoutBtn) {
        logoutBtn.addEventListener('click', handleLogout);
    }
    
    // Builder actions
    if (saveWebsiteBtn) {
        saveWebsiteBtn.addEventListener('click', saveWebsite);
    }
    
    if (previewWebsiteBtn) {
        previewWebsiteBtn.addEventListener('click', previewWebsite);
    }
    
    if (publishWebsiteBtn) {
        publishWebsiteBtn.addEventListener('click', publishWebsite);
    }
    
    // Template selection
    const templateButtons = document.querySelectorAll('.template-select');
    templateButtons.forEach(button => {
        button.addEventListener('click', function() {
            const templateId = this.getAttribute('data-template');
            selectTemplate(templateId);
        });
    });
    
    // Smooth scrolling for navigation links
    document.querySelectorAll('nav a, .footer-column a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            if (this.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
}

// Initialize the website builder
function initBuilder() {
    if (!document.querySelector('.builder-container')) return;
    
    // Initialize drag and drop functionality
    initDragAndDrop();
    
    // Initialize element properties panel
    initPropertiesPanel();
    
    // Load template if editing existing website
    const urlParams = new URLSearchParams(window.location.search);
    const websiteId = urlParams.get('id');
    
    if (websiteId) {
        loadWebsite(websiteId);
    }
}

// Initialize drag and drop
function initDragAndDrop() {
    const elements = document.querySelectorAll('.element-item');
    const canvas = document.getElementById('websiteCanvas');
    
    elements.forEach(element => {
        element.setAttribute('draggable', true);
        
        element.addEventListener('dragstart', function(e) {
            e.dataTransfer.setData('text/plain', this.getAttribute('data-type'));
        });
    });
    
    canvas.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('drag-over');
    });
    
    canvas.addEventListener('dragleave', function() {
        this.classList.remove('drag-over');
    });
    
    canvas.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('drag-over');
        
        const elementType = e.dataTransfer.getData('text/plain');
        addElementToCanvas(elementType, e.clientX, e.clientY);
    });
}

// Add element to canvas
function addElementToCanvas(type, x, y) {
    const canvas = document.getElementById('websiteCanvas');
    const element = createElement(type);
    
    // Position the element near the drop coordinates
    const rect = canvas.getBoundingClientRect();
    element.style.position = 'absolute';
    element.style.left = (x - rect.left - 50) + 'px';
    element.style.top = (y - rect.top - 20) + 'px';
    
    canvas.appendChild(element);
    
    // Select the new element
    selectElement(element);
}

// Create a new element
function createElement(type) {
    const element = document.createElement('div');
    element.className = 'canvas-element';
    element.setAttribute('data-type', type);
    
    switch(type) {
        case 'heading':
            element.innerHTML = '<h2>New Heading</h2>';
            element.contentEditable = true;
            break;
        case 'paragraph':
            element.innerHTML = '<p>Click to edit this paragraph text.</p>';
            element.contentEditable = true;
            break;
        case 'image':
            element.innerHTML = '<div class="element-placeholder"><i class="fas fa-image"></i><span>Image</span></div>';
            break;
        case 'button':
            element.innerHTML = '<button class="element-button">Click Me</button>';
            break;
        default:
            element.innerHTML = `<div>${type} element</div>`;
    }
    
    // Make element draggable within canvas
    element.draggable = true;
    element.addEventListener('dragstart', function(e) {
        e.stopPropagation();
    });
    
    // Select element on click
    element.addEventListener('click', function(e) {
        e.stopPropagation();
        selectElement(this);
    });
    
    return element;
}

// Select an element
function selectElement(element) {
    // Deselect all elements
    document.querySelectorAll('.canvas-element').forEach(el => {
        el.classList.remove('selected');
    });
    
    // Select clicked element
    element.classList.add('selected');
    
    // Update properties panel
    updatePropertiesPanel(element);
}

// Initialize properties panel
function initPropertiesPanel() {
    // Add event listeners to property inputs
    const propertyInputs = document.querySelectorAll('.property-item input, .property-item select, .property-item textarea');
    propertyInputs.forEach(input => {
        input.addEventListener('change', function() {
            applyPropertyChange(this);
        });
    });
}

// Update properties panel based on selected element
function updatePropertiesPanel(element) {
    const propsPanel = document.querySelector('.properties-panel');
    if (!propsPanel) return;
    
    // Show appropriate properties based on element type
    const type = element.getAttribute('data-type');
    const propertyGroups = propsPanel.querySelectorAll('.property-group');
    
    propertyGroups.forEach(group => {
        group.style.display = 'none';
    });
    
    // Show common properties
    document.getElementById('positionProperties').style.display = 'block';
    
    // Show type-specific properties
    switch(type) {
        case 'heading':
            document.getElementById('textProperties').style.display = 'block';
            document.getElementById('headingProperties').style.display = 'block';
            break;
        case 'paragraph':
            document.getElementById('textProperties').style.display = 'block';
            break;
        case 'image':
            document.getElementById('imageProperties').style.display = 'block';
            break;
        case 'button':
            document.getElementById('buttonProperties').style.display = 'block';
            document.getElementById('textProperties').style.display = 'block';
            break;
    }
    
    // Set current values
    setPropertyValue('elementWidth', element.offsetWidth + 'px');
    setPropertyValue('elementHeight', element.offsetHeight + 'px');
    setPropertyValue('elementX', element.style.left || '0px');
    setPropertyValue('elementY', element.style.top || '0px');
    
    if (type === 'heading' || type === 'paragraph') {
        setPropertyValue('textContent', element.textContent);
        setPropertyValue('textColor', getComputedStyle(element).color);
        setPropertyValue('fontSize', getComputedStyle(element).fontSize);
        setPropertyValue('fontFamily', getComputedStyle(element).fontFamily);
        
        if (type === 'heading') {
            const headingLevel = element.querySelector('h1, h2, h3, h4, h5, h6');
            setPropertyValue('headingLevel', headingLevel ? headingLevel.tagName.toLowerCase() : 'h2');
        }
    }
}

// Set property value in the panel
function setPropertyValue(propertyId, value) {
    const input = document.getElementById(propertyId);
    if (input) input.value = value;
}

// Apply property changes to selected element
function applyPropertyChange(input) {
    const selectedElement = document.querySelector('.canvas-element.selected');
    if (!selectedElement) return;
    
    const property = input.id;
    const value = input.value;
    
    switch(property) {
        case 'elementWidth':
            selectedElement.style.width = value;
            break;
        case 'elementHeight':
            selectedElement.style.height = value;
            break;
        case 'elementX':
            selectedElement.style.left = value;
            break;
        case 'elementY':
            selectedElement.style.top = value;
            break;
        case 'textContent':
            selectedElement.textContent = value;
            break;
        case 'textColor':
            selectedElement.style.color = value;
            break;
        case 'fontSize':
            selectedElement.style.fontSize = value;
            break;
        case 'fontFamily':
            selectedElement.style.fontFamily = value;
            break;
        case 'headingLevel':
            const newHeading = document.createElement(value);
            newHeading.textContent = selectedElement.textContent;
            selectedElement.innerHTML = '';
            selectedElement.appendChild(newHeading);
            break;
    }
}

// Handle signup form submission
function handleSignup(e) {
    e.preventDefault();
    
    const formData = new FormData(signupForm);
    const username = formData.get('username');
    const email = formData.get('email');
    const password = formData.get('password');
    
    // Simple validation
    if (!username || !email || !password) {
        showNotification('Please fill all fields', 'error');
        return;
    }
    
    // Simulate API call
    setTimeout(() => {
        // In a real app, this would be an actual API call
        const userData = {
            id: Math.floor(Math.random() * 1000),
            username: username,
            email: email
        };
        
        localStorage.setItem('user', JSON.stringify(userData));
        currentUser = userData;
        isLoggedIn = true;
        
        updateUIForAuthState();
        hideModal('getStartedModal');
        showNotification('Account created successfully!');
        
        // Redirect to dashboard
        window.location.href = 'dashboard.php';
    }, 1000);
}

// Handle login form submission
function handleLogin(e) {
    e.preventDefault();
    
    const formData = new FormData(loginForm);
    const username = formData.get('username');
    const password = formData.get('password');
    
    // Simple validation
    if (!username || !password) {
        showNotification('Please fill all fields', 'error');
        return;
    }
    
    // Simulate API call
    setTimeout(() => {
        // In a real app, this would be an actual API call
        const userData = {
            id: Math.floor(Math.random() * 1000),
            username: username,
            email: username + '@example.com'
        };
        
        localStorage.setItem('user', JSON.stringify(userData));
        currentUser = userData;
        isLoggedIn = true;
        
        updateUIForAuthState();
        hideModal('loginModal');
        showNotification('Logged in successfully!');
        
        // Redirect to dashboard
        window.location.href = 'dashboard.php';
    }, 1000);
}

// Handle contact form submission
function handleContact(e) {
    e.preventDefault();
    
    const formData = new FormData(contactForm);
    const name = formData.get('name');
    const email = formData.get('email');
    const message = formData.get('message');
    
    // Simple validation
    if (!name || !email || !message) {
        showNotification('Please fill all fields', 'error');
        return;
    }
    
    // Simulate form submission
    setTimeout(function() {
        contactForm.reset();
        showNotification('Your message has been sent successfully!');
    }, 500);
}

// Handle logout
function handleLogout() {
    localStorage.removeItem('user');
    currentUser = null;
    isLoggedIn = false;
    updateUIForAuthState();
    showNotification('Logged out successfully');
    
    // Redirect to home
    window.location.href = 'index.php';
}

// Load user's websites
function loadUserWebsites() {
    // Simulate API call
    setTimeout(() => {
        const websites = [
            { id: 1, name: 'My Business Site', description: 'Company website', updated: '2023-10-15' },
            { id: 2, name: 'Personal Portfolio', description: 'Showcasing my work', updated: '2023-09-22' }
        ];
        
        const websitesGrid = document.getElementById('websitesGrid');
        if (websitesGrid) {
            websitesGrid.innerHTML = '';
            
            websites.forEach(website => {
                const websiteCard = document.createElement('div');
                websiteCard.className = 'website-card';
                websiteCard.innerHTML = `
                    <div class="website-thumb">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="website-details">
                        <h3>${website.name}</h3>
                        <p>${website.description}</p>
                        <p><small>Last updated: ${website.updated}</small></p>
                        <div class="website-actions">
                            <button class="btn" onclick="editWebsite(${website.id})">Edit</button>
                            <button class="btn btn-outline" onclick="previewWebsite(${website.id})">Preview</button>
                        </div>
                    </div>
                `;
                websitesGrid.appendChild(websiteCard);
            });
        }
    }, 500);
}

// Select a template
function selectTemplate(templateId) {
    // Simulate API call to get template
    setTimeout(() => {
        showNotification(`Template ${templateId} selected`);
        
        // Redirect to builder with template
        window.location.href = `builder.php?template=${templateId}`;
    }, 500);
}

// Save website
function saveWebsite() {
    if (!currentUser) {
        showNotification('Please log in to save your website', 'error');
        return;
    }
    
    // Get website data from canvas
    const websiteData = {
        name: document.getElementById('websiteName').value || 'Untitled Website',
        content: getWebsiteContent()
    };
    
    // Simulate API call
    setTimeout(() => {
        showNotification('Website saved successfully!');
    }, 500);
}

// Get website content from canvas
function getWebsiteContent() {
    const canvas = document.getElementById('websiteCanvas');
    const elements = canvas.querySelectorAll('.canvas-element');
    const content = [];
    
    elements.forEach(element => {
        content.push({
            type: element.getAttribute('data-type'),
            content: element.innerHTML,
            style: {
                left: element.style.left,
                top: element.style.top,
                width: element.style.width,
                height: element.style.height
            }
        });
    });
    
    return content;
}

// Preview website
function previewWebsite() {
    const websiteData = getWebsiteContent();
    localStorage.setItem('websitePreview', JSON.stringify(websiteData));
    
    // Open preview in new tab
    window.open('preview.php', '_blank');
}

// Publish website
function publishWebsite() {
    if (!currentUser) {
        showNotification('Please log in to publish your website', 'error');
        return;
    }
    
    // Simulate publishing process
    showNotification('Publishing your website...');
    
    setTimeout(() => {
        showNotification('Website published successfully!');
    }, 2000);
}

// Load website for editing
function loadWebsite(websiteId) {
    // Simulate API call
    setTimeout(() => {
        showNotification(`Loading website ${websiteId}`);
        
        // In a real app, this would load actual content from the server
        const sampleContent = [
            {
                type: 'heading',
                content: '<h2>Welcome to My Website</h2>',
                style: { left: '100px', top: '50px' }
            },
            {
                type: 'paragraph',
                content: '<p>This is a sample website created with our easy website builder.</p>',
                style: { left: '100px', top: '120px' }
            }
        ];
        
        renderWebsiteContent(sampleContent);
    }, 500);
}

// Render website content on canvas
function renderWebsiteContent(content) {
    const canvas = document.getElementById('websiteCanvas');
    canvas.innerHTML = '';
    
    content.forEach(item => {
        const element = createElement(item.type);
        element.innerHTML = item.content;
        
        if (item.style) {
            element.style.left = item.style.left || '0px';
            element.style.top = item.style.top || '0px';
            element.style.width = item.style.width || 'auto';
            element.style.height = item.style.height || 'auto';
        }
        
        canvas.appendChild(element);
    });
}

// Show modal
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'flex';
}

// Hide modal
function hideModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'none';
}

// Show notification
function showNotification(message, type = 'success') {
    notification.textContent = message;
    notification.className = 'notification';
    
    if (type === 'error') {
        notification.classList.add('error');
    }
    
    notification.classList.add('show');
    
    // Hide notification after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Edit website
function editWebsite(websiteId) {
    window.location.href = `builder.php?id=${websiteId}`;
}

// Global functions for HTML onclick attributes
window.editWebsite = editWebsite;
window.previewWebsite = previewWebsite;