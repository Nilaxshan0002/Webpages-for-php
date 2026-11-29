<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(["success" => false, "message" => "Not authenticated"]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$user_id = getUserId();
$website_id = $input['website_id'] ?? null;
$name = $input['name'] ?? 'Untitled Website';
$description = $input['description'] ?? '';
$template = $input['template'] ?? 'default';
$content = $input['content'] ?? '';

try {
    $pdo = getDBConnection();
    
    if ($website_id) {
        // Update existing website
        $stmt = $pdo->prepare("UPDATE websites SET name = ?, description = ?, template = ?, content = ? WHERE id = ? AND user_id = ?");
        $success = $stmt->execute([$name, $description, $template, json_encode($content), $website_id, $user_id]);
    } else {
        // Create new website
        $stmt = $pdo->prepare("INSERT INTO websites (user_id, name, description, template, content) VALUES (?, ?, ?, ?, ?)");
        $success = $stmt->execute([$user_id, $name, $description, $template, json_encode($content)]);
        $website_id = $pdo->lastInsertId();
    }
    
    if ($success) {
        echo json_encode(["success" => true, "website_id" => $website_id, "message" => "Website saved successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to save website"]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>