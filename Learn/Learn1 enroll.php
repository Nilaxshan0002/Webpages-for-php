<?php
session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'enroll') {
    $userId = filter_var($_POST['user_id'], FILTER_VALIDATE_INT);
    $courseId = filter_var($_POST['course_id'], FILTER_VALIDATE_INT);
    
    if ($userId && $courseId) {
        $pdo = getDBConnection();
        
        // Check if user is already enrolled
        $stmt = $pdo->prepare("SELECT id FROM user_courses WHERE user_id = :user_id AND course_id = :course_id");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':course_id', $courseId, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Already enrolled in this course']);
        } else {
            // Enroll user in course
            $stmt = $pdo->prepare("INSERT INTO user_courses (user_id, course_id, enrolled_at, progress) VALUES (:user_id, :course_id, NOW(), 0)");
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':course_id', $courseId, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                // Update enrollment count
                $stmt = $pdo->prepare("UPDATE courses SET enrollment_count = enrollment_count + 1 WHERE id = :course_id");
                $stmt->bindValue(':course_id', $courseId, PDO::PARAM_INT);
                $stmt->execute();
                
                echo json_encode(['success' => true, 'message' => 'Enrollment successful']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Enrollment failed']);
            }
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user or course']);
    }
    exit;
}
?>