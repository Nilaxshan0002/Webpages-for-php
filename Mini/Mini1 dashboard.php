<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get registration details
$stmt = $pdo->prepare("SELECT * FROM registrations WHERE user_id = ?");
$stmt->execute([$user_id]);
$registration = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mini Hackathon</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">MiniHackathon</a>
                <ul class="nav-links">
                    <li><a href="index.php#about">About</a></li>
                    <li><a href="index.php#schedule">Schedule</a></li>
                    <li><a href="index.php#prizes">Prizes</a></li>
                    <li><a href="index.php#faq">FAQ</a></li>
                    <li><a href="dashboard.php" class="btn">Dashboard</a></li>
                    <li><a href="logout.php" class="btn">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="dashboard">
        <div class="container">
            <div class="dashboard-container">
                <div class="dashboard-header">
                    <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                    <p>Your hackathon dashboard</p>
                </div>

                <div class="user-info">
                    <h3>Your Information</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?: 'Not provided'); ?>
                        </div>
                        <div class="info-item">
                            <strong>Team:</strong> <?php echo htmlspecialchars($user['team_name'] ?: 'Not specified'); ?>
                        </div>
                        <div class="info-item">
                            <strong>Experience:</strong> <?php echo ucfirst($user['experience_level']); ?>
                        </div>
                        <div class="info-item">
                            <strong>Registered on:</strong> <?php echo date('F j, Y', strtotime($registration['registration_date'])); ?>
                        </div>
                    </div>
                </div>

                <div class="user-message">
                    <h3>Your Message</h3>
                    <div class="info-item">
                        <?php echo htmlspecialchars($user['message'] ?: 'No message provided'); ?>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 40px;">
                    <a href="index.php" class="btn">Back to Home</a>
                </div>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>