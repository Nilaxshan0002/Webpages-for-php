<?php
session_start();
include 'includes/header.php';
include 'database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebCraft - Website Builder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <span class="logo-icon"><i class="fas fa-globe"></i></span>
                <span>WebCraft Studio</span>
            </div>
            <nav>
                <ul>
                    <li><a href="#" class="active">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#templates">Templates</a></li>
                    <li><a href="#" onclick="openModal('contactModal')">Contact</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                    <li><a href="#" onclick="openModal('loginModal')">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>

        <section class="hero">
            <h1>Create Your Professional Website in Minutes</h1>
            <p>No coding skills required. Our intuitive website builder helps you create a stunning online presence with drag-and-drop simplicity.</p>
            <div class="cta-buttons">
                <button class="btn btn-primary" onclick="openModal('signupModal')">Get Started</button>
                <button class="btn btn-secondary" onclick="openModal('demoModal')">View Demo</button>
            </div>
        </section>

        <section id="features" class="features">
            <div class="feature-card">
                <div class="feature-content">
                    <div class="feature-icon"><i class="fas fa-mouse-pointer"></i></div>
                    <h3>Drag & Drop Builder</h3>
                    <p>Easily create your website by dragging elements to the canvas. No technical knowledge needed.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-content">
                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>Mobile Responsive</h3>
                    <p>All websites created with our platform automatically look great on all devices.</p>
                </div>
            </div>
            <div class="feature-card">
                <div class="feature-content">
                    <div class="feature-icon"><i class="fas fa-paint-brush"></i></div>
                    <h3>Customizable Templates</h3>
                    <p>Choose from dozens of professionally designed templates and customize to your needs.</p>
                </div>
            </div>
        </section>

        <section id="templates" class="templates">
            <h2 class="section-title">Website Templates</h2>
            <div class="template-gallery">
                <?php
                $templates = get_templates();
                foreach($templates as $template): 
                ?>
                <div class="template">
                    <div class="template-img" style="background: linear-gradient(45deg, <?php echo $template['color1']; ?>, <?php echo $template['color2']; ?>);">
                        <img src="<?php echo $template['image']; ?>" alt="<?php echo $template['name']; ?>">
                    </div>
                    <div class="template-content">
                        <h3><?php echo $template['name']; ?></h3>
                        <p><?php echo $template['description']; ?></p>
                        <button class="btn btn-primary" style="margin-top: 15px;" onclick="openModal('<?php echo $template['modal_id']; ?>')">Preview</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <footer>
            <p>© <?php echo date('Y'); ?> WebCraft Studio. All rights reserved.</p>
            <p>Create your own website with our easy-to-use platform.</p>
        </footer>
    </div>

    <!-- Signup Modal -->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('signupModal')">&times;</button>
            <div class="modal-header">
                <h2>Create Your Account</h2>
            </div>
            <form id="signupForm" action="process.php" method="POST">
                <input type="hidden" name="action" value="signup">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Sign Up & Get Started</button>
            </form>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('loginModal')">&times;</button>
            <div class="modal-header">
                <h2>Login to Your Account</h2>
            </div>
            <form id="loginForm" action="process.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
        </div>
    </div>

    <!-- Demo Modal -->
    <div id="demoModal" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('demoModal')">&times;</button>
            <div class="modal-header">
                <h2>Website Builder Demo</h2>
            </div>
            <div class="template-preview">
                <div class="preview-image">
                    <img src="https://images.unsplash.com/photo-1610563166150-b34df4f3bcd6?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80" alt="Website Builder Interface">
                </div>
                <div class="preview-details">
                    <h3>Interactive Website Builder</h3>
                    <p>Experience our powerful drag-and-drop website builder with this interactive demo.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Drag and drop elements</li>
                        <li><i class="fas fa-check-circle"></i> Real-time preview</li>
                        <li><i class="fas fa-check-circle"></i> Mobile responsive editing</li>
                        <li><i class="fas fa-check-circle"></i> Dozens of pre-designed sections</li>
                    </ul>
                    <button class="btn btn-primary">Try Interactive Demo</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Template Modals -->
    <?php foreach($templates as $template): ?>
    <div id="<?php echo $template['modal_id']; ?>" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('<?php echo $template['modal_id']; ?>')">&times;</button>
            <div class="modal-header">
                <h2><?php echo $template['name']; ?> Template</h2>
            </div>
            <div class="template-preview">
                <div class="preview-image">
                    <img src="<?php echo $template['image']; ?>" alt="<?php echo $template['name']; ?> Template">
                </div>
                <div class="preview-details">
                    <h3><?php echo $template['name']; ?> Template</h3>
                    <p><?php echo $template['full_description']; ?></p>
                    <ul class="feature-list">
                        <?php foreach($template['features'] as $feature): ?>
                        <li><i class="fas fa-check-circle"></i> <?php echo $feature; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="btn btn-primary" onclick="useTemplate(<?php echo $template['id']; ?>)">Use This Template</button>
                    <?php else: ?>
                    <button class="btn btn-primary" onclick="openModal('signupModal')">Sign Up to Use This Template</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Contact Modal -->
    <div id="contactModal" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('contactModal')">&times;</button>
            <div class="modal-header">
                <h2>Contact Us</h2>
            </div>
            <form id="contactForm" action="process.php" method="POST">
                <input type="hidden" name="action" value="contact">
                <div class="form-group">
                    <label for="contactName">Your Name</label>
                    <input type="text" id="contactName" name="name" class="form-control" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label for="contactEmail">Email Address</label>
                    <input type="email" id="contactEmail" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" class="form-control" rows="4" placeholder="Your message" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>