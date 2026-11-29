<?php
// Include database configuration
include 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoderGirl | Web Developer & Designer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">Coder<span>Girl</span></a>
                <ul class="nav-menu">
                    <li class="nav-item"><a href="#home" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
                    <li class="nav-item"><a href="#projects" class="nav-link">Projects</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
                    <li class="nav-item"><a href="#" class="nav-link" id="registerBtn">Register</a></li>
                    <li class="nav-item"><a href="admin/login.php" class="nav-link">Admin</a></li>
                </ul>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Home Section -->
    <section class="home" id="home">
        <div class="container" style="display: flex; align-items: center;">
            <div class="home-img">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=388&q=80" alt="CoderGirl">
            </div>
            <div class="home-content">
                <div class="hello">Hello,</div>
                <h1>It's Me CoderGirl</h1>
                <p>I'm a Web Developer & Designer creating beautiful and functional web projects. I specialize in front-end development and user experience design with a passion for clean code and pixel-perfect designs.</p>
                <a href="#contact" class="btn">Hire Me</a>
                <div class="social-icons">
                    <a href="https://github.com" target="_blank"><i class="fab fa-github"></i></a>
                    <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title">My <span>Services</span></h2>
            <div class="services-container">
                <div class="service-box">
                    <i class="fas fa-code"></i>
                    <h3>Web Development</h3>
                    <p>Custom website development using modern technologies like HTML5, CSS3, JavaScript, and PHP to create responsive and dynamic websites.</p>
                </div>
                <div class="service-box">
                    <i class="fas fa-paint-brush"></i>
                    <h3>Web Design</h3>
                    <p>Creative and user-friendly designs that enhance user experience and reflect your brand identity across all devices.</p>
                </div>
                <div class="service-box">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>Responsive Design</h3>
                    <p>Websites that look great and function perfectly on all devices from desktops to smartphones and tablets.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="projects" id="projects">
        <div class="container">
            <h2 class="section-title">My <span>Projects</span></h2>
            <div class="projects-container">
                <?php
                // Fetch projects from database
                $sql = "SELECT * FROM projects ORDER BY created_at DESC LIMIT 3";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="project-box">';
                        echo '<img src="' . $row["image_url"] . '" alt="' . $row["title"] . '">';
                        echo '<h3>' . $row["title"] . '</h3>';
                        echo '<p>' . $row["description"] . '</p>';
                        echo '<a href="' . $row["project_url"] . '" class="btn" target="_blank">View Project</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No projects found.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2 class="section-title">Contact <span>Me</span></h2>
            <form class="contact-form" id="contactForm" action="process_form.php" method="POST">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea id="message" name="message" class="form-control" placeholder="Enter your message" required></textarea>
                </div>
                <button type="submit" name="submit_contact" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Register Form -->
    <div class="container">
        <div class="register-container" id="registerContainer">
            <h2>Create an Account</h2>
            <form id="registerForm" action="process_register.php" method="POST">
                <div class="form-group">
                    <label for="reg-name">Full Name</label>
                    <input type="text" id="reg-name" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="reg-email">Email Address</label>
                    <input type="email" id="reg-email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="reg-password">Password</label>
                    <input type="password" id="reg-password" name="password" class="form-control" placeholder="Create a password" required>
                </div>
                <button type="submit" name="submit_register" class="btn">Register</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-text">
                <p>&copy; <?php echo date("Y"); ?> CoderGirl. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>