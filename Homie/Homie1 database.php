<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "connect_follow";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create tables if they don't exist
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    title VARCHAR(200) NOT NULL,
    avatar VARCHAR(300) NOT NULL,
    followers INT(10) DEFAULT 0,
    posts INT(10) DEFAULT 0,
    is_following BOOLEAN DEFAULT FALSE,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

$sql_trending = "CREATE TABLE IF NOT EXISTS trending (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hashtag VARCHAR(100) NOT NULL,
    count INT(10) DEFAULT 0,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql_users) === TRUE && $conn->query($sql_trending) === TRUE) {
    // Insert sample data if tables are empty
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        $sample_users = [
            ["Patrick Village", "Food Blogger • Recipe Creator • Chef", "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80", 12000, 345, false],
            ["Nasso Pistlar", "Travel Photographer • Adventurer", "https://images.unsplash.com/photo-1552058544-f2b08422138a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80", 45000, 128, false],
            ["Marcos Motel", "Lifestyle Influencer • Entrepreneur", "https://images.unsplash.com/photo-1567532939604-b6b5b0db1604?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80", 89000, 512, false],
            ["Sarah Johnson", "Fitness Coach • Nutritionist", "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80", 67000, 231, false],
            ["Michael Chen", "Tech Reviewer • Gadget Expert", "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80", 102000, 417, false],
            ["Emma Wilson", "Fashion Designer • Style Influencer", "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=200&q=80", 78000, 304, false]
        ];
        
        $stmt = $conn->prepare("INSERT INTO users (name, title, avatar, followers, posts, is_following) VALUES (?, ?, ?, ?, ?, ?)");
        
        foreach ($sample_users as $user) {
            $stmt->bind_param("sssiib", $user[0], $user[1], $user[2], $user[3], $user[4], $user[5]);
            $stmt->execute();
        }
        
        $stmt->close();
    }
    
    $result = $conn->query("SELECT COUNT(*) as count FROM trending");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        $sample_trending = [
            ["#SummerRecipes", 12500],
            ["#TravelDiaries", 8700],
            ["#HomeWorkout", 5300],
            ["#FoodBlogger", 4900],
            ["#ExploreWorld", 3800]
        ];
        
        $stmt = $conn->prepare("INSERT INTO trending (hashtag, count) VALUES (?, ?)");
        
        foreach ($sample_trending as $topic) {
            $stmt->bind_param("si", $topic[0], $topic[1]);
            $stmt->execute();
        }
        
        $stmt->close();
    }
}
?>