// Mobile Menu Toggle
const menuBtn = document.querySelector('.mobile-menu-btn');
const navLinks = document.querySelector('.nav-links');

menuBtn.addEventListener('click', () => {
    navLinks.classList.toggle('active');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
    });
});

// Job Filter Functionality
const keywordFilter = document.getElementById('keywords');
const locationFilter = document.getElementById('location');
const categoryFilter = document.getElementById('category');
const experienceFilter = document.getElementById('experience');
const jobCards = document.querySelectorAll('.job-card');

const filterJobs = () => {
    const keywordValue = keywordFilter.value.toLowerCase();
    const locationValue = locationFilter.value.toLowerCase();
    const categoryValue = categoryFilter.value;
    const experienceValue = experienceFilter.value;
    
    jobCards.forEach(card => {
        const title = card.querySelector('h3').textContent.toLowerCase();
        const location = card.querySelector('.job-meta span').textContent.toLowerCase();
        const description = card.querySelector('p').textContent.toLowerCase();
        
        const matchesKeyword = title.includes(keywordValue) || description.includes(keywordValue);
        const matchesLocation = location.includes(locationValue);
        
        if ((keywordValue === '' || matchesKeyword) && 
            (locationValue === '' || matchesLocation)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
};

keywordFilter.addEventListener('input', filterJobs);
locationFilter.addEventListener('input', filterJobs);
categoryFilter.addEventListener('change', filterJobs);
experienceFilter.addEventListener('change', filterJobs);

// Newsletter Form Submission
const newsletterForm = document.getElementById('newsletterForm');

newsletterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const email = newsletterForm.querySelector('input').value;
    alert(`Thank you for subscribing with: ${email}`);
    newsletterForm.reset();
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
                top: targetElement.offsetTop - 100,
                behavior: 'smooth'
            });
        }
    });
});

// Application form handling
document.querySelectorAll('.apply-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('applicationModal').style.display = 'flex';
    });
});

document.getElementById('applicationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Application submitted successfully!');
    document.getElementById('applicationModal').style.display = 'none';
});

// Close modal when clicking outside
document.getElementById('applicationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});