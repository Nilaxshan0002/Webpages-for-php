<?php
// Include database configuration
require_once 'database.php';

// Initialize variables
$name = $email = $service = $message = '';
$errors = [];
$success = false;

// Process form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Validate and sanitize input data
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    
    // Validate data
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($service)) {
        $errors[] = "Service selection is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        try {
            $pdo = getDBConnection();
            
            $sql = "INSERT INTO contacts (name, email, service, message) 
                    VALUES (:name, :email, :service, :message)";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':service', $service, PDO::PARAM_STR);
            $stmt->bindParam(':message', $message, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                $success = true;
                
                // Send email notification (optional)
                $to = "info@appdevconsultants.com";
                $subject = "New Contact Form Submission";
                $emailMessage = "Name: $name\nEmail: $email\nService: $service\nMessage: $message";
                $headers = "From: $email";
                
                // Uncomment to actually send email
                // mail($to, $subject, $emailMessage, $headers);
                
                // Reset form fields
                $name = $email = $service = $message = '';
            }
        } catch(PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

// Redirect back to form with status
if ($success) {
    header("Location: index.php?success=true");
    exit();
} else {
    // Store errors in session to display on redirect
    session_start();
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_data'] = [
        'name' => $name,
        'email' => $email,
        'service' => $service,
        'message' => $message
    ];
    header("Location: index.php?success=false");
    exit();
}
?>