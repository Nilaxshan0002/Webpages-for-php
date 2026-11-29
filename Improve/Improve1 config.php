<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'dreamcode_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

// Create tables if they don't exist
$contactsTable = "CREATE TABLE IF NOT EXISTS contacts (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$downloadsTable = "CREATE TABLE IF NOT EXISTS downloads (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    app_name VARCHAR(100) NOT NULL,
    platform VARCHAR(50) NOT NULL,
    ip_address VARCHAR(50) NOT NULL,
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

try {
    $pdo->exec($contactsTable);
    $pdo->exec($downloadsTable);
} catch(PDOException $e) {
    die("ERROR: Could not create tables. " . $e->getMessage());
}
?>