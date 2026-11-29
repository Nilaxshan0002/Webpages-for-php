<?php
require_once 'config/database.php';

// Function to get testimonials from database
function getTestimonials() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get pricing plans
function getPricingPlans() {
    // In a real application, this would come from a database
    return [
        [
            'name' => 'Basic',
            'price' => '9',
            'featured' => false,
            'features' => ['1 Website', '10 GB Storage', 'Basic Support', 'Free Domain']
        ],
        [
            'name' => 'Pro',
            'price' => '19',
            'featured' => true,
            'features' => ['5 Websites', '50 GB Storage', 'Priority Support', 'Advanced Analytics']
        ],
        [
            'name' => 'Enterprise',
            'price' => '29',
            'featured' => false,
            'features' => ['Unlimited Websites', '200 GB Storage', '24/7 Support', 'E-commerce Features']
        ]
    ];
}

// Function to get user by ID
function getUserById($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to get all contacts
function getContacts() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>