<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purchase_submit'])) {
    $plan = htmlspecialchars(trim($_POST['plan']));
    $name = htmlspecialchars(trim($_POST['purchase_name']));
    $email = filter_var(trim($_POST['purchase_email']), FILTER_SANITIZE_EMAIL);
    $card_number = preg_replace('/\s+/', '', $_POST['card_number']);
    $card_expiry = htmlspecialchars(trim($_POST['card_expiry']));
    $card_cvv = htmlspecialchars(trim($_POST['card_cvv']));
    
    // Plan prices
    $prices = [
        'Basic' => 49.00,
        'Professional' => 99.00,
        'Enterprise' => 199.00
    ];
    
    $amount = $prices[$plan] ?? 0;
    
    // Basic validation
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($card_number) || !preg_match('/^\d{16}$/', $card_number)) $errors[] = "Valid card number is required";
    if (empty($card_expiry) || !preg_match('/^\d{2}\/\d{2}$/', $card_expiry)) $errors[] = "Valid expiry date is required (MM/YY)";
    if (empty($card_cvv) || !preg_match('/^\d{3,4}$/', $card_cvv)) $errors[] = "Valid CVV is required";
    
    if (!empty($errors)) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> ' . implode('<br>', $errors) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    } else {
        // In a real application, you would process payment with a payment gateway here
        // For demo purposes, we'll just simulate a successful payment
        
        $card_last4 = substr($card_number, -4);
        
        // Save to database if connection exists
        if (isset($pdo)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO purchases (plan, name, email, card_last4, amount) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$plan, $name, $email, $card_last4, $amount]);
                
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> Thank you for purchasing the ' . $plan . ' plan. You will receive an email with download instructions shortly.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } catch (PDOException $e) {
                error_log("Database error: " . $e->getMessage());
                
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> Thank you for purchasing the ' . $plan . ' plan. (Note: Purchase logging temporarily unavailable)
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
        } else {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> Thank you for purchasing the ' . $plan . ' plan.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        
        // In a real application, you would redirect to a success page or clear the form
        echo '<script>document.getElementById("purchaseForm").reset();</script>';
    }
}
?>