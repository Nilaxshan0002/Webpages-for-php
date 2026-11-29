<?php
session_start();
require_once 'database.php';

// Get all courses from database
$query = "SELECT * FROM courses ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduWorld - Better Education for a Better World</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                EduWorld
            </div>
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Courses</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button id="dashboardBtn">My Dashboard</button>
                    <button id="logoutBtn">Logout</button>
                <?php else: ?>
                    <button id="loginBtn">Login</button>
                    <button id="registerBtn">Register</button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>WE ENSURE BETTER EDUCATION FOR A BETTER WORLD</h1>
            <p>Join thousands of students from around the world learning with our online courses. Gain skills and knowledge from expert instructors.</p>
            <button class="cta-button" id="getStartedBtn">GET STARTED</button>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Us</h2>
                <p>We provide the best learning experience with cutting-edge technology and expert instructors</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>Learn Online Courses</h3>
                    <p>Access our courses from anywhere in the world with our state-of-the-art online learning platform.</p>
                    <button class="feature-button">Join Now</button>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3>No.1 of Universities</h3>
                    <p>Ranked as the top online educational platform for 3 consecutive years by Education Excellence Awards.</p>
                    <button class="feature-button">Join Now</button>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>Huge Library</h3>
                    <p>Access over 50,000 resources including eBooks, research papers, and video tutorials in our digital library.</p>
                    <button class="feature-button">Join Now</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="courses">
        <div class="container">
            <div class="section-title">
                <h2>Popular Courses We Offer</h2>
                <p>Explore our most popular courses and start your learning journey today</p>
            </div>
            <div class="courses-grid">
                <?php foreach($courses as $course): ?>
                <div class="course-card">
                    <div class="course-img">
                        <img src="<?php echo $course['image_url']; ?>" alt="<?php echo $course['title']; ?>">
                    </div>
                    <div class="course-content">
                        <h3><?php echo $course['title']; ?></h3>
                        <p><?php echo $course['description']; ?></p>
                        <div class="course-meta">
                            <span><i class="far fa-clock"></i> <?php echo $course['duration']; ?></span>
                            <span><i class="fas fa-user-graduate"></i> <?php echo $course['level']; ?></span>
                        </div>
                        <div class="course-price">$<?php echo $course['price']; ?></div>
                        <button class="course-button" data-course-id="<?php echo $course['id']; ?>">Enroll Now</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Students Say</h2>
                <p>Hear from our students about their learning experience with us</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The courses at EduWorld transformed my career. I went from a beginner to landing a job as a web developer in just 6 months!"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Sarah Johnson">
                        </div>
                        <div class="author-details">
                            <h4>Sarah Johnson</h4>
                            <p>Web Developer</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The instructors are amazing and the course material is top-notch. I've recommended EduWorld to all my friends interested in tech."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael Chen">
                        </div>
                        <div class="author-details">
                            <h4>Michael Chen</h4>
                            <p>Data Scientist</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The flexibility of learning at my own pace while working full-time was exactly what I needed. The support team is always helpful too."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Emma Rodriguez">
                        </div>
                        <div class="author-details">
                            <h4>Emma Rodriguez</h4>
                            <p>Software Engineer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Stay updated with our latest courses, offers, and educational resources</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" name="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h3>EduWorld</h3>
                    <p>Providing quality education for a better tomorrow. Our mission is to make education accessible to everyone, everywhere.</p>
                    <div class="social-icons">
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Courses</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Education St, Knowledge City</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@eduworld.com</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 EduWorld. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 class="modal-title">Login to Your Account</h2>
            <form id="loginForm">
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" required>
                </div>
                <button type="submit" class="form-submit">Login</button>
                <div class="form-footer">
                    Don't have an account? <a href="#" id="switchToRegister">Register</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 class="modal-title">Create an Account</h2>
            <form id="registerForm">
                <div class="form-group">
                    <label for="registerName">Full Name</label>
                    <input type="text" id="registerName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="registerEmail">Email Address</label>
                    <input type="email" id="registerEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="registerPassword">Password</label>
                    <input type="password" id="registerPassword" name="password" required>
                </div>
                <div class="form-group">
                    <label for="registerConfirmPassword">Confirm Password</label>
                    <input type="password" id="registerConfirmPassword" name="confirm_password" required>
                </div>
                <button type="submit" class="form-submit">Register</button>
                <div class="form-footer">
                    Already have an account? <a href="#" id="switchToLogin">Login</a>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>