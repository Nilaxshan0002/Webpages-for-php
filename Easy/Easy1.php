<?php
require_once 'auth.php';
require_once 'templates.php';

// Handle logout
if (isset($_GET['logout'])) {
    logoutUser();
    header('Location: index.php');
    exit;
}

// Get all templates for display
$templates = getAllTemplates();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easy Website Builder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-rocket"></i> EASY WEBSITE BUILDER
            </div>
            <nav>
                <ul>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#templates">Templates</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#contact">Contact</a></li>
                    
                    <?php if (isLoggedIn()): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <div class="user-menu" id="userMenu" style="display: <?php echo isLoggedIn() ? 'flex' : 'none'; ?>">
                <span id="usernameSpan"><?php echo $_SESSION['username'] ?? ''; ?></span>
                <a href="?logout=true" class="btn btn-outline" id="logoutBtn">Logout</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Create Stunning Websites Without Coding</h1>
            <p>Our easy-to-use website builder helps you create professional websites in minutes. No technical skills required - just drag, drop, and publish!</p>
            
            <?php if (!isLoggedIn()): ?>
                <a href="#" class="btn" id="getStartedBtn">Get Started Now</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container" id="features">
        <div class="section-title">
            <h2>Powerful Features</h2>
            <p>Everything you need to create a beautiful website that stands out</p>
        </div>
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Responsive Design</h3>
                <p>Your website will look great on any device - desktop, tablet, or mobile.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-paint-brush"></i></div>
                <h3>Drag & Drop Editor</h3>
                <p>Easily customize your site with our intuitive drag and drop interface.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                <h3>SEO Tools</h3>
                <p>Optimize your website for search engines with our built-in SEO tools.</p>
            </div>
        </div>
    </section>

    <!-- Templates Section -->
    <section class="container" id="templates">
        <div class="section-title">
            <h2>Beautiful Templates</h2>
            <p>Choose from dozens of professionally designed templates</p>
        </div>
        <div class="template-gallery">
            <?php foreach ($templates as $template): ?>
                <div class="template-card">
                    <div class="template-img">
                        <img src="<?php echo $template['thumbnail']; ?>" alt="<?php echo $template['name']; ?> Template">
                    </div>
                    <div class="template-content">
                        <h3><?php echo $template['name']; ?></h3>
                        <p>Perfect for <?php echo strtolower($template['category']); ?> websites.</p>
                        <?php if (isLoggedIn()): ?>
                            <a href="builder.php?template=<?php echo $template['id']; ?>" class="btn">Use Template</a>
                        <?php else: ?>
                            <button class="btn template-select" data-template="<?php echo $template['id']; ?>">Use Template</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="container" id="pricing">
        <div class="section-title">
            <h2>Simple Pricing</h2>
            <p>Choose the plan that works best for you</p>
        </div>
        <div class="pricing">
            <div class="pricing-cards">
                <div class="pricing-card">
                    <h3>Basic</h3>
                    <div class="price">$9<span>/month</span></div>
                    <ul class="pricing-features">
                        <li>1 Website</li>
                        <li>10 GB Storage</li>
                        <li>Basic Support</li>
                        <li>Free Domain</li>
                    </ul>
                    <a href="#" class="btn">Get Started</a>
                </div>
                <div class="pricing-card">
                    <h3>Pro</h3>
                    <div class="price">$19<span>/month</span></div>
                    <ul class="pricing-features">
                        <li>5 Websites</li>
                        <li>50 GB Storage</li>
                        <li>Priority Support</li>
                        <li>Free SSL Certificate</li>
                    </ul>
                    <a href="#" class="btn">Get Started</a>
                </div>
                <div class="pricing-card">
                    <h3>Enterprise</h3>
                    <div class="price">$29<span>/month</span></div>
                    <ul class="pricing-features">
                        <li>Unlimited Websites</li>
                        <li>100 GB Storage</li>
                        <li>24/7 Support</li>
                        <li>Advanced Analytics</li>
                    </ul>
                    <a href="#" class="btn">Get Started</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="container" id="testimonials">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
            <p>Join thousands of satisfied users who have built their websites with our platform</p>
        </div>
        <div class="testimonial-cards">
            <div class="testimonial-card">
                <div class="testimonial-text">
                    This website builder is amazing! I was able to create a professional site for my business in just a few hours without any coding knowledge.
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="John Doe">
                    </div>
                    <div class="author-details">
                        <h4>John Doe</h4>
                        <p>Small Business Owner</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-text">
                    The templates are stunning and the editor is so easy to use. I've recommended this to all my friends who need a website.
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Miller">
                    </div>
                    <div class="author-details">
                        <h4>Sarah Miller</h4>
                        <p>Freelancer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="container" id="contact">
        <div class="section-title">
            <h2>Get In Touch</h2>
            <p>Have questions? Our team is here to help you</p>
        </div>
        <div class="contact-form">
            <form id="contactForm">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea id="message" name="message" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Easy Website Builder</h3>
                    <p>Creating beautiful websites has never been easier. Our intuitive platform helps you build the website of your dreams in minutes.</p>
                    <div class="social-links">
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#templates">Templates</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#help">Help Center</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#documentation">Documentation</a></li>
                        <li><a href="#contact">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <p>1234 Web Street, Suite 567</p>
                    <p>San Francisco, CA 94107</p>
                    <p>Email: info@easywebsitebuilder.com</p>
                    <p>Phone: (123) 456-7890</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Easy Website Builder. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Get Started Modal -->
    <div class="modal" id="getStartedModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 class="modal-title">Get Started</h2>
            <form id="signupForm">
                <div class="form-group">
                    <label for="signupName">Full Name</label>
                    <input type="text" id="signupName" name="username" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="signupEmail">Email Address</label>
                    <input type="email" id="signupEmail" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="signupPassword">Password</label>
                    <input type="password" id="signupPassword" name="password" placeholder="Create a password" required>
                </div>
                <div class="form-footer">
                    <button type="button" class="btn btn-outline" onclick="hideModal('getStartedModal'); showModal('loginModal');">Already have an account?</button>
                    <button type="submit" class="btn">Create Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 class="modal-title">Login</h2>
            <form id="loginForm">
                <div class="form-group">
                    <label for="loginUsername">Username or Email</label>
                    <input type="text" id="loginUsername" name="username" placeholder="Enter your username or email" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-footer">
                    <button type="button" class="btn btn-outline" onclick="hideModal('loginModal'); showModal('getStartedModal');">Create an account</button>
                    <button type="submit" class="btn">Login</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notification -->
    <div class="notification" id="notification">
        Your message has been sent successfully!
    </div>

    <script src="script.js"></script>
</body>
</html>