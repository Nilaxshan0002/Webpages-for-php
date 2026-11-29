<?php
// Include configuration and functions
require_once 'config/database.php';
require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebCraft - Create Websites Without Limits</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header & Navigation -->
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Create a Website Without Limits</h1>
            <p>Bring your vision to life with the website builder that gives you the tools you need to succeed. No coding needed, just creativity.</p>
            <div class="hero-buttons">
                <a href="#" class="btn btn-primary btn-large" id="getStartedBtn">Get Started Free</a>
                <a href="#" class="btn btn-secondary btn-large" id="viewDemosBtn">View Demos</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Powerful Features</h2>
                <p>Everything you need to create a stunning website that stands out</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3>Drag & Drop Builder</h3>
                    <p>Easily create beautiful layouts with our intuitive drag and drop interface. No coding skills required.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Fully Responsive</h3>
                    <p>Your website will look great on any device. Our templates are optimized for mobile, tablet, and desktop.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3>Blazing Fast</h3>
                    <p>Enjoy optimized performance with fast loading times and smooth animations for better user experience.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Users Say</h2>
                <p>Join thousands of satisfied users who have created amazing websites with our platform</p>
            </div>
            <div class="testimonial-grid">
                <?php
                // Fetch testimonials from database
                $testimonials = getTestimonials();
                foreach ($testimonials as $testimonial) {
                    echo '
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "' . htmlspecialchars($testimonial['content']) . '"
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="' . htmlspecialchars($testimonial['avatar']) . '" alt="' . htmlspecialchars($testimonial['author']) . '">
                            </div>
                            <div>
                                <h4>' . htmlspecialchars($testimonial['author']) . '</h4>
                                <p>' . htmlspecialchars($testimonial['position']) . '</p>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Share Section -->
    <section class="share-section">
        <div class="container">
            <div class="section-title">
                <h2>Share WebCraft With Friends</h2>
                <p>Help others discover the easiest way to build beautiful websites</p>
            </div>
            <div class="share-buttons">
                <a href="#" class="share-btn facebook" id="shareFacebook">
                    <i class="fab fa-facebook-f"></i> Share
                </a>
                <a href="#" class="share-btn twitter" id="shareTwitter">
                    <i class="fab fa-twitter"></i> Tweet
                </a>
                <a href="#" class="share-btn linkedin" id="shareLinkedIn">
                    <i class="fab fa-linkedin-in"></i> Share
                </a>
                <a href="#" class="share-btn pinterest" id="sharePinterest">
                    <i class="fab fa-pinterest-p"></i> Pin
                </a>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-title">
                <h2>Simple Pricing</h2>
                <p>Choose the plan that works best for you. All plans include our core features.</p>
            </div>
            <div class="pricing-grid">
                <?php
                // Fetch pricing plans from database
                $plans = getPricingPlans();
                foreach ($plans as $plan) {
                    $featuredClass = $plan['featured'] ? 'featured' : '';
                    echo '
                    <div class="pricing-card ' . $featuredClass . '">
                        <h3>' . htmlspecialchars($plan['name']) . '</h3>
                        <div class="price">$' . htmlspecialchars($plan['price']) . '<span>/month</span></div>
                        <ul class="pricing-features">';
                    
                    foreach ($plan['features'] as $feature) {
                        echo '<li><i class="fas fa-check"></i> ' . htmlspecialchars($feature) . '</li>';
                    }
                    
                    echo '
                        </ul>
                        <a href="#" class="btn ' . ($plan['featured'] ? 'btn-primary' : 'btn-outline') . ' pricing-btn" data-plan="' . htmlspecialchars($plan['name']) . '">Get Started</a>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Get In Touch</h2>
                <p>Have questions? Our team is here to help you get started</p>
            </div>
            <div class="contact-form">
                <form id="contactForm" action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Your email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" class="form-control" placeholder="Your message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 class="modal-title">Log In to Your Account</h2>
            <form id="loginForm" action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" name="email" class="form-control" placeholder="Your email" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" class="form-control" placeholder="Your password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">Log In</button>
            </form>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="modal" id="signupModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 class="modal-title">Create an Account</h2>
            <form id="signupForm" action="auth.php" method="POST">
                <input type="hidden" name="action" value="signup">
                <div class="form-group">
                    <label for="signupName">Full Name</label>
                    <input type="text" id="signupName" name="name" class="form-control" placeholder="Your name" required>
                </div>
                <div class="form-group">
                    <label for="signupEmail">Email Address</label>
                    <input type="email" id="signupEmail" name="email" class="form-control" placeholder="Your email" required>
                </div>
                <div class="form-group">
                    <label for="signupPassword">Password</label>
                    <input type="password" id="signupPassword" name="password" class="form-control" placeholder="Create a password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">Sign Up</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>