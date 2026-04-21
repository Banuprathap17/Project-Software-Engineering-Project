<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Access Denied");
}

include 'db_connect.php';

<h2>Add New User</h2>

<form action="insert_user.php" method="POST" style="width:300px;">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="text" name="password" required><br><br>

    <button type="submit" style="padding:8px 12px;">Add User</button>
</form>

<p><a href="admin_view_users.php">Back to User List</a></p>
