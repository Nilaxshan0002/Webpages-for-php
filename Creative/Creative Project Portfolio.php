<?php
// projects.php
$projects = [
    [
        'title' => "E-commerce Website",
        'category' => "Web Development",
        'image' => "project1.jpg",
        'description' => "A fully responsive e-commerce platform with payment integration."
    ],
    [
        'title' => "Mobile App UI",
        'category' => "UI/UX Design",
        'image' => "project2.jpg",
        'description' => "User interface design for a fitness tracking mobile application."
    ],
    [
        'title' => "Brand Identity",
        'category' => "Branding",
        'image' => "project3.jpg",
        'description' => "Complete brand identity package for a tech startup."
    ]
];

// Display projects
foreach ($projects as $project) {
    echo '<div class="project-card">';
    echo '<h3>' . $project['title'] . '</h3>';
    echo '<p class="category">' . $project['category'] . '</p>';
    echo '<p>' . $project['description'] . '</p>';
    echo '</div>';
}
?>