<?php
session_start();
include "db_connect.php";

// Make sure user is logged in
if (!isset($_SESSION['username'])) {
    die("<h2>Please login first</h2><p><a href='../login.html'>Go to Login</a></p>");
}

// Get form values
$section = $_POST['section'];   // cardio, zumba, etc.
$slot    = $_POST['slot'];      // Morning/Evening/Night
$username = $_SESSION['username'];

// Get user ID from users table
$userQuery = $conn->prepare("SELECT id FROM users WHERE username = ?");
$userQuery->bind_param("s", $username);
$userQuery->execute();
$userResult = $userQuery->get_result();

if ($userResult->num_rows === 0) {
    die("User not found.");
}

$userRow = $userResult->fetch_assoc();
$user_id = $userRow['id'];

// Get section ID from sections table
$secQuery = $conn->prepare("SELECT id FROM sections WHERE LOWER(section_name) LIKE LOWER(?) LIMIT 1");
$likeSection = "%" . $section . "%";
$secQuery->bind_param("s", $likeSection);
$secQuery->execute();
$secResult = $secQuery->get_result();

if ($secResult->num_rows === 0) {
    die("Section not found in database.");
}

$secRow = $secResult->fetch_assoc();
$section_id = $secRow['id'];

// Insert booking
$stmt = $conn->prepare("INSERT INTO bookings (user_id, section_id, slot_time) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $section_id, $slot);

if ($stmt->execute()) {
    echo "<h2>Booking Successful!</h2>";
    echo "<p>You registered for: <strong>" . ucfirst($section) . "</strong></p>";
    echo "<p>Time Slot: <strong>$slot</strong></p>";
    echo "<p><a href='../sections.html'>Back to Sections</a></p>";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>
