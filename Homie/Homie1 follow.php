<?php
require_once 'database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $action = $_POST['action'];
    
    if ($action === 'follow') {
        // Update user to set as following
        $sql = "UPDATE users SET is_following = TRUE, followers = followers + 1 WHERE id = ?";
        $message = "followed";
    } else {
        // Update user to set as not following
        $sql = "UPDATE users SET is_following = FALSE, followers = followers - 1 WHERE id = ?";
        $message = "unfollowed";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'action' => $message]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

$conn->close();
?>