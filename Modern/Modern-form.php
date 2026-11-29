<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?message=" . urlencode("Invalid email format.") . "&status=error");
        exit;
    }
    
    // In a real application, you would process the form here
    // For example: send an email, save to database, etc.
    
    // This is a simulation - in reality you would set up email sending
    $to = "your-email@example.com";
    $headers = "From: $email";
    $email_body = "You have received a new message from $name.\n".
                  "Email: $email\n".
                  "Subject: $subject\n".
                  "Message:\n$message";
    
    // mail($to, $subject, $email_body, $headers); // Uncomment to actually send email
    
    // Redirect back with success message
    header("Location: index.php?message=" . urlencode("Thank you for your message! We will get back to you soon.") . "&status=success");
    exit;
} else {
    // If someone tries to access this page directly
    header("Location: index.php");
    exit;
}
?>