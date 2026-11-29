<?php
// Include database connection
require_once 'database.php';

// Get all users from database
$users = [];
$result = $conn->query("SELECT * FROM users");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

// Get trending topics
$trending = [];
$trending_result = $conn->query("SELECT * FROM trending ORDER BY count DESC LIMIT 5");
if ($trending_result->num_rows > 0) {
    while($row = $trending_result->fetch_assoc()) {
        $trending[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect & Follow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">Connect</div>
            <div class="tagline">Follow your favorite creators and stay connected with trending topics</div>
        </header>
        
        <div class="content">
            <div class="profiles">
                <h2 class="section-title">People to Follow</h2>
                
                <?php foreach ($users as $user): ?>
                <div class="profile-card" data-user-id="<?php echo $user['id']; ?>">
                    <div class="avatar">
                        <img src="<?php echo $user['avatar']; ?>" alt="<?php echo $user['name']; ?>">
                    </div>
                    <div class="profile-info">
                        <div class="profile-name"><?php echo $user['name']; ?></div>
                        <div class="profile-title"><?php echo $user['title']; ?></div>
                        <div class="profile-stats"><?php echo number_format($user['followers']); ?> followers • <?php echo $user['posts']; ?> posts</div>
                    </div>
                    <button class="follow-btn" onclick="toggleFollow(this, <?php echo $user['id']; ?>)">
                        <?php echo ($user['is_following'] ? 'Following' : 'Follow'); ?>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="sidebar">
                <div class="search-box">
                    <input type="text" class="search-input" placeholder="Search people..." onkeyup="performSearch()">
                    <button class="search-btn"><i class="fas fa-search"></i></button>
                </div>
                
                <div class="trending-header">
                    <h3 class="sidebar-title">Trending Now</h3>
                    <a href="#" class="view-all">View all</a>
                </div>
                <ul class="trending-list">
                    <?php foreach ($trending as $topic): ?>
                    <li class="trending-item" onclick="searchTrending('<?php echo $topic['hashtag']; ?>')">
                        <span class="hashtag"><?php echo $topic['hashtag']; ?></span>
                        <span class="count"><?php echo number_format($topic['count']); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                
                <h3 class="sidebar-title">Connect With Us</h3>
                <div class="social-icons">
                    <a href="https://facebook.com" class="social-icon" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" class="social-icon" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com" class="social-icon" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://youtube.com" class="social-icon" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        
        <footer>
            <p>&copy; 2023 Connect - Social Follow Platform. All rights reserved.</p>
        </footer>
    </div>
    
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notification-text"></span>
    </div>

    <script src="script.js"></script>
</body>
</html>