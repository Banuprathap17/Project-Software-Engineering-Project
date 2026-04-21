<?php
session_start();

if (!isset($_SESSION['admin'])) {
    die("Access Denied");
}

include 'db_connect.php';

// Fetch all sections
$sql = "SELECT * FROM sections ORDER BY id ASC";
$result = $conn->query($sql);

$sections = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row;
    }
}

// Return JSON response
echo json_encode($sections);

$conn->close();
?>
