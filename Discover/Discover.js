// Navigation functionality
const navLinks = document.querySelectorAll('.nav-links a');
const contentDisplay = document.getElementById('content-display');

navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const section = link.getAttribute('data-section');
        showSection(section);
        
        // Update active state
        navLinks.forEach(l => l.parentElement.classList.remove('active'));
        link.parentElement.classList.add('active');
    });
});

// Filter tags functionality
const filterTags = document.querySelectorAll('.filter-tag');

filterTags.forEach(tag => {
    tag.addEventListener('click', () => {
        // Remove active class from all tags
        filterTags.forEach(t => t.classList.remove('active'));
        
        // Add active class to clicked tag
        tag.classList.add('active');
        
        const filter = tag.getAttribute('data-filter');
        filterContent(filter);
    });
});

// Button functionality
document.getElementById('explore-button').addEventListener('click', () => {
    showSection('sections');
});

document.getElementById('demo-button').addEventListener('click', () => {
    alert('Demo view would be displayed here. In a real application, this would show a live demo.');
});

document.getElementById('submit-button').addEventListener('click', () => {
    alert('Submit form would appear here. In a real application, this would open a submission form.');
});

// Feature cards functionality
const featureCards = document.querySelectorAll('.feature-card');

featureCards.forEach(card => {
    card.addEventListener('click', () => {
        const id = card.getAttribute('id');
        alert(`You clicked on the ${id.replace('-', ' ')}. In a real application, this would show more details.`);
    });
});

// Social media links functionality
const socialLinks = document.querySelectorAll('.social-links a');

socialLinks.forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const platform = link.querySelector('i').className.replace('fab fa-', '');
        alert(`This would navigate to our ${platform} page. In a real application, this would link to our social media profile.`);
    });
});

// Form submission
document.getElementById('subscribe-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const email = e.target.querySelector('input').value;
    
    // In a real application, this would send the email to a server
    alert('Thank you for subscribing with: ' + email);
    e.target.reset();
});

// Function to show section content
function showSection(section) {
    let content = '';
    
    switch(section) {
        case 'home':
            content = '<h2>Home Section</h2><p>Welcome to our website sections library. Browse our collection of curated designs.</p>';
            break;
        case 'sections':
            content = '<h2>Website Sections</h2><p>Explore our collection of hero sections, feature sections, CTAs, and more.</p>';
            break;
        case 'hover-effects':
            content = '<h2>Hover Effects</h2><p>Discover beautiful hover effects to make your website more interactive.</p>';
            break;
        case 'svg':
            content = '<h2>SVG Library</h2><p>Browse our extensive collection of SVG graphics and illustrations.</p>';
            break;
        case 'sponsor':
            content = '<h2>Sponsorship</h2><p>Learn about our sponsorship opportunities and how to support our project.</p>';
            break;
        case 'more':
            content = '<h2>More Resources</h2><p>Find additional resources, tutorials, and documentation.</p>';
            break;
        default:
            content = '<h2>Welcome</h2><p>Select a section from the navigation to explore our library.</p>';
    }
    
    contentDisplay.innerHTML = `<div class="section-content animated">${content}</div>`;
}

// Function to filter content
function filterContent(filter) {
    let content = '';
    
    switch(filter) {
        case 'all':
            content = '<h2>All Sections</h2><p>Displaying all available website sections.</p>';
            break;
        case 'hero':
            content = '<h2>Hero Sections</h2><p>Browse our collection of attention-grabbing hero sections.</p>';
            break;
        case 'feature':
            content = '<h2>Feature Sections</h2><p>Explore feature sections that highlight your product benefits.</p>';
            break;
        case 'cta':
            content = '<h2>CTA Sections</h2><p>Find effective call-to-action sections to convert your visitors.</p>';
            break;
        case 'footer':
            content = '<h2>Footer Designs</h2><p>Discover well-designed footer sections for your website.</p>';
            break;
        case 'testimonial':
            content = '<h2>Testimonial Sections</h2><p>Showcase customer testimonials with these beautiful designs.</p>';
            break;
        case 'blog':
            content = '<h2>Blog Sections</h2><p>Find perfect sections for displaying your blog content.</p>';
            break;
        case 'navbar':
            content = '<h2>Navigation Bars</h2><p>Explore responsive and stylish navigation designs.</p>';
            break;
        default:
            content = `<h2>${filter.charAt(0).toUpperCase() + filter.slice(1)} Designs</h2><p>Browse our ${filter} style website sections.</p>`;
    }
    
    contentDisplay.innerHTML = `<div class="section-content animated">${content}</div>`;
}

// Animation on scroll
document.addEventListener('DOMContentLoaded', function() {
    const animatedElements = document.querySelectorAll('.animated');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = 1;
            }
        });
    }, { threshold: 0.1 });
    
    animatedElements.forEach(element => {
        element.style.opacity = 0;
        element.style.transition = 'opacity 0.8s ease-in-out';
        observer.observe(element);
    });
});