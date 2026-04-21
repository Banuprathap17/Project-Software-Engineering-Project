<?php
$servername = "db";      // Docker MySQL service name
$username   = "root";
$password   = "root";
$dbname     = "gym_db";
$port       = 3306;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>