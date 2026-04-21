<?php
include "db_connect.php";

$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    die("Please fill all fields.");
}

/* check existing user */
$check = $conn->prepare("SELECT id FROM users WHERE username=?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "<h2>Username already exists</h2>";
    echo "<a href='/signup.html'>Try another username</a>";
    exit();
}

/* insert new user */
$stmt = $conn->prepare("INSERT INTO users (username,password) VALUES (?,?)");
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    header("Location: /login.html");
    exit();
} else {
    echo "Registration failed.";
}

$conn->close();
?>