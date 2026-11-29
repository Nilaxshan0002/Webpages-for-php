<?php
// Include configuration
include 'config.php';

// Start session for tracking downloads
session_start();

// Initialize download tracking if not exists
if (!isset($_SESSION['downloads'])) {
    $_SESSION['downloads'] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamCode | Tools for Apple Ecosystem</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav>
                <a href="#" class="logo">Dream<span>Code</span></a>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="hamburger">☰</div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>We Improve Your Everyday</h1>
            <p>DreamCode is a company specialized in the development of innovative tools for Mac, iPhone and iPad. We create simple yet powerful applications that enhance digital workflows.</p>
            <a href="#products" class="btn">Explore Our Apps</a>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <div class="section-title">
                <h2>Our Applications</h2>
                <p>Take a look at our innovative solutions. You can download them for free and experience the difference.</p>
            </div>
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-img">📱</div>
                    <div class="product-content">
                        <h3>FlowTask</h3>
                        <p>Streamline your workflow with our intuitive task management app designed specifically for macOS.</p>
                        <a href="downloads.php?app=FlowTask&platform=mac" class="btn download-btn" data-app="FlowTask">Download</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">📊</div>
                    <div class="product-content">
                        <h3>DataVisual</h3>
                        <p>Transform complex data into beautiful, understandable visualizations on your iPad.</p>
                        <a href="downloads.php?app=DataVisual&platform=ipad" class="btn download-btn" data-app="DataVisual">Download</a>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img">🎨</div>
                    <div class="product-content">
                        <h3>DesignMate</h3>
                        <p>The ultimate design companion for creative professionals working on iPhone and iPad.</p>
                        <a href="downloads.php?app=DesignMate&platform=ios" class="btn download-btn" data-app="DesignMate">Download</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Our Tools</h2>
                <p>We focus on creating seamless experiences that integrate perfectly with your Apple ecosystem.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Optimized Performance</h3>
                    <p>Our applications are finely tuned for Apple hardware, ensuring smooth and efficient operation.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h3>Seamless Sync</h3>
                    <p>Your data stays updated across all your devices through iCloud integration.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Privacy Focused</h3>
                    <p>We prioritize your data security with end-to-end encryption and privacy protections.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Get In Touch</h2>
                <p>Have questions or want to learn more about our products? Reach out to our team.</p>
            </div>
            <form class="contact-form" action="contact.php" method="POST">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <a href="#" class="logo">Dream<span>Code</span></a>
                <p>Creating innovative tools for the Apple ecosystem</p>
                <ul class="social-links">
                    <li><a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a></li>
                    <li><a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a></li>
                </ul>
                <p>&copy; 2023 DreamCode. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Download Modal -->
    <div class="modal" id="downloadModal">
        <div class="modal-content">
            <h2 id="modalAppName">Download App</h2>
            <p>Select your platform to download:</p>
            <div class="modal-buttons">
                <a href="#" class="btn" id="macDownload"><i class="fab fa-apple"></i> macOS</a>
                <a href="#" class="btn" id="iosDownload"><i class="fab fa-apple"></i> iOS</a>
                <a href="#" class="btn" id="ipadDownload"><i class="fab fa-apple"></i> iPadOS</a>
            </div>
            <button class="btn" style="margin-top: 20px; background: var(--accent)" id="closeModal">Cancel</button>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>