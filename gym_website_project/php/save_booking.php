<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Access Denied");
}

include 'db_connect.php';

if (!isset($_SESSION['username'])) {
    die("User not logged in");
}

$username = $_SESSION['username'];
$section_name = $_POST['section_name'];
$slot_time = $_POST['slot_time'];

$stmt = $conn->prepare("INSERT INTO bookings (username, section_name, slot_time) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $section_name, $slot_time);

if ($stmt->execute()) {
    header("Location: ../sections.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>