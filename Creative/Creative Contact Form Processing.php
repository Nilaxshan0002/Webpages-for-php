<?php
// contact_form.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    
    // Validate inputs
    if (!empty($name) && !empty($email) && !empty($message)) {
        // Send email
        $to = "hello@freelancer.com";
        $subject = "New Contact Form Submission from Portfolio";
        $body = "Name: $name\nEmail: $email\nMessage: $message";
        $headers = "From: $email";
        
        if (mail($to, $subject, $body, $headers)) {
            echo "Thank you for your message! I will get back to you soon.";
        } else {
            echo "Sorry, there was an error sending your message. Please try again.";
        }
    } else {
        echo "Please fill in all required fields.";
    }
}
?>