<?php
$host = "localhost";   // Database server
$user = "root";        // Database username (default in XAMPP/WAMP)
$pass = "";            // Database password (empty for default in XAMPP)
$dbname = "test_db";   // Database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "Database connected successfully ";
}
?>
