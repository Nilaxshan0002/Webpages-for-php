<?php
// Include configuration
include 'config.php';

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input data
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($message)) {
        die("Please fill all required fields.");
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }
    
    // Prepare an insert statement
    $sql = "INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)";
    
    if ($stmt = $pdo->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $stmt->bindParam(":message", $message, PDO::PARAM_STR);
        
        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Send email notification (in a real application)
            $to = "admin@dreamcode.com";
            $subject = "New Contact Form Submission";
            $email_message = "Name: $name\nEmail: $email\nMessage:\n$message";
            $headers = "From: $email";
            
            // In a real application, you would uncomment this:
            // mail($to, $subject, $email_message, $headers);
            
            // Redirect back to home page with success message
            header("Location: index.php?contact=success");
            exit();
        } else {
            echo "Something went wrong. Please try again later.";
        }
        
        // Close statement
        unset($stmt);
    }
}

// Close connection
unset($pdo);
?>