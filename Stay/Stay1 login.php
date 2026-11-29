<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields.';
        header('Location: index.php');
        exit;
    }
    
    // Check if user exists
    $sql = "SELECT id, username, password FROM users WHERE email = :email";
    
    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                $hashed_password = $user['password'];
                
                // Verify password
                if (password_verify($password, $hashed_password)) {
                    // Password is correct, start a new session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    
                    // Redirect user to home page
                    header('Location: index.php');
                    exit;
                } else {
                    $_SESSION['error'] = 'Invalid email or password.';
                }
            } else {
                $_SESSION['error'] = 'Invalid email or password.';
            }
        } else {
            $_SESSION['error'] = 'Something went wrong. Please try again later.';
        }
        
        unset($stmt);
    }
    
    header('Location: index.php');
    exit;
}
?>