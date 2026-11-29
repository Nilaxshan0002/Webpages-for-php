<?php
function getProducts($category = null) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM products WHERE in_stock = 1";
    if ($category) {
        $query .= " AND category = :category";
    }
    
    $stmt = $db->prepare($query);
    if ($category) {
        $stmt->bindParam(':category', $category);
    }
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getNews($limit = 10) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM news WHERE is_published = 1 ORDER BY published_at DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function getCartItems() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }
    
    $database = new Database();
    $db = $database->getConnection();
    
    $placeholders = implode(',', array_fill(0, count($_SESSION['cart']), '?'));
    $query = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $db->prepare($query);
    $stmt->execute(array_keys($_SESSION['cart']));
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $cartItems = [];
    foreach ($products as $product) {
        $product['quantity'] = $_SESSION['cart'][$product['id']];
        $cartItems[] = $product;
    }
    
    return $cartItems;
}

function getCartTotal() {
    $cartItems = getCartItems();
    $total = 0;
    
    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    return $total;
}

function registerUser($name, $email, $password) {
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if email already exists
    $query = "SELECT id FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        return false; // Email already exists
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);
    
    if ($stmt->execute()) {
        return true;
    }
    
    return false;
}

function loginUser($email, $password) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            return true;
        }
    }
    
    return false;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function logoutUser() {
    session_unset();
    session_destroy();
}

function submitContactForm($name, $email, $message) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':message', $message);
    
    return $stmt->execute();
}

function subscribeNewsletter($email) {
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if email already exists
    $query = "SELECT id FROM newsletter_subscriptions WHERE email = :email AND is_active = 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        return false; // Already subscribed
    }
    
    // Insert or update subscription
    $query = "INSERT INTO newsletter_subscriptions (email) VALUES (:email) 
              ON DUPLICATE KEY UPDATE is_active = 1, subscribed_at = NOW()";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    
    return $stmt->execute();
}
?>