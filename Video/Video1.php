<?php
include 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VideoPro - Professional Videography Services</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav>
            <a href="#" class="logo">Video<span>Pro</span></a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="menu-btn">☰</div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Professional Videography Services</h1>
            <p>We create stunning visual stories that capture your most important moments and help your brand stand out.</p>
            <a href="#contact" class="btn">Get in Touch</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>We offer a comprehensive range of videography services to meet all your needs</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <h3>Wedding Videography</h3>
                <p>Capture your special day with beautiful, cinematic footage that you'll cherish forever. Our team specializes in telling your unique love story.</p>
                <a href="#" class="btn learn-more-btn">Learn More</a>
            </div>
            
            <div class="service-card">
                <h3>Commercial Videos</h3>
                <p>Professional promotional content that showcases your business, products, or services in the best light to attract more customers.</p>
                <a href="#" class="btn learn-more-btn">Learn More</a>
            </div>
            
            <div class="service-card">
                <h3>Event Coverage</h3>
                <p>From corporate events to private parties, we document your important occasions with professional equipment and editing.</p>
                <a href="#" class="btn learn-more-btn">Learn More</a>
            </div>
            
            <div class="service-card">
                <h3>Documentary Filming</h3>
                <p>Tell compelling real-life stories through our documentary filmmaking services for organizations and individuals.</p>
                <a href="#" class="btn learn-more-btn">Learn More</a>
            </div>
            
            <div class="service-card">
                <h3>Video Editing</h3>
                <p>Professional post-production services to transform your raw footage into polished, engaging content.</p>
                <a href="#" class="btn learn-more-btn">Learn More</a>
            </div>
            
            <div class="service-card">
                <h3>Aerial Videography</h3>
                <p>Stunning drone footage that adds a dramatic perspective to any project, from real estate to events.</p>
                <a href="#" class="btn learn-more-btn">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="section portfolio">
        <div class="section-title">
            <h2>Our Portfolio</h2>
            <p>Browse through our recent work and see the quality we deliver</p>
        </div>
        
        <div class="portfolio-filters">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="wedding">Weddings</button>
            <button class="filter-btn" data-filter="commercial">Commercial</button>
            <button class="filter-btn" data-filter="events">Events</button>
            <button class="filter-btn" data-filter="documentary">Documentary</button>
        </div>
        
        <div class="portfolio-grid">
            <?php
            // Get portfolio items from database
            $portfolioItems = getPortfolioItems();
            foreach ($portfolioItems as $item) {
                echo '
                <div class="portfolio-item" data-category="' . $item['category'] . '">
                    <img src="' . $item['image'] . '" alt="' . $item['title'] . '">
                    <div class="portfolio-overlay">
                        <h3>' . $item['title'] . '</h3>
                        <p>' . $item['description'] . '</p>
                    </div>
                </div>';
            }
            ?>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="section-title">
            <h2>About Us</h2>
            <p>Learn more about our team and approach</p>
        </div>
        
        <div class="about-content">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Our Team">
            </div>
            
            <div class="about-text">
                <h2>We Tell Stories Through Video</h2>
                <p>Founded in 2023, our videography studio brings together a team of passionate professionals with years of experience in film production, editing, and visual storytelling.</p>
                <p>We believe that every project has a unique story to tell, and we're dedicated to capturing that story in the most compelling way possible.</p>
                <p>Using state-of-the-art equipment and innovative techniques, we deliver high-quality video content that exceeds our clients' expectations.</p>
                <a href="#contact" class="btn">Get to Know Us</a>
            </div>
        </div>
        
        <div class="team-grid">
            <?php
            // Get team members from database
            $teamMembers = getTeamMembers();
            foreach ($teamMembers as $member) {
                echo '
                <div class="team-member">
                    <img src="' . $member['image'] . '" alt="' . $member['name'] . '">
                    <h3>' . $member['name'] . '</h3>
                    <p>' . $member['position'] . '</p>
                </div>';
            }
            ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact">
        <div class="section-title">
            <h2>Contact Us</h2>
            <p>Reach out to discuss your project or request a quote</p>
        </div>
        
        <div class="contact-container">
            <form class="contact-form" action="process-form.php" method="POST">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="service">Service Interested In</label>
                    <select id="service" name="service">
                        <option value="">Select a service</option>
                        <option value="Wedding Videography">Wedding Videography</option>
                        <option value="Commercial Videos">Commercial Videos</option>
                        <option value="Event Coverage">Event Coverage</option>
                        <option value="Documentary Filming">Documentary Filming</option>
                        <option value="Video Editing">Video Editing</option>
                        <option value="Aerial Videography">Aerial Videography</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                
                <button type="submit" class="btn" id="sendMessageBtn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <h3>VideoPro</h3>
            <p>Professional videography services for all occasions</p>
            
            <div class="social-links">
                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="https://vimeo.com" target="_blank"><i class="fab fa-vimeo-v"></i></a>
            </div>
            
            <p>&copy; 2023 VideoPro. All rights reserved.</p>
        </div>
    </footer>

    <!-- Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Message Sent!</h2>
            <p>Thank you for contacting us. We'll get back to you soon.</p>
            <button class="btn" id="closeModalBtn">OK</button>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>