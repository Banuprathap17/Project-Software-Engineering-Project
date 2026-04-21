<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Access Denied");
}

include 'db_connect.php';

if (!isset($_SESSION['admin_user'])) {
    die("<h2>Access Denied</h2>");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<h2>User Deleted Successfully</h2>";
    echo "<p><a href='admin_view_users.php'>Back to Users</a></p>";
} else {
    echo "Error deleting user.";
}

$conn->close();
?>
