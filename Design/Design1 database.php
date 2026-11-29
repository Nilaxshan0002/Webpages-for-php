<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'appdev_consultants');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("ERROR: Could not connect. " . $e->getMessage());
    }
}

// Create contacts table if it doesn't exist
function createContactsTable() {
    try {
        $pdo = getDBConnection();
        
        $sql = "CREATE TABLE IF NOT EXISTS contacts (
            id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            service VARCHAR(50) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        $pdo->exec($sql);
    } catch(PDOException $e) {
        die("ERROR: Could not create table. " . $e->getMessage());
    }
}

// Initialize database and table
createContactsTable();
?>