<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <div class="container">
        <nav>
            <a href="#" class="logo">
                <i class="fas fa-drafting-compass"></i>
                WebCraft
            </a>
            <ul class="nav-links">
                <li><a href="#features">Features</a></li>
                <li><a href="#templates">Templates</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="auth-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="logout.php" class="btn btn-outline">Log Out</a>
                <?php else: ?>
                    <a href="#" class="btn btn-outline" id="loginBtn">Log In</a>
                    <a href="#" class="btn btn-primary" id="signupBtn">Sign Up</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>