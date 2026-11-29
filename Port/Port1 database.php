<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "codergirl_portfolio";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create tables if they don't exist
$sql_contacts = "CREATE TABLE IF NOT EXISTS contacts (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_projects = "CREATE TABLE IF NOT EXISTS projects (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    project_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_contacts) === FALSE) {
    echo "Error creating table: " . $conn->error;
}

if ($conn->query($sql_users) === FALSE) {
    echo "Error creating table: " . $conn->error;
}

if ($conn->query($sql_projects) === FALSE) {
    echo "Error creating table: " . $conn->error;
}

// Insert sample projects if table is empty
$check_projects = "SELECT COUNT(*) as count FROM projects";
$result = $conn->query($check_projects);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $sample_projects = [
        [
            "title" => "E-Commerce Website",
            "description" => "A fully responsive e-commerce website with product filtering, cart functionality, and checkout process.",
            "image_url" => "https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
            "project_url" => "#"
        ],
        [
            "title" => "Travel Blog",
            "description" => "A travel blog with dynamic content management, user comments, and social media integration.",
            "image_url" => "https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
            "project_url" => "#"
        ],
        [
            "title" => "Fitness App",
            "description" => "A fitness tracking application with workout plans, progress charts, and nutrition guidance.",
            "image_url" => "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
            "project_url" => "#"
        ]
    ];
    
    foreach ($sample_projects as $project) {
        $stmt = $conn->prepare("INSERT INTO projects (title, description, image_url, project_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $project['title'], $project['description'], $project['image_url'], $project['project_url']);
        $stmt->execute();
    }
}
?>