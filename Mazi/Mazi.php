<?php
require_once 'database.php';

// Get data from database
$news_items = getNewsItems();
$products = getProducts();
$team_members = getTeamMembers();

// Process contact form submission
$contact_success = false;
$contact_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    
    if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_success = insertContactMessage($name, $email, $message);
        $contact_error = !$contact_success;
    } else {
        $contact_error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo SITE_TAGLINE; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Welcome to <?php echo SITE_NAME; ?></h1>
            <p class="tagline">Where we are trying to change your food web for the better</p>
        </header>

        <nav>
            <a class="nav-link active" data-page="home"><i class="fas fa-home"></i> Home</a>
            <a class="nav-link" data-page="products"><i class="fas fa-utensils"></i> Products</a>
            <a class="nav-link" data-page="about"><i class="fas fa-users"></i> About Us</a>
            <a class="nav-link" data-page="news"><i class="fas fa-newspaper"></i> News</a>
            <a class="nav-link" data-page="contact"><i class="fas fa-envelope"></i> Contact</a>
        </nav>

        <div class="main-content">
            <aside class="sidebar">
                <h3>Categories</h3>
                <ul>
                    <li><a class="category-link" data-category="farming"><i class="fas fa-seedling"></i> Sustainable Farming</a></li>
                    <li><a class="category-link" data-category="supply"><i class="fas fa-truck"></i> Supply Chain</a></li>
                    <li><a class="category-link" data-category="organic"><i class="fas fa-egg"></i> Organic Products</a></li>
                    <li><a class="category-link" data-category="waste"><i class="fas fa-recycle"></i> Waste Reduction</a></li>
                    <li><a class="category-link" data-category="nutrition"><i class="fas fa-heart"></i> Nutrition</a></li>
                </ul>

                <h3>Account</h3>
                <ul>
                    <li><a class="account-link" data-action="signin"><i class="fas fa-user"></i> Sign In</a></li>
                    <li><a class="account-link" data-action="register"><i class="fas fa-user-plus"></i> Register</a></li>
                    <li><a class="account-link" data-action="cart"><i class="fas fa-shopping-cart"></i> Cart (<span id="cart-count">0</span>)</a></li>
                </ul>
            </aside>

            <main class="content">
                <!-- Home Page -->
                <div id="home-page" class="page-content active">
                    <h2 class="section-title">WHAT'S NEW?</h2>
                    
                    <div class="news-container">
                        <?php foreach ($news_items as $item): ?>
                        <div class="news-item">
                            <div class="news-content">
                                <div class="news-title"><?php echo htmlspecialchars($item['title']); ?></div>
                                <div class="news-desc"><?php echo htmlspecialchars($item['description']); ?></div>
                            </div>
                            <span class="news-time"><?php echo $item['time']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <h2 class="section-title">KEY FEATURES</h2>
                    
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-tractor"></i>
                            </div>
                            <h3 class="feature-title">Direct from Farmers</h3>
                            <p>We connect you directly with local farmers, ensuring fresh produce and fair prices.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <h3 class="feature-title">Eco-Friendly Packaging</h3>
                            <p>Our sustainable packaging solutions help reduce environmental impact.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h3 class="feature-title">Food Tracking</h3>
                            <p>Track your food's journey from farm to table with our transparency system.</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-recycle"></i>
                            </div>
                            <h3 class="feature-title">Waste Reduction</h3>
                            <p>Our programs help reduce food waste at every step of the supply chain.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Products Page -->
                <div id="products-page" class="page-content">
                    <h2 class="section-title">OUR PRODUCTS</h2>
                    <p>Discover our range of sustainable and organic food products.</p>
                    
                    <div class="product-grid">
                        <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="product-img">
                                <i class="fas fa-<?php echo $product['image']; ?>"></i>
                            </div>
                            <div class="product-info">
                                <div class="product-title"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="product-desc"><?php echo htmlspecialchars($product['description']); ?></div>
                                <div class="product-price">$<?php echo $product['price']; ?></div>
                                <button class="btn btn-primary add-to-cart" style="width: 100%; margin-top: 10px;">Add to Cart</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- About Page -->
                <div id="about-page" class="page-content">
                    <h2 class="section-title">ABOUT <?php echo SITE_NAME; ?></h2>
                    <p><?php echo SITE_NAME; ?> is dedicated to transforming the food web through sustainable practices, direct farmer connections, and reducing food waste.</p>
                    
                    <h3 style="margin: 25px 0 15px;">Our Mission</h3>
                    <p>To create a sustainable food ecosystem that benefits farmers, consumers, and the environment through transparency and innovation.</p>
                    
                    <h3 style="margin: 25px 0 15px;">Our Team</h3>
                    <div class="team-grid">
                        <?php foreach ($team_members as $member): ?>
                        <div class="team-member">
                            <div class="member-img">
                                <i class="fas fa-user"></i>
                            </div>
                            <h4><?php echo htmlspecialchars($member['name']); ?></h4>
                            <p><?php echo htmlspecialchars($member['position']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- News Page -->
                <div id="news-page" class="page-content">
                    <h2 class="section-title">LATEST NEWS</h2>
                    <p>Stay updated with the latest developments at <?php echo SITE_NAME; ?> and in sustainable food practices.</p>
                    
                    <div class="news-container">
                        <?php foreach ($news_items as $item): ?>
                        <div class="news-item">
                            <div class="news-content">
                                <div class="news-title"><?php echo htmlspecialchars($item['title']); ?></div>
                                <div class="news-desc"><?php echo htmlspecialchars($item['description']); ?></div>
                            </div>
                            <span class="news-time"><?php echo $item['time']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Contact Page -->
                <div id="contact-page" class="page-content">
                    <h2 class="section-title">CONTACT US</h2>
                    <p>We'd love to hear from you! Reach out with questions, suggestions, or partnership inquiries.</p>
                    
                    <?php if ($contact_success): ?>
                    <div class="alert alert-success">
                        Thank you for your message! We'll get back to you soon.
                    </div>
                    <?php elseif ($contact_error): ?>
                    <div class="alert alert-error">
                        There was a problem sending your message. Please try again.
                    </div>
                    <?php endif; ?>
                    
                    <div class="contact-grid">
                        <div class="contact-info">
                            <h3>Get in Touch</h3>
                            <p><i class="fas fa-map-marker-alt"></i> 123 Food Street, Farmville, CA 94305</p>
                            <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                            <p><i class="fas fa-envelope"></i> <?php echo ADMIN_EMAIL; ?></p>
                            <p><i class="fas fa-clock"></i> Monday-Friday: 9am-5pm</p>
                        </div>
                        
                        <div class="contact-form">
                            <h3>Send a Message</h3>
                            <form method="POST" action="">
                                <div class="form-group">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                </div>
                                <div class="form-group">
                                    <textarea name="message" class="form-control" placeholder="Your Message" rows="5" required></textarea>
                                </div>
                                <button type="submit" name="contact_submit" class="btn btn-primary">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Cart Page -->
                <div id="cart-page" class="page-content">
                    <h2 class="section-title">YOUR CART</h2>
                    
                    <div id="cart-items">
                        <p>Your cart is currently empty.</p>
                    </div>
                    
                    <div class="cart-total">
                        Total: $<span id="cart-total-amount">0.00</span>
                    </div>
                    
                    <button class="btn btn-primary" style="margin-top: 20px; float: right;">Checkout</button>
                </div>
                
                <!-- Sign In Page -->
                <div id="signin-page" class="page-content">
                    <h2 class="section-title">SIGN IN</h2>
                    
                    <div style="max-width: 400px; margin: 0 auto;">
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Email Address">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" placeholder="Password">
                        </div>
                        <button class="btn btn-primary" style="width: 100%;">Sign In</button>
                        
                        <p style="text-align: center; margin-top: 20px;">
                            Don't have an account? <a href="#" class="account-link" data-action="register" style="color: var(--secondary);">Register here</a>
                        </p>
                    </div>
                </div>
                
                <!-- Register Page -->
                <div id="register-page" class="page-content">
                    <h2 class="section-title">CREATE ACCOUNT</h2>
                    
                    <div style="max-width: 400px; margin: 0 auto;">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Full Name">
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Email Address">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" placeholder="Password">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" placeholder="Confirm Password">
                        </div>
                        <button class="btn btn-primary" style="width: 100%;">Register</button>
                        
                        <p style="text-align: center; margin-top: 20px;">
                            Already have an account? <a href="#" class="account-link" data-action="signin" style="color: var(--secondary);">Sign in here</a>
                        </p>
                    </div>
                </div>
            </main>
        </div>

        <footer>
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>Email: <?php echo ADMIN_EMAIL; ?></p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Food Street, Farmville</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <p><a href="#" class="nav-link" data-page="about">About Us</a></p>
                    <p><a href="#" class="nav-link" data-page="products">Our Products</a></p>
                    <p><a href="#">Privacy Policy</a></p>
                    <p><a href="#">Terms of Service</a></p>
                </div>
                
                <div class="footer-section">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter for updates</p>
                    <div class="form-group">
                        <input type="email" class="form-control" placeholder="Your Email">
                    </div>
                    <button class="btn btn-primary">Subscribe</button>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved. Transforming the food web for a better tomorrow.</p>
            </div>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>