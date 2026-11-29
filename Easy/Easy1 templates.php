<?php
require_once 'config.php';

// Get all templates
function getAllTemplates() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM templates");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get template by ID
function getTemplateById($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM templates WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get user's websites
function getUserWebsites($user_id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM websites WHERE user_id = ? ORDER BY updated_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get website by ID
function getWebsiteById($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM websites WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>