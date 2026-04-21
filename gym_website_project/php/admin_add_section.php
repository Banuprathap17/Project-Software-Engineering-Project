<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Access Denied");
}

include "db_connect.php";
?>

// Ensure admin is logged in
if (!isset($_SESSION['admin_user'])) {
    die("<h2>Access Denied</h2><p><a href='../admin_login.html'>Admin Login</a></p>");
}

// Get form values
$section_name = $_POST['section_name'];
$image_url    = $_POST['image_url'];

// Validate fields
if (empty($section_name) || empty($image_url)) {
    die("<h2>Please fill all fields.</h2><p><a href='../admin_dashboard.html'>Go Back</a></p>");
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO sections (section_name, image_url) VALUES (?, ?)");
$stmt->bind_param("ss", $section_name, $image_url);

if ($stmt->execute()) {
    echo "<script>
    alert('Section Added Successfully!');
    window.location.href = '../admin_dashboard.html';
    </script>";
    echo "<p>Section Name: <strong>$section_name</strong></p>";
    echo "<p>Image/GIF: <strong>$image_url</strong></p>";
    echo "<p><a href='../admin_dashboard.html'>Back to Dashboard</a></p>";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>
