// Navigation toggle
const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-menu");

hamburger.addEventListener("click", () => {
    hamburger.classList.toggle("active");
    navMenu.classList.toggle("active");
});

document.querySelectorAll(".nav-link").forEach(n => n.addEventListener("click", () => {
    hamburger.classList.remove("active");
    navMenu.classList.remove("active");
}));

// Header scroll effect
window.addEventListener("scroll", () => {
    const header = document.getElementById("header");
    if (window.scrollY > 50) {
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }
});

// Form submission handling
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Send form data using Fetch API
    fetch('process-form.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, "success");
            this.reset();
        } else {
            showNotification(data.message, "error");
        }
    })
    .catch(error => {
        showNotification("An error occurred. Please try again.", "error");
    });
});

document.getElementById("feedbackForm").addEventListener("submit", function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Send form data using Fetch API
    fetch('process-feedback.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, "success");
            this.reset();
        } else {
            showNotification(data.message, "error");
        }
    })
    .catch(error => {
        showNotification("An error occurred. Please try again.", "error");
    });
});

// Notification function
function showNotification(message, type = "success") {
    const notification = document.getElementById("notification");
    notification.textContent = message;
    notification.className = "notification";
    
    if (type === "error") {
        notification.classList.add("error");
    }
    
    notification.classList.add("show");
    
    setTimeout(() => {
        notification.classList.remove("show");
    }, 3000);
}

// Smooth scrolling for anchor links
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

// Service Modal functionality
const modal = document.getElementById("serviceModal");
const modalContent = document.getElementById("modalContent");
const closeModal = document.querySelector(".close");

// Service details data
const serviceDetails = {
    "web-development": {
        title: "Web Development",
        description: "We specialize in creating responsive, modern websites using the latest technologies. Our web development services include front-end and back-end development, CMS integration, and e-commerce solutions.",
        features: ["Responsive Design", "CMS Integration", "E-commerce Solutions", "SEO Friendly", "Fast Loading"],
        icon: "fas fa-code"
    },
    "ui-design": {
        title: "UI/UX Design",
        description: "Our designers create intuitive and beautiful interfaces that enhance user experience and engagement. We focus on creating designs that are both aesthetically pleasing and highly functional.",
        features: ["User Research", "Wireframing", "Prototyping", "Visual Design", "Usability Testing"],
        icon: "fas fa-paint-brush"
    },
    "mobile-apps": {
        title: "Mobile Apps",
        description: "We develop cross-platform mobile applications that work seamlessly on both iOS and Android devices. Our apps are designed to provide excellent user experiences and meet business objectives.",
        features: ["Cross-Platform Development", "Native iOS & Android", "API Integration", "App Store Deployment", "Maintenance & Support"],
        icon: "fas fa-mobile-alt"
    },
    "seo": {
        title: "SEO Optimization",
        description: "Improve your website's visibility on search engines with our comprehensive SEO strategies. We use white-hat techniques to help you rank higher and attract more organic traffic.",
        features: ["Keyword Research", "On-Page SEO", "Technical SEO", "Content Strategy", "Performance Analytics"],
        icon: "fas fa-search"
    },
    "ecommerce": {
        title: "E-Commerce",
        description: "We build secure and scalable e-commerce solutions to help you sell products online effectively. Our solutions are designed to convert visitors into customers and grow your business.",
        features: ["Shopping Cart", "Payment Gateway", "Inventory Management", "Order Processing", "Customer Management"],
        icon: "fas fa-shopping-cart"
    },
    "cloud": {
        title: "Cloud Solutions",
        description: "Leverage the power of cloud computing with our customized cloud infrastructure solutions. We help businesses migrate to the cloud and optimize their cloud resources.",
        features: ["Cloud Migration", "Server Management", "Database Administration", "Security & Backup", "Cost Optimization"],
        icon: "fas fa-cloud"
    }
};

// Open modal when service card is clicked
document.querySelectorAll(".service-card, .footer-links a[data-service]").forEach(element => {
    element.addEventListener("click", function() {
        const serviceId = this.getAttribute("data-service");
        if (serviceId && serviceDetails[serviceId]) {
            const service = serviceDetails[serviceId];
            
            modalContent.innerHTML = `
                <h2>${service.title}</h2>
                <p>${service.description}</p>
                <h3>What We Offer:</h3>
                <ul>
                    ${service.features.map(feature => `<li>${feature}</li>`).join('')}
                </ul>
                <button class="btn" style="margin-top: 20px;">Get This Service</button>
            `;
            
            modal.style.display = "block";
            
            // Add event listener to the button in the modal
            modalContent.querySelector("button").addEventListener("click", function() {
                modal.style.display = "none";
                window.location.href = "#contact";
            });
        }
    });
});

// Close modal when X is clicked
closeModal.addEventListener("click", function() {
    modal.style.display = "none";
});

// Close modal when clicking outside the modal content
window.addEventListener("click", function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
});