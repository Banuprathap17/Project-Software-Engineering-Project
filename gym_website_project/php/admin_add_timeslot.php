<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Access Denied");
}

include 'db_connect.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_user'])) {
    die("<h2>Access Denied</h2><p><a href='../admin_login.html'>Admin Login</a></p>");
}

// Get form values
$section_name = $_POST['section_name'];
$slot_time = $_POST['slot'];

// Validate fields
if (empty($section_name) || empty($slot_time)) {
    die("<h2>Please fill all fields.</h2><p><a href='../admin_dashboard.html'>Go Back</a></p>");
}

// Insert time slot
$stmt = $conn->prepare("INSERT INTO timeslots (section_name, slot_time) VALUES (?, ?)");
$stmt->bind_param("ss", $section_name, $slot_time);

if ($stmt->execute()) {
    echo "<script>
    alert('Time Slot Added Successfully!');
    window.location.href = '../admin_dashboard.html';
    </script>";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>