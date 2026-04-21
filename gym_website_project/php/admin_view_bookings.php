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

// Fetch all bookings with user & section details
$sql = "
    SELECT 
        id,
        username,
        section_name,
        slot_time,
        booking_date
    FROM bookings
    ORDER BY id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Bookings</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: url('../images/pattern-bg.jpg') repeat;
            background-size: 300px;
        }

        .overlay {
            background: rgba(0, 0, 0, 0.55);
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }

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
            font-size: 30px;
            margin-bottom: 18px;
        }

        a.back {
            text-decoration: none;
            color: #00aaff;
            font-weight: 600;
            font-size: 17px;
        }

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
    </style>

</head>

<body>
<div class="overlay">
    <div class="container">

        <h2>All User Bookings</h2>

        <a class="back" href="../admin_dashboard.html">← Back to Dashboard</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Section</th>
                <th>Time Slot</th>
                <th>Booking Date</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "
                    <tr>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['section_name']}</td>
                        <td>{$row['slot_time']}</td>
                        <td>{$row['booking_date']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No bookings found</td></tr>";
            }
            ?>

        </table>

    </div>
</div>

</body>
</html>

<?php $conn->close(); ?>
