<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(["success" => false, "message" => "Not authenticated"]);
    exit;
}

$website_id = $_GET['id'] ?? null;

if (!$website_id) {
    echo json_encode(["success" => false, "message" => "Website ID not provided"]);
    exit;
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM websites WHERE id = ? AND user_id = ?");
    $stmt->execute([$website_id, getUserId()]);
    $website = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($website) {
        $website['content'] = json_decode($website['content'], true);
        echo json_encode(["success" => true, "website" => $website]);
    } else {
        echo json_encode(["success" => false, "message" => "Website not found"]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>