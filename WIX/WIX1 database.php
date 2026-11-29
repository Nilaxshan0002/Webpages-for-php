<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'webcraft_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Create tables if they don't exist
function initializeDatabase() {
    $pdo = getDBConnection();
    
    // Users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Contacts table
    $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Testimonials table
    $pdo->exec("CREATE TABLE IF NOT EXISTS testimonials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        author VARCHAR(100) NOT NULL,
        position VARCHAR(100) NOT NULL,
        content TEXT NOT NULL,
        avatar VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert sample testimonials if table is empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM testimonials");
    if ($stmt->fetchColumn() == 0) {
        $testimonials = [
            [
                'author' => 'Sarah Johnson',
                'position' => 'Web Designer',
                'content' => 'WebCraft has transformed how I create websites for my clients. The intuitive interface and powerful features save me hours of work.',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80'
            ],
            [
                'author' => 'Michael Rodriguez',
                'position' => 'Online Store Owner',
                'content' => 'I built my e-commerce store in just one weekend without any coding knowledge. The results are professional and conversion rates are high.',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80'
            ],
            [
                'author' => 'Emily Johnson',
                'position' => 'Business Owner',
                'content' => 'As a small business owner, WebCraft gave me the tools to create a professional website that represents my brand perfectly.',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80'
            ]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO testimonials (author, position, content, avatar) VALUES (?, ?, ?, ?)");
        foreach ($testimonials as $testimonial) {
            $stmt->execute([$testimonial['author'], $testimonial['position'], $testimonial['content'], $testimonial['avatar']]);
        }
    }
}

// Initialize database when this file is included
initializeDatabase();
?>