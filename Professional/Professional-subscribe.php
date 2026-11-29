<?php
// subscribe.php - Newsletter subscription handler
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    
    // Validate email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Please provide a valid email address.";
        exit;
    }
    
    // Check if email already exists
    $sql = "SELECT id FROM subscribers WHERE email = ?";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $param_email);
        $param_email = $email;
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) == 1) {
                echo "You're already subscribed to our newsletter.";
            } else {
                // Insert new subscriber
                $sql = "INSERT INTO subscribers (email, subscribed_at) VALUES (?, NOW())";
                
                if ($stmt = mysqli_prepare($link, $sql)) {
                    mysqli_stmt_bind_param($stmt, "s", $param_email);
                    $param_email = $email;
                    
                    if (mysqli_stmt_execute($stmt)) {
                        echo "Thank you for subscribing to our newsletter!";
                    } else {
                        echo "Oops! Something went wrong. Please try again later.";
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
    }
    
    mysqli_close($link);
} else {
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>