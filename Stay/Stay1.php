<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspiration Hub | Stay Informed</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <i class="fas fa-lightbulb"></i>
                <span>InspirationHub</span>
            </div>
            <nav>
                <ul>
                    <li><a href="#" class="nav-link" data-target="home">Home</a></li>
                    <li><a href="#" class="nav-link" data-target="discover">Discover</a></li>
                    <li><a href="#" class="nav-link" data-target="categories">Categories</a></li>
                    <li><a href="#" class="nav-link" data-target="trending">Trending</a></li>
                    <li><a href="#" class="nav-link" data-target="about">About</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span>Welcome, <?php echo $_SESSION['username']; ?></span>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <button class="btn btn-outline" id="loginBtn">Login</button>
                    <button class="btn btn-primary" id="signupBtn">Sign Up</button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <section class="hero" id="home">
        <h1>Be Inspired. Stay Informed.</h1>
        <p>Discover how brands and content creators are making an impact in the world</p>
        <div class="search-bar">
            <input type="text" placeholder="Search for inspiration...">
            <button><i class="fas fa-search"></i></button>
        </div>
    </section>

    <main>
        <div class="container">
            <div class="section-title">
                <h2>Featured Inspiration</h2>
                <p>Explore the most impactful brand campaigns and creative content from around the world</p>
            </div>

            <div class="categories">
                <div class="category active" data-category="all">All</div>
                <div class="category" data-category="technology">Technology</div>
                <div class="category" data-category="fashion">Fashion</div>
                <div class="category" data-category="food">Food & Beverage</div>
                <div class="category" data-category="travel">Travel</div>
                <div class="category" data-category="sustainability">Sustainability</div>
            </div>

            <div class="cards-container">
                <div class="card" data-category="technology">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Marketing Analytics">
                    </div>
                    <div class="card-content">
                        <h3>Data-Driven Marketing Strategies</h3>
                        <p>How brands are leveraging big data to create personalized customer experiences</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 2 days ago</span>
                            <span><i class="far fa-eye"></i> 1.4k views</span>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn"><i class="far fa-bookmark"></i></button>
                            <button class="icon-btn"><i class="far fa-heart"></i></button>
                            <button class="icon-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>

                <div class="card" data-category="fashion">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Sustainable Fashion">
                    </div>
                    <div class="card-content">
                        <h3>Sustainable Fashion Movement</h3>
                        <p>How eco-friendly brands are changing the fashion industry</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 5 days ago</span>
                            <span><i class="far fa-eye"></i> 2.7k views</span>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn"><i class="far fa-bookmark"></i></button>
                            <button class="icon-btn"><i class="far fa-heart"></i></button>
                            <button class="icon-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>

                <div class="card" data-category="food">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Food Innovation">
                    </div>
                    <div class="card-content">
                        <h3>Food Industry Innovations</h3>
                        <p>Revolutionary approaches to sustainable food production and delivery</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 1 week ago</span>
                            <span><i class="far fa-eye"></i> 3.2k views</span>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn"><i class="far fa-bookmark"></i></button>
                            <button class="icon-btn"><i class="far fa-heart"></i></button>
                            <button class="icon-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-title" id="trending">
                <h2>Trending Now</h2>
                <p>See what's capturing attention in the creative world</p>
            </div>

            <div class="cards-container">
                <div class="card" data-category="technology">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Social Media Trends">
                    </div>
                    <div class="card-content">
                        <h3>Social Media Trends 2023</h3>
                        <p>The evolving landscape of social media and what it means for brands</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 3 days ago</span>
                            <span><i class="far fa-eye"></i> 4.1k views</span>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn"><i class="far fa-bookmark"></i></button>
                            <button class="icon-btn"><i class="far fa-heart"></i></button>
                            <button class="icon-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>

                <div class="card" data-category="technology">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Web Design">
                    </div>
                    <div class="card-content">
                        <h3>Minimalist Web Design</h3>
                        <p>Why less is more in modern web design approaches</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 1 day ago</span>
                            <span><i class="far fa-eye"></i> 2.3k views</span>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn"><i class="far fa-bookmark"></i></button>
                            <button class="icon-btn"><i class="far fa-heart"></i></button>
                            <button class="icon-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>

                <div class="card" data-category="sustainability">
                    <div class="card-img">
                        <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Brand Storytelling">
                    </div>
                    <div class="card-content">
                        <h3>The Power of Brand Storytelling</h3>
                        <p>How compelling narratives create emotional connections with audiences</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 4 days ago</span>
                            <span><i class="far fa-eye"></i> 3.8k views</span>
                        </div>
                        <div class="card-actions">
                            <button class="icon-btn"><i class="far fa-bookmark"></i></button>
                            <button class="icon-btn"><i class="far fa-heart"></i></button>
                            <button class="icon-btn"><i class="far fa-share-square"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="newsletter">
            <h2>Stay Updated</h2>
            <p>Subscribe to our newsletter to receive the latest inspiration and industry insights</p>
            <form class="newsletter-form" action="newsletter.php" method="POST">
                <input type="email" name="email" placeholder="Your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </section>

        <section class="container" id="about">
            <div class="section-title">
                <h2>About InspirationHub</h2>
                <p>Learn more about our mission to inspire and inform</p>
            </div>
            <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                <p>InspirationHub is dedicated to showcasing the most innovative brand campaigns and creative content from around the world. We believe that inspiration can come from anywhere, and we're here to help you discover it.</p>
                <p>Our platform brings together marketers, designers, content creators, and anyone looking for fresh ideas to spark their next project.</p>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>InspirationHub</h3>
                <p>Your source for creative inspiration and marketing insights from brands around the world.</p>
                <div class="social-icons">
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://pinterest.com" target="_blank"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#" class="nav-link" data-target="home">Home</a></li>
                    <li><a href="#" class="nav-link" data-target="discover">Discover</a></li>
                    <li><a href="#" class="nav-link" data-target="categories">Categories</a></li>
                    <li><a href="#" class="nav-link" data-target="trending">Trending</a></li>
                    <li><a href="#" class="nav-link" data-target="about">About Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#" data-category="technology">Technology</a></li>
                    <li><a href="#" data-category="fashion">Fashion</a></li>
                    <li><a href="#" data-category="food">Food & Beverage</a></li>
                    <li><a href="#" data-category="travel">Travel</a></li>
                    <li><a href="#" data-category="sustainability">Sustainability</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Inspiration St, Creative City</li>
                    <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li><i class="fas fa-envelope"></i> info@inspirationhub.com</li>
                </ul>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; 2023 InspirationHub. All rights reserved.</p>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Login</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" required>
                </div>
                <div class="form-options">
                    <label>
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#">Forgot Password?</a>
                </div>
                <button type="submit" class="form-submit">Login</button>
            </form>
            <div class="social-login">
                <p>Or login with</p>
                <div class="social-login-buttons">
                    <button class="social-btn fb-btn"><i class="fab fa-facebook-f"></i></button>
                    <button class="social-btn google-btn"><i class="fab fa-google"></i></button>
                    <button class="social-btn twitter-btn"><i class="fab fa-twitter"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="modal" id="signupModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create Account</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form action="signup.php" method="POST">
                <div class="form-group">
                    <label for="signupName">Full Name</label>
                    <input type="text" id="signupName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="signupEmail">Email</label>
                    <input type="email" id="signupEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="signupPassword">Password</label>
                    <input type="password" id="signupPassword" name="password" required>
                </div>
                <div class="form-group">
                    <label for="signupConfirmPassword">Confirm Password</label>
                    <input type="password" id="signupConfirmPassword" name="confirm_password" required>
                </div>
                <div class="form-options">
                    <label>
                        <input type="checkbox" name="terms" required> I agree to the <a href="#">Terms & Conditions</a>
                    </label>
                </div>
                <button type="submit" class="form-submit">Sign Up</button>
            </form>
            <div class="social-login">
                <p>Or sign up with</p>
                <div class="social-login-buttons">
                    <button class="social-btn fb-btn"><i class="fab fa-facebook-f"></i></button>
                    <button class="social-btn google-btn"><i class="fab fa-google"></i></button>
                    <button class="social-btn twitter-btn"><i class="fab fa-twitter"></i></button>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>