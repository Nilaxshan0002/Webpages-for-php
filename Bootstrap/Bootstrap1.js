// Simple form submission handler
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            this.submit();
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
                    top: targetElement.offsetTop - 70,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar background change on scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('shadow');
        } else {
            navbar.classList.remove('shadow');
        }
    });
    
    // Purchase modal functionality
    const purchaseModal = document.getElementById('purchaseModal');
    if (purchaseModal) {
        purchaseModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const plan = button.getAttribute('data-plan');
            document.getElementById('selectedPlan').textContent = plan;
            document.getElementById('purchasePlan').value = plan;
        });
    }
    
    // Policy modal functionality
    const policyModal = document.getElementById('policyModal');
    if (policyModal) {
        policyModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const policy = button.getAttribute('data-policy');
            
            if (policy === 'privacy') {
                document.getElementById('policyModalTitle').textContent = 'Privacy Policy';
                document.getElementById('privacyPolicy').style.display = 'block';
                document.getElementById('termsPolicy').style.display = 'none';
            } else if (policy === 'terms') {
                document.getElementById('policyModalTitle').textContent = 'Terms of Service';
                document.getElementById('privacyPolicy').style.display = 'none';
                document.getElementById('termsPolicy').style.display = 'block';
            }
        });
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});