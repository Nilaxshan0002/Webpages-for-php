<?php
session_start();
require_once 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skwela - Learn Something New Every Day</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Skwela</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="#" data-page="home">Home</a></li>
                        <li><a href="#" data-page="courses">Courses</a></li>
                        <li><a href="#" data-page="features">Features</a></li>
                        <li><a href="#" data-page="pricing">Pricing</a></li>
                        <li><a href="#" data-page="about">About</a></li>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <li><a href="#" data-page="dashboard">Dashboard</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
                        <button class="btn btn-outline" onclick="logout()">Logout</button>
                    <?php else: ?>
                        <button class="btn btn-outline" onclick="openModal('loginModal')">Login</button>
                        <button class="btn btn-primary" onclick="openModal('registerModal')">Sign Up</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Home Section -->
    <section id="home" class="page-section active">
        <!-- Hero Section -->
        <div class="hero">
            <div class="container">
                <h1>Learn Something New Every Day</h1>
                <p>Expand your knowledge with our curated courses from experts around the world. Start your learning journey today with a free trial.</p>
                <div class="hero-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <button class="btn btn-primary" data-page="courses">Browse Courses</button>
                    <?php else: ?>
                        <button class="btn btn-primary" onclick="openModal('registerModal')">Start Learning</button>
                    <?php endif; ?>
                    <button class="btn btn-outline" data-page="courses">Explore Courses</button>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="features">
            <div class="container">
                <div class="section-title">
                    <h2>Online Training From Experts</h2>
                    <p>Our platform offers the best learning experience with courses designed by industry professionals to help you succeed.</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h3>Learn Anywhere in the World</h3>
                        <p>Access our courses from any device, anywhere. Our platform is optimized for mobile, tablet, and desktop learning.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <h3>Creative Learning Videos</h3>
                        <p>Engage with high-quality video content designed to make complex topics easy to understand and remember.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headphones"></i>
                        </div>
                        <h3>Audio Learning</h3>
                        <p>Learn on the go with our audio lessons. Perfect for commuting, exercising, or whenever you have spare time.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Section -->
        <div class="courses">
            <div class="container">
                <div class="section-title">
                    <h2>Popular Courses</h2>
                    <p>Explore our most popular courses and start your learning journey today.</p>
                </div>
                <div class="courses-grid">
                    <?php
                    $popularCourses = getPopularCourses(3);
                    foreach ($popularCourses as $course): 
                    ?>
                    <div class="course-card">
                        <div class="course-image">
                            <img src="<?php echo $course['image_url']; ?>" alt="<?php echo $course['title']; ?>">
                            <div class="course-image-text"><?php echo $course['category']; ?></div>
                        </div>
                        <div class="course-content">
                            <h3><?php echo $course['title']; ?></h3>
                            <p><?php echo $course['description']; ?></p>
                            <div class="course-info">
                                <span><i class="far fa-clock"></i> <?php echo $course['duration']; ?> hours</span>
                                <span><i class="fas fa-user-graduate"></i> <?php echo $course['rating']; ?> (<?php echo $course['enrollment_count']; ?>)</span>
                            </div>
                            <button class="btn btn-primary" onclick="enrollCourse(<?php echo $course['id']; ?>, '<?php echo $course['title']; ?>')">Enroll Now</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div class="testimonials">
            <div class="container">
                <div class="section-title">
                    <h2>What Our Students Say</h2>
                    <p>Hear from our students about their learning experience with Skwela.</p>
                </div>
                <div class="testimonials-grid">
                    <?php
                    $testimonials = getTestimonials();
                    foreach ($testimonials as $testimonial): 
                    ?>
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "<?php echo $testimonial['content']; ?>"
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="<?php echo $testimonial['avatar_url']; ?>" alt="<?php echo $testimonial['author']; ?>">
                            </div>
                            <div>
                                <h4><?php echo $testimonial['author']; ?></h4>
                                <p><?php echo $testimonial['position']; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="cta">
            <div class="container">
                <h2>Start Your Learning Journey Today</h2>
                <p>Join thousands of students learning with Skwela. Get access to all courses with our free trial.</p>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="btn btn-primary" data-page="courses">Browse Courses</button>
                <?php else: ?>
                    <button class="btn btn-primary" onclick="openModal('registerModal')">Get Started for Free</button>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Other Page Sections -->
    <section id="courses" class="page-section">
        <div class="container">
            <div class="section-title">
                <h2>All Courses</h2>
                <p>Browse our complete catalog of courses</p>
            </div>
            <div class="courses-grid">
                <?php
                $allCourses = getAllCourses();
                foreach ($allCourses as $course): 
                ?>
                <div class="course-card">
                    <div class="course-image">
                        <img src="<?php echo $course['image_url']; ?>" alt="<?php echo $course['title']; ?>">
                        <div class="course-image-text"><?php echo $course['category']; ?></div>
                    </div>
                    <div class="course-content">
                        <h3><?php echo $course['title']; ?></h3>
                        <p><?php echo $course['description']; ?></p>
                        <div class="course-info">
                            <span><i class="far fa-clock"></i> <?php echo $course['duration']; ?> hours</span>
                            <span><i class="fas fa-user-graduate"></i> <?php echo $course['rating']; ?> (<?php echo $course['enrollment_count']; ?>)</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse(<?php echo $course['id']; ?>, '<?php echo $course['title']; ?>')">Enroll Now</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="features" class="page-section">
        <div class="container">
            <div class="section-title">
                <h2>Platform Features</h2>
                <p>Discover what makes Skwela the best learning platform</p>
            </div>
            <div class="features-grid">
                <?php
                $features = getFeatures();
                foreach ($features as $feature): 
                ?>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="<?php echo $feature['icon']; ?>"></i>
                    </div>
                    <h3><?php echo $feature['title']; ?></h3>
                    <p><?php echo $feature['description']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="pricing" class="page-section">
        <div class="container">
            <div class="section-title">
                <h2>Pricing Plans</h2>
                <p>Choose the plan that works best for you</p>
            </div>
            <div class="pricing-grid">
                <?php
                $plans = getPricingPlans();
                foreach ($plans as $plan): 
                ?>
                <div class="pricing-card">
                    <h3><?php echo $plan['name']; ?></h3>
                    <div class="price"><?php echo $plan['price']; ?></div>
                    <div class="period"><?php echo $plan['period']; ?></div>
                    <ul>
                        <?php foreach (explode(',', $plan['features']) as $feature): ?>
                            <li><i class="fas fa-check"></i> <?php echo trim($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button class="btn btn-primary" onclick="selectPlan(<?php echo $plan['id']; ?>)">Select Plan</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="about" class="page-section">
        <div class="container">
            <div class="section-title">
                <h2>About Skwela</h2>
                <p>Learn more about our mission and team</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Our Mission</h3>
                    <p>Skwela was founded with the mission to make quality education accessible to everyone, everywhere. We believe that learning should be engaging, flexible, and tailored to individual needs.</p>
                    
                    <h3>Our Story</h3>
                    <p>Founded in 2020, Skwela has grown to serve over 100,000 students across 50 countries. Our team of educators, designers, and developers work tirelessly to create the best learning experience.</p>
                </div>
                <div class="team-grid">
                    <h3>Our Team</h3>
                    <div class="team-members">
                        <?php
                        $teamMembers = getTeamMembers();
                        foreach ($teamMembers as $member): 
                        ?>
                        <div class="team-member">
                            <div class="member-avatar">
                                <img src="<?php echo $member['avatar_url']; ?>" alt="<?php echo $member['name']; ?>">
                            </div>
                            <h4><?php echo $member['name']; ?></h4>
                            <p><?php echo $member['position']; ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if(isset($_SESSION['user_id'])): ?>
    <section id="dashboard" class="page-section">
        <div class="container">
            <div class="section-title">
                <h2>My Dashboard</h2>
                <p>Manage your learning journey</p>
            </div>
            <div class="dashboard-content">
                <div class="dashboard-sidebar">
                    <div class="user-info">
                        <div class="user-avatar">
                            <img src="https://randomuser.me/api/portraits/<?php echo $_SESSION['user_gender'] ?? 'men'; ?>/<?php echo $_SESSION['user_id'] % 100; ?>.jpg" alt="<?php echo $_SESSION['user_name']; ?>">
                        </div>
                        <h3><?php echo $_SESSION['user_name']; ?></h3>
                        <p>Member since: <?php echo date('M Y', strtotime($_SESSION['join_date'])); ?></p>
                    </div>
                    <ul class="dashboard-menu">
                        <li><a href="#" class="active" data-tab="my-courses">My Courses</a></li>
                        <li><a href="#" data-tab="my-progress">My Progress</a></li>
                        <li><a href="#" data-tab="account-settings">Account Settings</a></li>
                    </ul>
                </div>
                <div class="dashboard-main">
                    <div id="my-courses" class="dashboard-tab active">
                        <h3>My Enrolled Courses</h3>
                        <div class="enrolled-courses">
                            <?php
                            $enrolledCourses = getUserEnrolledCourses($_SESSION['user_id']);
                            if (count($enrolledCourses) > 0):
                                foreach ($enrolledCourses as $course): 
                            ?>
                            <div class="enrolled-course">
                                <div class="course-thumb">
                                    <img src="<?php echo $course['image_url']; ?>" alt="<?php echo $course['title']; ?>">
                                </div>
                                <div class="course-details">
                                    <h4><?php echo $course['title']; ?></h4>
                                    <p><?php echo $course['description']; ?></p>
                                    <div class="progress-bar">
                                        <div class="progress" style="width: <?php echo $course['progress']; ?>%"></div>
                                    </div>
                                    <span><?php echo $course['progress']; ?>% Complete</span>
                                </div>
                                <div class="course-actions">
                                    <button class="btn btn-primary" onclick="continueLearning(<?php echo $course['id']; ?>)">Continue</button>
                                </div>
                            </div>
                            <?php 
                                endforeach;
                            else:
                            ?>
                            <p>You haven't enrolled in any courses yet. <a href="#" data-page="courses">Browse our courses</a> to get started.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="my-progress" class="dashboard-tab">
                        <h3>My Learning Progress</h3>
                        <div class="progress-stats">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="stat-info">
                                    <h4>Enrolled Courses</h4>
                                    <p><?php echo count($enrolledCourses); ?></p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="stat-info">
                                    <h4>Completed Courses</h4>
                                    <p><?php echo count(array_filter($enrolledCourses, function($course) { return $course['progress'] == 100; })); ?></p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="stat-info">
                                    <h4>Learning Hours</h4>
                                    <p><?php echo array_sum(array_column($enrolledCourses, 'duration')) / 10; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="account-settings" class="dashboard-tab">
                        <h3>Account Settings</h3>
                        <form id="profile-form" class="account-form">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" value="<?php echo $_SESSION['user_name']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" value="<?php echo $_SESSION['user_email']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="password">New Password (leave blank to keep current)</label>
                                <input type="password" id="password">
                            </div>
                            <div class="form-group">
                                <label for="confirm-password">Confirm New Password</label>
                                <input type="password" id="confirm-password">
                            </div>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Skwela</h3>
                    <p>Learn something new every day with our curated courses from experts around the world.</p>
                    <div class="social-links">
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="#" data-page="about">About Us</a></li>
                        <li><a href="#" onclick="showComingSoon()">Careers</a></li>
                        <li><a href="#" onclick="showComingSoon()">Blog</a></li>
                        <li><a href="#" onclick="showComingSoon()">Press</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#" onclick="showComingSoon()">Help Center</a></li>
                        <li><a href="#" onclick="showComingSoon()">FAQs</a></li>
                        <li><a href="#" onclick="showComingSoon()">Contact Us</a></li>
                        <li><a href="#" onclick="showComingSoon()">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter to get updates on new courses and features.</p>
                    <form id="newsletter-form">
                        <div class="form-group">
                            <input type="email" id="newsletter-email" placeholder="Your email address" required>
                        </div>
                        <button type="submit" class="form-submit">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Skwela Learning Platform. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Login to Your Account</h2>
                <button class="close-modal" onclick="closeModal('loginModal')">&times;</button>
            </div>
            <form id="login-form">
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" placeholder="Your email address" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" placeholder="Your password" required>
                </div>
                <button type="submit" class="form-submit">Login</button>
            </form>
            <p style="text-align: center; margin-top: 20px;">
                Don't have an account? <a href="#" style="color: var(--primary);" onclick="openModal('registerModal'); closeModal('loginModal')">Sign Up</a>
            </p>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create an Account</h2>
                <button class="close-modal" onclick="closeModal('registerModal')">&times;</button>
            </div>
            <form id="register-form">
                <div class="form-group">
                    <label for="register-name">Full Name</label>
                    <input type="text" id="register-name" placeholder="Your full name" required>
                </div>
                <div class="form-group">
                    <label for="register-email">Email</label>
                    <input type="email" id="register-email" placeholder="Your email address" required>
                </div>
                <div class="form-group">
                    <label for="register-password">Password</label>
                    <input type="password" id="register-password" placeholder="Create a password" required>
                </div>
                <div class="form-group">
                    <label for="register-confirm-password">Confirm Password</label>
                    <input type="password" id="register-confirm-password" placeholder="Confirm your password" required>
                </div>
                <button type="submit" class="form-submit">Create Account</button>
            </form>
            <p style="text-align: center; margin-top: 20px;">
                Already have an account? <a href="#" style="color: var(--primary);" onclick="openModal('loginModal'); closeModal('registerModal')">Login</a>
            </p>
        </div>
    </div>

    <!-- Enrollment Modal -->
    <div class="modal" id="enrollmentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Enroll in <span id="enrollment-course-title"></span></h2>
                <button class="close-modal" onclick="closeModal('enrollmentModal')">&times;</button>
            </div>
            <div class="enrollment-steps">
                <div class="enrollment-step">
                    <div class="step-number">1</div>
                    <div>
                        <h3>Create an Account</h3>
                        <p>Sign up for a free account to get started with your learning journey.</p>
                        <button class="btn btn-primary" onclick="openModal('registerModal'); closeModal('enrollmentModal')">Sign Up Now</button>
                    </div>
                </div>
                <div class="enrollment-step">
                    <div class="step-number">2</div>
                    <div>
                        <h3>Choose Your Plan</h3>
                        <p>Select a subscription plan that fits your learning needs and budget.</p>
                        <button class="btn btn-outline" data-page="pricing" onclick="navigateToPage('pricing'); closeModal('enrollmentModal')">View Plans</button>
                    </div>
                </div>
                <div class="enrollment-step">
                    <div class="step-number">3</div>
                    <div>
                        <h3>Start Learning</h3>
                        <p>Access your course immediately after enrollment and begin your lessons.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>