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

// Fetch all users
$sql = "SELECT id, username, password FROM users ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Users</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: url('../images/pattern-bg.jpg') repeat; /* 👈 Use pattern image */
            background-size: 300px;
        }

        /* Dark overlay over pattern */
        .overlay {
            background: rgba(0, 0, 0, 0.55);
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }

        /* Glass-card effect container */
        .container {
            width: 90%;
            margin: auto;
            margin-top: 40px;
            padding: 25px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            box-shadow: 0 0 25px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #222;
            margin-bottom: 20px;
            letter-spacing: 1px;
            font-size: 30px;
        }

        a.back {
            text-decoration: none;
            color: #00aaff;
            font-weight: 600;
            font-size: 17px;
        }

        /* Add User Button */
        .add-btn {
            display: inline-block;
            padding: 12px 20px;
            background: linear-gradient(135deg, #28a745, #1f8c39);
            color: white;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.25);
        }

        .add-btn:hover {
            background: linear-gradient(135deg, #22c44e, #1a7b33);
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.35);
        }

        th {
            background: #111;
            color: white;
            padding: 14px;
            font-size: 17px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        tr:hover {
            background: #f5faff;
        }

        /* Buttons */
        .edit-btn, .delete-btn {
            padding: 8px 14px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .edit-btn {
            background: #ff9800;
        }

        .edit-btn:hover {
            background: #e68900;
        }

        .delete-btn {
            background: #e60000;
            margin-left: 8px;
        }

        .delete-btn:hover {
            background: #cc0000;
        }
    </style>

</head>

<body>

<div class="overlay">

    <div class="container">

        <h2>Registered Users</h2>

        <a class="back" href="../admin_dashboard.html">← Back to Dashboard</a>

        <br><br>

        <a href="add_user.php" class="add-btn">+ Add New User</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Actions</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "
                    <tr>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['password']}</td>
                        <td>
                            <a class='edit-btn' href='edit_user.php?id={$row['id']}'>Edit</a>
                            <a class='delete-btn' href='delete_user.php?id={$row['id']}'
                               onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No users found</td></tr>";
            }
            ?>
        </table>

    </div>

</div>

</body>
</html>

<?php $conn->close(); ?>
