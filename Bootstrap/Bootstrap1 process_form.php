<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Please fill in all fields.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Please enter a valid email address.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    } else {
        // Save to database if connection exists
        if (isset($pdo)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $message]);
                
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Thank you for your message! We will get back to you soon.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } catch (PDOException $e) {
                error_log("Database error: " . $e->getMessage());
                
                // Fallback: Send email if database fails
                $to = "admin@bootscroller.com";
                $subject = "New Contact Form Submission";
                $body = "Name: $name\nEmail: $email\nMessage: $message";
                $headers = "From: $email";
                
                if (mail($to, $subject, $body, $headers)) {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            Thank you for your message! We will get back to you soon.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                } else {
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                            Thank you for your message! (Note: Message logging temporarily unavailable)
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
            }
        } else {
            // Database not available, send email
            $to = "admin@bootscroller.com";
            $subject = "New Contact Form Submission";
            $body = "Name: $name\nEmail: $email\nMessage: $message";
            $headers = "From: $email";
            
            if (mail($to, $subject, $body, $headers)) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Thank you for your message! We will get back to you soon.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } else {
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                        Thank you for your message! (Note: Message logging temporarily unavailable)
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
        }
    }
}
?>