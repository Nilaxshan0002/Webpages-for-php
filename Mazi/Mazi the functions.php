<?php
// Get all products
$products = getProducts();

// Get products by category
$vegetables = getProducts('vegetables');

// Add to cart
addToCart(1, 2); // Product ID 1, quantity 2

// Get cart items
$cartItems = getCartItems();

// Register user
$registered = registerUser('John Doe', 'john@example.com', 'password123');

// Login user
$loggedIn = loginUser('john@example.com', 'password123');
?>