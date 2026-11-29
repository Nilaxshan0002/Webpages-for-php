<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$templateId = intval($_GET['template'] ?? 0);
if ($templateId <= 0) {
    header('Location: index.php');
    exit();
}

// Get template details
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM templates WHERE id = ?");
$stmt->execute([$templateId]);
$template = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$template) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebCraft Editor - <?php echo $template['name']; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .editor-container {
            display: flex;
            height: calc(100vh - 100px);
        }
        .toolbar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 20px;
            overflow-y: auto;
        }
        .preview-area {
            flex: 1;
            background: #ecf0f1;
            padding: 20px;
            overflow-y: auto;
        }
        .element {
            background: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            cursor: move;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <span class="logo-icon"><i class="fas fa-globe"></i></span>
            <span>WebCraft Editor</span>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#" id="saveBtn">Save</a></li>
                <li><a href="#" id="previewBtn">Preview</a></li>
                <li><a href="#" id="publishBtn">Publish</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="editor-container">
        <div class="toolbar">
            <h3>Elements</h3>
            <div class="element" draggable="true">Header</div>
            <div class="element" draggable="true">Text</div>
            <div class="element" draggable="true">Image</div>
            <div class="element" draggable="true">Button</div>
            <div class="element" draggable="true">Form</div>
            <div class="element" draggable="true">Gallery</div>
        </div>
        
        <div class="preview-area" id="preview">
            <h2>Editing: <?php echo $template['name']; ?> Template</h2>
            <p>Drag elements from the left to build your website.</p>
        </div>
    </div>
    
    <script src="script.js"></script>
    <script>
        // Basic drag and drop functionality
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.element');
            const preview = document.getElementById('preview');
            
            elements.forEach(element => {
                element.addEventListener('dragstart', function(e) {
                    e.dataTransfer.setData('text/plain', e.target.textContent);
                });
            });
            
            preview.addEventListener('dragover', function(e) {
                e.preventDefault();
            });
            
            preview.addEventListener('drop', function(e) {
                e.preventDefault();
                const data = e.dataTransfer.getData('text/plain');
                const newElement = document.createElement('div');
                newElement.className = 'element';
                newElement.textContent = data;
                newElement.setAttribute('contenteditable', 'true');
                preview.appendChild(newElement);
            });
        });
    </script>
</body>
</html>