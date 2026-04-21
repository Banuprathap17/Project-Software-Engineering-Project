<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Access Denied");
}

include 'db_connect.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Check if user already exists
$check = $conn->prepare("SELECT * FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    die("<h2>Username already exists!</h2><p><a href='add_user.php'>Try Again</a></p>");
}

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    echo "<h2>User Added Successfully!</h2>";
    echo "<p><a href='admin_view_users.php'>Back to Users</a></p>";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>
