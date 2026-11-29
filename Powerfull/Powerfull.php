<?php
// subscribe.php - Newsletter subscription handler

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the email from the form
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Invalid email address
        http_response_code(400);
        echo "Please provide a valid email address.";
        exit;
    }
    
    // Database connection settings (replace with your actual database credentials)
    $servername = "localhost";
    $username = "your_username";
    $password = "your_password";
    $dbname = "careerconnect_db";
    
    try {
        // Create connection
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        // Set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Prepare SQL statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (:email, NOW())");
        $stmt->bindParam(':email', $email);
        
        // Execute the statement
        $stmt->execute();
        
        // Close connection
        $conn = null;
        
        // Send success response
        http_response_code(200);
        echo "Thank you for subscribing to our newsletter!";
        
    } catch(PDOException $e) {
        // Check if it's a duplicate entry error
        if ($e->getCode() == 23000) { // SQLSTATE code for duplicate entry
            http_response_code(409);
            echo "This email is already subscribed to our newsletter.";
        } else {
            http_response_code(500);
            echo "Sorry, there was an error processing your subscription. Please try again later.";
        }
    }
} else {
    // Not a POST request
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>