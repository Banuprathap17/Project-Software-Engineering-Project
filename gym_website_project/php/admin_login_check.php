<?php
session_start();

$admin_user = $_POST['admin_user'] ?? '';
$admin_pass = $_POST['admin_pass'] ?? '';

if ($admin_user === 'admin' && $admin_pass === 'admin123') {

    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_user'] = $admin_user;

    header("Location: /admin_dashboard.html");
    exit();

} else {
    echo "Invalid Admin Username or Password";
}
?>