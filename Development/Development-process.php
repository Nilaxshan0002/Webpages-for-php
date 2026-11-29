<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);

    echo "<h2>Form Submitted Successfully </h2>";
    echo "<p>Username: " . $username . "</p>";
    echo "<p>Email: " . $email . "</p>";
    echo "<a href='index.php'>Go Back</a>";
}
?>
