<?php
// Include configuration
include 'config.php';

// Start session for tracking downloads
session_start();

// Initialize download tracking if not exists
if (!isset($_SESSION['downloads'])) {
    $_SESSION['downloads'] = [];
}

// Process download request
if (isset($_GET['app']) && isset($_GET['platform'])) {
    $app = htmlspecialchars($_GET['app']);
    $platform = htmlspecialchars($_GET['platform']);
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    // Validate platform
    $valid_platforms = ['mac', 'ios', 'ipad'];
    if (!in_array($platform, $valid_platforms)) {
        die("Invalid platform specified.");
    }
    
    // Validate app
    $valid_apps = ['FlowTask', 'DataVisual', 'DesignMate'];
    if (!in_array($app, $valid_apps)) {
        die("Invalid app specified.");
    }
    
    // Record download in database
    try {
        $sql = "INSERT INTO downloads (app_name, platform, ip_address) VALUES (:app_name, :platform, :ip_address)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":app_name", $app, PDO::PARAM_STR);
        $stmt->bindParam(":platform", $platform, PDO::PARAM_STR);
        $stmt->bindParam(":ip_address", $ip_address, PDO::PARAM_STR);
        $stmt->execute();
    } catch(PDOException $e) {
        // Log error but don't interrupt download
        error_log("Download tracking error: " . $e->getMessage());
    }
    
    // Track download in session
    if (!isset($_SESSION['downloads'][$app])) {
        $_SESSION['downloads'][$app] = [];
    }
    $_SESSION['downloads'][$app][$platform] = time();
    
    // Determine file to download based on app and platform
    $files = [
        'FlowTask' => [
            'mac' => 'downloads/FlowTask_mac.dmg',
            'ios' => 'downloads/FlowTask_ios.zip',
            'ipad' => 'downloads/FlowTask_ipad.zip'
        ],
        'DataVisual' => [
            'mac' => 'downloads/DataVisual_mac.dmg',
            'ios' => 'downloads/DataVisual_ios.zip',
            'ipad' => 'downloads/DataVisual_ipad.zip'
        ],
        'DesignMate' => [
            'mac' => 'downloads/DesignMate_mac.dmg',
            'ios' => 'downloads/DesignMate_ios.zip',
            'ipad' => 'downloads/DesignMate_ipad.zip'
        ]
    ];
    
    $file_path = $files[$app][$platform];
    
    // Check if file exists (in a real application)
    if (file_exists($file_path)) {
        // Set headers for download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));
        flush(); // Flush system output buffer
        readfile($file_path);
        exit;
    } else {
        // File doesn't exist, redirect to a thank you page
        header("Location: index.php?download=success&app=$app&platform=$platform");
        exit();
    }
} else {
    // Invalid request, redirect to home
    header("Location: index.php");
    exit();
}

// Close connection
unset($pdo);
?>