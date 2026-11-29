<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'skwela_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Get popular courses
function getPopularCourses($limit = 6) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM courses ORDER BY enrollment_count DESC LIMIT :limit");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get all courses
function getAllCourses() {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM courses ORDER BY title");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get testimonials
function getTestimonials() {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM testimonials ORDER BY RAND() LIMIT 3");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get features
function getFeatures() {
    return [
        [
            'icon' => 'fas fa-graduation-cap',
            'title' => 'Expert Instructors',
            'description' => 'Learn from industry professionals with years of experience in their fields.'
        ],
        [
            'icon' => 'fas fa-certificate',
            'title' => 'Certification',
            'description' => 'Earn certificates that you can share with employers and on professional networks.'
        ],
        [
            'icon' => 'fas fa-mobile-alt',
            'title' => 'Mobile Learning',
            'description' => 'Access your courses on any device, anytime with our mobile app.'
        ],
        [
            'icon' => 'fas fa-comments',
            'title' => 'Community Support',
            'description' => 'Join a community of learners and get help from peers and instructors.'
        ],
        [
            'icon' => 'fas fa-chart-line',
            'title' => 'Progress Tracking',
            'description' => 'Monitor your learning progress with detailed analytics and reports.'
        ],
        [
            'icon' => 'fas fa-download',
            'title' => 'Offline Access',
            'description' => 'Download courses for offline viewing and learn without internet connection.'
        ]
    ];
}

// Get pricing plans
function getPricingPlans() {
    return [
        [
            'id' => 1,
            'name' => 'Free',
            'price' => '$0',
            'period' => 'forever',
            'features' => 'Access to free courses, Community support, Limited content, Basic learning tools'
        ],
        [
            'id' => 2,
            'name' => 'Pro',
            'price' => '$19',
            'period' => 'per month',
            'features' => 'All courses, Certificates, Download content, Priority support, No ads'
        ],
        [
            'id' => 3,
            'name' => 'Team',
            'price' => '$99',
            'period' => 'per month',
            'features' => 'For up to 5 users, Team management, Progress analytics, Dedicated support, Custom content'
        ]
    ];
}

// Get team members
function getTeamMembers() {
    return [
        [
            'name' => 'John Smith',
            'position' => 'Founder & CEO',
            'avatar_url' => 'https://randomuser.me/api/portraits/men/75.jpg'
        ],
        [
            'name' => 'Emily Johnson',
            'position' => 'Chief Learning Officer',
            'avatar_url' => 'https://randomuser.me/api/portraits/women/65.jpg'
        ],
        [
            'name' => 'Michael Brown',
            'position' => 'Head of Content',
            'avatar_url' => 'https://randomuser.me/api/portraits/men/36.jpg'
        ],
        [
            'name' => 'Sarah Davis',
            'position' => 'Lead Instructor',
            'avatar_url' => 'https://randomuser.me/api/portraits/women/32.jpg'
        ]
    ];
}

// Get user enrolled courses
function getUserEnrolledCourses($userId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT c.*, uc.progress 
        FROM user_courses uc 
        JOIN courses c ON uc.course_id = c.id 
        WHERE uc.user_id = :user_id
    ");
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle newsletter subscription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'subscribe') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    
    if ($email) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (:email, NOW())");
        $stmt->bindValue(':email', $email);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Subscribed successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Already subscribed']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    }
    exit;
}

// Handle plan selection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'select_plan') {
    $userId = filter_var($_POST['user_id'], FILTER_VALIDATE_INT);
    $planId = filter_var($_POST['plan_id'], FILTER_VALIDATE_INT);
    
    if ($userId && $planId) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE users SET plan_id = :plan_id WHERE id = :user_id");
        $stmt->bindValue(':plan_id', $planId, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Plan selected successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to select plan']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user or plan']);
    }
    exit;
}
?>