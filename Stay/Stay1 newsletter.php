<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    // Validate email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address.';
        header('Location: index.php');
        exit;
    }
    
    // Check if email already subscribed
    $sql = "SELECT id FROM newsletter_subscribers WHERE email = :email";
    
    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                $_SESSION['error'] = 'This email is already subscribed.';
                header('Location: index.php');
                exit;
            }
        }
        
        unset($stmt);
    }
    
    // Insert new subscriber
    $sql = "INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (:email, NOW())";
    
    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Thank you for subscribing to our newsletter!';
        } else {
            $_SESSION['error'] = 'Something went wrong. Please try again later.';
        }
        
        unset($stmt);
    }
    
    header('Location: index.php');
    exit;
}
?>