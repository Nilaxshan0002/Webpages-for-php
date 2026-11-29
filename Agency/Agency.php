<?php
// PHP form handling simulation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    
    // Validate inputs
    if (!empty($name) && !empty($email) && !empty($message)) {
        // Send email (simulated)
        $to = "contact@digitalagency.com";
        $subject = "New Contact Form Submission";
        $body = "Name: $name\nEmail: $email\nMessage: $message";
        $headers = "From: $email";
        
        // In a real environment, you would use: mail($to, $subject, $body, $headers);
        $mail_sent = true; // Simulated success
        
        if ($mail_sent) {
            echo "<div class='success'>Thank you for your message! We'll get back to you soon.</div>";
            
            // Store in database (simulated)
            $db_connection = mysqli_connect("localhost", "username", "password", "database");
            $query = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";
            mysqli_query($db_connection, $query);
            mysqli_close($db_connection);
        } else {
            echo "<div class='error'>Sorry, there was an error sending your message. Please try again.</div>";
        }
    } else {
        echo "<div class='error'>Please fill in all required fields.</div>";
    }
}
?>