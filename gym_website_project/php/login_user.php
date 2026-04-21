<?php
session_start();
include "db_connect.php";

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $_SESSION['username'] = $username;

    header("Location: /dashboard.php");
    exit();

} else {

    echo "<h2>Invalid Username or Password</h2>";
    echo "<a href='/login.html'>Try Again</a>";
}

$conn->close();
?>