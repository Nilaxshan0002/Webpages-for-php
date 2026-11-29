<?php
// Database configuration
$host = 'localhost';
$dbname = 'videography_portfolio';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Function to get portfolio items
function getPortfolioItems() {
    global $pdo;
    
    // In a real application, this would come from a database
    // For demo purposes, we'll return static data
    return [
        [
            'image' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Sarah & John\'s Wedding',
            'description' => 'Beautiful outdoor ceremony captured with multiple cameras',
            'category' => 'wedding'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Tech Product Launch',
            'description' => 'Promotional video for a new tech product',
            'category' => 'commercial'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Annual Business Conference',
            'description' => 'Full coverage of a corporate event with multiple speakers',
            'category' => 'events'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Community Stories',
            'description' => 'Documentary about local artisans preserving traditional crafts',
            'category' => 'documentary'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Beach Wedding',
            'description' => 'Sunset ceremony captured with cinematic techniques',
            'category' => 'wedding'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1460881680858-30d872d5b530?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'title' => 'Fashion Brand Campaign',
            'description' => 'Dynamic video showcasing a new clothing collection',
            'category' => 'commercial'
        ]
    ];
}

// Function to get team members
function getTeamMembers() {
    // In a real application, this would come from a database
    // For demo purposes, we'll return static data
    return [
        [
            'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'name' => 'Michael Johnson',
            'position' => 'Lead Videographer'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'name' => 'Sarah Williams',
            'position' => 'Video Editor'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'name' => 'David Chen',
            'position' => 'Drone Operator'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'name' => 'Emily Rodriguez',
            'position' => 'Production Manager'
        ]
    ];
}
?>