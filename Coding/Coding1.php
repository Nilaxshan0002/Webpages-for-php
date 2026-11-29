<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodingLab - Create Amazing Websites</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header id="header">
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">Coding<span>Lab</span></a>
                
                <ul class="nav-menu">
                    <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="#about" class="nav-link">About</a></li>
                    <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
                    <li class="nav-item"><a href="#feedback" class="nav-link">Feedback</a></li>
                </ul>
                
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Create Amazing Website</h1>
                <p class="hero-subtitle">Pure HTML & CSS Only</p>
                <div class="hero-btns">
                    <a href="#services" class="btn">Our Services</a>
                    <a href="#contact" class="btn" style="background: transparent; border: 2px solid white; margin-left: 15px;">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="container">
            <h2 class="section-title">About Us</h2>
            <div class="about-content">
                <div class="about-img">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Team working together">
                </div>
                <div class="about-text">
                    <h3>We Create Beautiful Websites</h3>
                    <p>We design and develop visually appealing, user-friendly websites that help businesses stand out online. Our team focuses on creating engaging digital experiences while ensuring functionality and responsiveness.</p>
                    <p>We take pride in delivering high-quality solutions tailored to meet your unique needs, helping your brand connect effectively with your audience.</p>
                    <a href="#services" class="btn" style="margin-top: 20px;">Our Services</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section services" id="services">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="services-grid">
                <div class="service-card" data-service="web-development">
                    <div class="service-icon"><i class="fas fa-code"></i></div>
                    <h3 class="service-title">Web Development</h3>
                    <p>We create responsive, modern websites using the latest technologies to ensure your website stands out.</p>
                </div>
                
                <div class="service-card" data-service="ui-design">
                    <div class="service-icon"><i class="fas fa-paint-brush"></i></div>
                    <h3 class="service-title">UI/UX Design</h3>
                    <p>Our designers create intuitive and beautiful interfaces that enhance user experience and engagement.</p>
                </div>
                
                <div class="service-card" data-service="mobile-apps">
                    <div class="service-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3 class="service-title">Mobile Apps</h3>
                    <p>We develop cross-platform mobile applications that work seamlessly on both iOS and Android devices.</p>
                </div>
                
                <div class="service-card" data-service="seo">
                    <div class="service-icon"><i class="fas fa-search"></i></div>
                    <h3 class="service-title">SEO Optimization</h3>
                    <p>Improve your website's visibility on search engines with our comprehensive SEO strategies.</p>
                </div>
                
                <div class="service-card" data-service="ecommerce">
                    <div class="service-icon"><i class="fas fa-shopping-cart"></i></div>
                    <h3 class="service-title">E-Commerce</h3>
                    <p>We build secure and scalable e-commerce solutions to help you sell products online effectively.</p>
                </div>
                
                <div class="service-card" data-service="cloud">
                    <div class="service-icon"><i class="fas fa-cloud"></i></div>
                    <h3 class="service-title">Cloud Solutions</h3>
                    <p>Leverage the power of cloud computing with our customized cloud infrastructure solutions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Detail Modals -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Contact Section -->
    <section class="section" id="contact">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    <p>Have a project in mind or need help with your website? Feel free to contact us. We're here to help you bring your ideas to life.</p>
                    
                    <div class="contact-details">
                        <div class="contact-detail">
                            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h4>Address</h4>
                                <p>123 Tech Street, San Francisco, CA 94103</p>
                            </div>
                        </div>
                        
                        <div class="contact-detail">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <h4>Phone</h4>
                                <p>+1 (555) 123-4567</p>
                            </div>
                        </div>
                        
                        <div class="contact-detail">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h4>Email</h4>
                                <p>info@codinglab.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
                    <form id="contactForm" action="process-form.php" method="POST">
                        <div class="form-group">
                            <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                        </div>
                        
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                        </div>
                        
                        <div class="form-group">
                            <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                        </div>
                        
                        <div class="form-group">
                            <textarea class="form-control" name="message" placeholder="Your Message" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn" style="width: 100%;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Feedback Section -->
    <section class="section feedback" id="feedback">
        <div class="container">
            <h2 class="section-title" style="color: white;">Client Feedback</h2>
            
            <div class="testimonials">
                <div class="testimonial">
                    <p class="testimonial-text">"CodingLab transformed our outdated website into a modern, responsive platform. Their team was professional and delivered on time."</p>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/women/43.jpg" alt="Sarah Johnson">
                        </div>
                        <div>
                            <h4>Sarah Johnson</h4>
                            <p>Marketing Director, TechCorp</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial">
                    <p class="testimonial-text">"The mobile app developed by CodingLab has significantly improved our customer engagement. Their attention to detail is impressive."</p>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael Chen">
                        </div>
                        <div>
                            <h4>Michael Chen</h4>
                            <p>CEO, StartupHub</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="feedback-form">
                <h3 style="text-align: center; margin-bottom: 20px;">Share Your Feedback</h3>
                <form id="feedbackForm" action="process-feedback.php" method="POST">
                    <div class="form-group">
                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                    </div>
                    
                    <div class="form-group">
                        <textarea class="form-control" name="feedback" placeholder="Your Feedback" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%; background: var(--accent);">Submit Feedback</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>CodingLab</h3>
                    <p>Creating amazing digital experiences with cutting-edge web technologies and innovative design.</p>
                    <div class="social-links">
                        <a href="https://facebook.com" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com" class="social-link" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://linkedin.com" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://instagram.com" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#feedback">Feedback</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#" data-service="web-development">Web Development</a></li>
                        <li><a href="#" data-service="ui-design">UI/UX Design</a></li>
                        <li><a href="#" data-service="mobile-apps">Mobile Apps</a></li>
                        <li><a href="#" data-service="seo">SEO Optimization</a></li>
                        <li><a href="#" data-service="ecommerce">E-Commerce</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> 123 Tech Street, San Francisco, CA</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@codinglab.com</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 CodingLab. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Notification -->
    <div class="notification" id="notification"></div>

    <!-- JavaScript -->
    <script src="script.js"></script>
</body>
</html>