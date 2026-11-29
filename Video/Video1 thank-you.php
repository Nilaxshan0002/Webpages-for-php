<?php
include 'database.php';

$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - VideoPro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Video<span>Pro</span></a>
        </nav>
    </header>

    <section class="section">
        <div class="section-title">
            <h2>Thank You, <?php echo $name; ?>!</h2>
            <p>We've received your message and will get back to you soon.</p>
            <a href="index.php" class="btn">Return to Home</a>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <h3>VideoPro</h3>
            <p>Professional videography services for all occasions</p>
            <p>&copy; 2023 VideoPro. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>