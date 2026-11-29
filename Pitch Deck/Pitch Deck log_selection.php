<?php
// Simple PHP script to log template selections
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if ($data) {
        $template = isset($data['template']) ? $data['template'] : 'unknown';
        $name = isset($data['name']) ? $data['name'] : 'unknown';
        $timestamp = isset($data['timestamp']) ? $data['timestamp'] : date('Y-m-d H:i:s');
        
        // Log the selection to a file (in a real application, you'd use a database)
        $log_entry = "$timestamp - Template: $template, Name: $name" . PHP_EOL;
        file_put_contents('template_selections.log', $log_entry, FILE_APPEND);
        
        // Send a response
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Selection logged']);
        exit;
    }
}

// If the request is invalid
header('Content-Type: application/json');
echo json_encode(['status' => 'error', 'message' => 'Invalid request']);