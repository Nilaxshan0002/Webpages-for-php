<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Validate input
    if (empty($name) || empty($email) || empty($message)) {
        echo "Please fill in all fields.";
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }
    
    // Insert into database
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    
    if ($stmt->execute()) {
        // Send email notification (you would configure this for your server)
        $to = "your-email@example.com";
        $subject = "New Contact Form Submission from $name";
        $email_message = "Name: $name\nEmail: $email\nMessage: $message";
        $headers = "From: $email";
        
        // mail($to, $subject, $email_message, $headers);
        
        echo "success";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
    
    // Redirect back to the form with success message
    header("Location: index.php?message=success#contact");
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>