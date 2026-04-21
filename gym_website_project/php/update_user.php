<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['admin_user'])) {
    die("<h2>Access Denied</h2>");
}

$id       = $_POST['id'];
$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("UPDATE users SET username=?, password=? WHERE id=?");
$stmt->bind_param("ssi", $username, $password, $id);

if ($stmt->execute()) {
    echo "<h2>User Updated Successfully!</h2>";
    echo "<p><a href='admin_view_users.php'>Back to Users</a></p>";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>
