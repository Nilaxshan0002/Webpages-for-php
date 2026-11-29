<?php
// Include database configuration
require_once 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Development Consultant Services</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container navbar">
            <a href="#" class="logo">AppDev Consultants</a>
            <ul class="nav-links">
                <li><a href="#services">Services</a></li>
                <li><a href="#process">Process</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <header>
        <div class="container">
            <h1>App Development Consultant Services</h1>
            <p>We transform your innovative ideas into powerful digital solutions. Our expert team delivers cutting-edge applications tailored to your business needs, ensuring seamless performance across all platforms.</p>
        </div>
    </header>

    <div class="container">
        <div class="divider"></div>

        <section class="cta-section">
            <h2>START A PROJECT TODAY</h2>
            <p>Ready to bring your app idea to life? Let's collaborate to create something extraordinary that will elevate your business and engage your audience.</p>
            <a href="#contact" class="cta-button">Get Started</a>
        </section>

        <div class="divider"></div>

        <section id="services" class="services-section">
            <h2>Technologies We Excel In</h2>
            <div class="services-grid">
                <div class="service-card">
                    <h3>Algola</h3>
                    <p>Advanced search and discovery solutions powered by Algola's powerful algorithms for superior user experiences.</p>
                </div>
                <div class="service-card">
                    <h3>Kopa</h3>
                    <p>Efficient resource sharing and collaborative platforms using Kopa's innovative framework.</p>
                </div>
                <div class="service-card">
                    <h3>Object-Oriented Design</h3>
                    <p>Object-oriented design principles applied to create robust, maintainable, and scalable applications.</p>
                </div>
                <div class="service-card">
                    <h3>Scoop Odemy</h3>
                    <p>Interactive learning platforms and educational technology solutions with Scoop Odemy integration.</p>
                </div>
                <div class="service-card">
                    <h3>AWS</h3>
                    <p>Cloud infrastructure and scalable hosting solutions using Amazon Web Services for optimal performance.</p>
                </div>
                <div class="service-card">
                    <h3>Stripe</h3>
                    <p>Secure payment processing and e-commerce solutions integrated with Stripe's reliable platform.</p>
                </div>
            </div>
        </section>

        <section id="process" class="checklist-section">
            <h2>Our Development Process</h2>
            <ul class="checklist">
                <li><input type="checkbox" id="item1"><label for="item1">Initial Consultation & Requirements Gathering</label></li>
                <li><input type="checkbox" id="item2"><label for="item2">Project Planning & Timeline Development</label></li>
                <li><input type="checkbox" id="item3"><label for="item3">UI/UX Design & Prototyping</label></li>
                <li><input type="checkbox" id="item4"><label for="item4">Development Phase & Regular Updates</label></li>
                <li><input type="checkbox" id="item5"><label for="item5">Quality Assurance & Testing</label></li>
                <li><input type="checkbox" id="item6"><label for="item6">Deployment & Launch Assistance</label></li>
                <li><input type="checkbox" id="item7"><label for="item7">Post-Launch Support & Maintenance</label></li>
            </ul>
        </section>

        <section id="contact" class="contact-section">
            <h2>Get In Touch</h2>
            <form class="contact-form" method="POST" action="process_form.php">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="service">Service Interested In</label>
                    <select id="service" name="service" required>
                        <option value="">Select a service</option>
                        <option value="algola">Algola</option>
                        <option value="kopa">Kopa</option>
                        <option value="oo">Object-Oriented Design</option>
                        <option value="scoop-odemy">Scoop Odemy</option>
                        <option value="aws">AWS</option>
                        <option value="stripe">Stripe</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="message">Project Details</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit" name="submit" class="submit-btn">Submit Project Request</button>
            </form>
        </section>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 App Development Consultant Services. All rights reserved.</p>
            <div class="social-links">
                <a href="#">📱</a>
                <a href="#">💻</a>
                <a href="#">📧</a>
            </div>
            <p>Contact us: info@appdevconsultants.com | +1 (555) 123-4567</p>
        </div>
    </footer>

    <div class="notification" id="notification">
        Thank you for your message! We'll get back to you soon.
    </div>

    <script src="script.js"></script>
</body>
</html>