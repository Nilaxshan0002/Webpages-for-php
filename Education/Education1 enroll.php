<?php
session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Please login to enroll']);
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $course_id = $_POST['course_id'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    // Check if user is already enrolled
    $query = "SELECT id FROM enrollments WHERE user_id = :user_id AND course_id = :course_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':course_id', $course_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'You are already enrolled in this course']);
    } else {
        // Enroll user in course
        $query = "INSERT INTO enrollments (user_id, course_id) VALUES (:user_id, :course_id)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':course_id', $course_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Enrollment successful']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Enrollment failed']);
        }
    }
}
?>