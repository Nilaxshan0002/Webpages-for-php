<?php
require_once 'config.php';

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
    
    public function createTables() {
        try {
            $conn = $this->getConnection();
            
            // Users table
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            $conn->exec($sql);
            
            // Courses table
            $sql = "CREATE TABLE IF NOT EXISTS courses (
                id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                image_url VARCHAR(255) NOT NULL,
                duration VARCHAR(50) NOT NULL,
                level VARCHAR(50) NOT NULL,
                price DECIMAL(10,2) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            $conn->exec($sql);
            
            // Subscribers table
            $sql = "CREATE TABLE IF NOT EXISTS subscribers (
                id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL UNIQUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            $conn->exec($sql);
            
            // Insert sample courses if they don't exist
            $checkCourses = $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();
            
            if ($checkCourses == 0) {
                $courses = [
                    [
                        'title' => 'Data Science Fundamentals',
                        'description' => 'Learn the core concepts of data science and how to apply them to real-world problems.',
                        'image_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80',
                        'duration' => '12 Weeks',
                        'level' => 'Advanced',
                        'price' => 129.99
                    ],
                    [
                        'title' => 'Full Stack Web Development',
                        'description' => 'Master both front-end and back-end technologies to become a proficient web developer.',
                        'image_url' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80',
                        'duration' => '16 Weeks',
                        'level' => 'Intermediate',
                        'price' => 149.99
                    ],
                    [
                        'title' => 'Artificial Intelligence',
                        'description' => 'Dive into the world of AI and machine learning with hands-on projects and expert guidance.',
                        'image_url' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80',
                        'duration' => '20 Weeks',
                        'level' => 'Advanced',
                        'price' => 199.99
                    ]
                ];
                
                $stmt = $conn->prepare("INSERT INTO courses (title, description, image_url, duration, level, price) VALUES (:title, :description, :image_url, :duration, :level, :price)");
                
                foreach ($courses as $course) {
                    $stmt->execute($course);
                }
            }
            
        } catch(PDOException $exception) {
            echo "Error creating tables: " . $exception->getMessage();
        }
    }
}

// Initialize database and create tables
$database = new Database();
$db = $database->getConnection();
$database->createTables();
?>