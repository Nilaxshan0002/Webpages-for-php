<?php
require_once 'config.php';

/**
 * Establish database connection
 * @return PDO|null Database connection or null if failed
 */
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Log error instead of displaying it in production
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

/**
 * Get news items from database
 * @return array Array of news items
 */
function getNewsItems() {
    $db = getDBConnection();
    
    if (!$db) {
        // Return sample data if database is not available
        return getSampleNewsItems();
    }
    
    try {
        $stmt = $db->query("SELECT title, description, time FROM news ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching news: " . $e->getMessage());
        return getSampleNewsItems();
    }
}

/**
 * Get sample news items (fallback if database is unavailable)
 * @return array Array of sample news items
 */
function getSampleNewsItems() {
    $sampleNews = [
        ['title' => 'New sustainable farming initiative launched', 'description' => 'We\'ve partnered with local farmers to promote eco-friendly practices', 'time' => '10:04'],
        ['title' => 'Seasonal menu update for fall', 'description' => 'Check out our new dishes featuring autumn harvest', 'time' => '11:14'],
        ['title' => 'Food waste reduction program shows great results', 'description' => 'Our initiatives have reduced food waste by 35% in the first year', 'time' => '12:15'],
        ['title' => 'Community garden project starting next month', 'description' => 'Join us in creating urban gardens across the city', 'time' => '13:16']
    ];
    
    return $sampleNews;
}

/**
 * Get products from database
 * @return array Array of products
 */
function getProducts() {
    $db = getDBConnection();
    
    if (!$db) {
        // Return sample data if database is not available
        return getSampleProducts();
    }
    
    try {
        $stmt = $db->query("SELECT name, description, price, image FROM products WHERE active = 1 ORDER BY name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching products: " . $e->getMessage());
        return getSampleProducts();
    }
}

/**
 * Get sample products (fallback if database is unavailable)
 * @return array Array of sample products
 */
function getSampleProducts() {
    $sampleProducts = [
        ['name' => 'Organic Vegetables', 'description' => 'Fresh, locally grown organic vegetables', 'price' => '4.99', 'image' => 'carrot'],
        ['name' => 'Fresh Fruits', 'description' => 'Seasonal fruits from local orchards', 'price' => '3.99', 'image' => 'apple-alt'],
        ['name' => 'Free-Range Eggs', 'description' => 'Eggs from pasture-raised chickens', 'price' => '5.99', 'image' => 'egg'],
        ['name' => 'Organic Grains', 'description' => 'Locally milled organic grains', 'price' => '6.99', 'image' => 'wheat-alt']
    ];
    
    return $sampleProducts;
}

/**
 * Get team members from database
 * @return array Array of team members
 */
function getTeamMembers() {
    $db = getDBConnection();
    
    if (!$db) {
        // Return sample data if database is not available
        return getSampleTeam();
    }
    
    try {
        $stmt = $db->query("SELECT name, position FROM team ORDER BY position");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching team: " . $e->getMessage());
        return getSampleTeam();
    }
}

/**
 * Get sample team members (fallback if database is unavailable)
 * @return array Array of sample team members
 */
function getSampleTeam() {
    $sampleTeam = [
        ['name' => 'Sarah Johnson', 'position' => 'CEO & Founder'],
        ['name' => 'Michael Chen', 'position' => 'Head of Sustainability'],
        ['name' => 'Emma Rodriguez', 'position' => 'Farm Relations']
    ];
    
    return $sampleTeam;
}

/**
 * Insert a new contact message into the database
 * @param string $name Sender's name
 * @param string $email Sender's email
 * @param string $message Message content
 * @return bool True if successful, false otherwise
 */
function insertContactMessage($name, $email, $message) {
    $db = getDBConnection();
    
    if (!$db) {
        return false;
    }
    
    try {
        $stmt = $db->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $email, $message]);
    } catch (PDOException $e) {
        error_log("Error inserting contact message: " . $e->getMessage());
        return false;
    }
}

// Create tables if they don't exist (for initial setup)
function createTables() {
    $db = getDBConnection();
    
    if (!$db) {
        return false;
    }
    
    try {
        // News table
        $db->exec("CREATE TABLE IF NOT EXISTS news (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT NOT NULL,
            time VARCHAR(10) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Products table
        $db->exec("CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            image VARCHAR(50),
            active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Team table
        $db->exec("CREATE TABLE IF NOT EXISTS team (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            position VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Contact messages table
        $db->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        return true;
    } catch (PDOException $e) {
        error_log("Error creating tables: " . $e->getMessage());
        return false;
    }
}

// Uncomment the line below to create tables on first run
// createTables();
?>