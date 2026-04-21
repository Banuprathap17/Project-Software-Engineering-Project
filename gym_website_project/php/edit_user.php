<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Access Denied");
}

include 'db_connect.php';

$id = $_GET['id'];

// Fetch user details
$stmt = $conn->prepare("SELECT username, password FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();
?>

<h2>Edit User</h2>
<form action="update_user.php" method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Username:</label><br>
    <input type="text" name="username" value="<?= $user['username'] ?>" required><br><br>

    <label>Password:</label><br>
    <input type="text" name="password" value="<?= $user['password'] ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<p><a href="admin_view_users.php">Back</a></p>
