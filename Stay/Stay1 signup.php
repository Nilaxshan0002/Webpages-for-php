<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['error'] = 'Please fill in all fields.';
        header('Location: index.php');
        exit;
    }
    
    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Passwords do not match.';
        header('Location: index.php');
        exit;
    }
    
    if (strlen($password) < 6) {
        $_SESSION['error'] = 'Password must be at least 6 characters.';
        header('Location: index.php');
        exit;
    }
    
    // Check if email already exists
    $sql = "SELECT id FROM users WHERE email = :email";
    
    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                $_SESSION['error'] = 'This email is already taken.';
                header('Location: index.php');
                exit;
            }
        }
        
        unset($stmt);
    }
    
    // Create username from name
    $username = strtolower(str_replace(' ', '', $name));
    $base_username = $username;
    $counter = 1;
    
    // Ensure username is unique
    while (true) {
        $sql = "SELECT id FROM users WHERE username = :username";
        
        if ($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                if ($stmt->rowCount() == 0) {
                    break;
                } else {
                    $username = $base_username . $counter;
                    $counter++;
                }
            }
            
            unset($stmt);
        }
    }
    
    // Insert new user
    $sql = "INSERT INTO users (username, name, email, password) VALUES (:username, :name, :email, :password)";
    
    if ($stmt = $pdo->prepare($sql)) {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['username'] = $username;
            $_SESSION['success'] = 'Account created successfully!';
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['error'] = 'Something went wrong. Please try again later.';
        }
        
        unset($stmt);
    }
    
    header('Location: index.php');
    exit;
}
?>