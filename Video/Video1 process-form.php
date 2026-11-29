<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $service = htmlspecialchars($_POST['service']);
    $message = htmlspecialchars($_POST['message']);
    
    // In a real application, you would save this to a database
    // For demo purposes, we'll just show a success message
    
    // Redirect to thank you page
    header("Location: thank-you.php?name=" . urlencode($name));
    exit();
} else {
    // If someone tries to access this page directly, redirect to home
    header("Location: index.php");
    exit();
}
?>