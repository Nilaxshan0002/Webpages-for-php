<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include '../database.php';

// Get contact messages
$contacts_result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");

// Get users
$users_result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

// Get projects
$projects_result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CoderGirl</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .dashboard {
            padding: 100px 0 50px;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .welcome {
            font-size: 1.5rem;
        }
        
        .logout-btn {
            background: #ff6b6b;
        }
        
        .logout-btn:hover {
            background: #ee5253;
        }
        
        .dashboard-section {
            margin-bottom: 50px;
        }
        
        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: var(--card-bg);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .dashboard-table th, .dashboard-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        
        .dashboard-table th {
            background: var(--primary-color);
            color: white;
        }
        
        .dashboard-table tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="../index.php" class="logo">Coder<span>Girl</span></a>
                <ul class="nav-menu">
                    <li class="nav-item"><a href="../index.php">View Site</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h2 class="welcome">Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
                <a href="logout.php" class="btn logout-btn">Logout</a>
            </div>
            
            <div class="dashboard-section">
                <h3 class="section-title">Contact <span>Messages</span></h3>
                <?php if ($contacts_result->num_rows > 0): ?>
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($contact = $contacts_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $contact['name']; ?></td>
                                    <td><?php echo $contact['email']; ?></td>
                                    <td><?php echo $contact['message']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($contact['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No contact messages found.</p>
                <?php endif; ?>
            </div>
            
            <div class="dashboard-section">
                <h3 class="section-title">Registered <span>Users</span></h3>
                <?php if ($users_result->num_rows > 0): ?>
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Date Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($user = $users_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $user['name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No registered users found.</p>
                <?php endif; ?>
            </div>
            
            <div class="dashboard-section">
                <h3 class="section-title">Portfolio <span>Projects</span></h3>
                <?php if ($projects_result->num_rows > 0): ?>
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Date Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($project = $projects_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $project['title']; ?></td>
                                    <td><?php echo substr($project['description'], 0, 100) . '...'; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($project['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No projects found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</body>
</html>

<?php
$conn->close();
?>