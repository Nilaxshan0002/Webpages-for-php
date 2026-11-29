<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'webcraft_studio');
define('DB_USER', 'root');
define('DB_PASS', '');

// Establish database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Create necessary tables if they don't exist
function initializeDatabase() {
    $pdo = getDBConnection();
    
    // Users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Templates table
    $pdo->exec("CREATE TABLE IF NOT EXISTS templates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        full_description TEXT,
        image VARCHAR(255),
        color1 VARCHAR(7),
        color2 VARCHAR(7),
        modal_id VARCHAR(50),
        features TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // User websites table
    $pdo->exec("CREATE TABLE IF NOT EXISTS user_websites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        template_id INT NOT NULL,
        website_data TEXT,
        published TINYINT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (template_id) REFERENCES templates(id)
    )");
    
    // Contact messages table
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert default templates if they don't exist
    $templates = [
        [
            'name' => 'Professional Business',
            'description' => 'Clean and corporate design suitable for any business.',
            'full_description' => 'Perfect for corporate websites, small businesses, and professional services.',
            'image' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80',
            'color1' => '#3498db',
            'color2' => '#2c3e50',
            'modal_id' => 'businessModal',
            'features' => [
                'Clean, modern design',
                'About Us and Services sections',
                'Testimonials and team profiles',
                'Contact form and map integration'
            ]
        ],
        [
            'name' => 'Creative Portfolio',
            'description' => 'Showcase your work in style with this elegant portfolio template.',
            'full_description' => 'Ideal for designers, photographers, artists, and creatives to showcase their work.',
            'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80',
            'color1' => '#9b59b6',
            'color2' => '#34495e',
            'modal_id' => 'portfolioModal',
            'features' => [
                'Gallery and portfolio grid layouts',
                'Project detail pages',
                'About me and client testimonials',
                'Blog integration'
            ]
        ],
        [
            'name' => 'Online Store',
            'description' => 'Complete e-commerce solution with product listings and shopping cart.',
            'full_description' => 'Complete e-commerce solution with everything you need to sell products online.',
            'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80',
            'color1' => '#e74c3c',
            'color2' => '#c0392b',
            'modal_id' => 'ecommerceModal',
            'features' => [
                'Product catalog and detail pages',
                'Shopping cart and checkout',
                'Payment gateway integration',
                'Inventory management'
            ]
        ]
    ];
    
    foreach ($templates as $template) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM templates WHERE name = ?");
        $stmt->execute([$template['name']]);
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            $stmt = $pdo->prepare("INSERT INTO templates (name, description, full_description, image, color1, color2, modal_id, features) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $features_json = json_encode($template['features']);
            $stmt->execute([
                $template['name'],
                $template['description'],
                $template['full_description'],
                $template['image'],
                $template['color1'],
                $template['color2'],
                $template['modal_id'],
                $features_json
            ]);
        }
    }
}

// Get all templates
function get_templates() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM templates");
    $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($templates as &$template) {
        $template['features'] = json_decode($template['features'], true);
    }
    
    return $templates;
}

// Initialize database when this file is included
initializeDatabase();
?>