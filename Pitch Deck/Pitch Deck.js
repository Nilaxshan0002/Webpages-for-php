document.addEventListener('DOMContentLoaded', function() {
    const ctaButton = document.getElementById('main-cta');
    const templateButtons = document.querySelectorAll('.template-button');
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-content">
            <h2>Template Selected</h2>
            <p id="modal-message">You have selected a template.</p>
            <button class="close-modal">Close</button>
        </div>
    `;
    document.body.appendChild(modal);
    
    const modalMessage = document.getElementById('modal-message');
    const closeModal = document.querySelector('.close-modal');
    
    // CTA button animation
    ctaButton.addEventListener('click', function() {
        showModal('Thank you for your interest! Our template collection will help you create an impressive pitch deck.');
    });
    
    // Template buttons functionality
    templateButtons.forEach(button => {
        button.addEventListener('click', function() {
            const templateName = this.parentElement.querySelector('h3').textContent;
            const templateType = this.getAttribute('data-template');
            
            // Send data to PHP (in a real application, this would be an AJAX request)
            logTemplateSelection(templateType, templateName);
            
            showModal(`You selected the "${templateName}" template! This template is perfect for ${getTemplateDescription(templateType)}.`);
        });
    });
    
    // Close modal functionality
    closeModal.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    // Animate elements on scroll
    const animateOnScroll = function() {
        const features = document.querySelectorAll('.feature-card');
        const templates = document.querySelectorAll('.template-card');
        
        features.forEach(feature => {
            const featurePosition = feature.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (featurePosition < screenPosition) {
                feature.style.opacity = 1;
                feature.style.transform = 'translateY(0)';
            }
        });
        
        templates.forEach(template => {
            const templatePosition = template.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (templatePosition < screenPosition) {
                template.style.opacity = 1;
                template.style.transform = 'scale(1)';
            }
        });
    };
    
    // Initialize styles for animation
    document.querySelectorAll('.feature-card, .template-card').forEach(item => {
        item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        item.style.opacity = 0;
    });
    
    document.querySelectorAll('.feature-card').forEach(item => {
        item.style.transform = 'translateY(50px)';
    });
    
    document.querySelectorAll('.template-card').forEach(item => {
        item.style.transform = 'scale(0.9)';
    });
    
    window.addEventListener('scroll', animateOnScroll);
    // Initial call in case elements are already in view
    animateOnScroll();
    
    // Helper functions
    function showModal(message) {
        modalMessage.textContent = message;
        modal.style.display = 'flex';
    }
    
    function getTemplateDescription(templateType) {
        const descriptions = {
            'startup': 'startups seeking investment',
            'sales': 'enterprise sales proposals',
            'product': 'product launch presentations'
        };
        
        return descriptions[templateType] || 'various business needs';
    }
    
    function logTemplateSelection(templateType, templateName) {
        // In a real application, this would be an AJAX call to a PHP script
        console.log(`Template selected: ${templateType} - ${templateName}`);
        
        // Simulate sending data to PHP
        fetch('log_selection.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                template: templateType,
                name: templateName,
                timestamp: new Date().toISOString()
            })
        })
        .catch(error => console.error('Error logging selection:', error));
    }
});