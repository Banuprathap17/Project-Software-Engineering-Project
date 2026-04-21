<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Sections - Fit Life Gym</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navigation -->
    <header class="navbar">
        <h1 class="logo">FIT LIFE GYM</h1>
        <nav>
            <a href="section.html">Home</a>

            <?php if (isset($_SESSION['username'])): ?>
                <!-- USER LOGGED IN → SHOW ONLY LOGOUT -->
                <a href="php/logout.php" style="color:red; font-weight:bold;">Logout</a>
            <?php else: ?>
                <!-- USER NOT LOGGED IN → SHOW LOGIN + ADMIN -->
                <a href="login.html">Login</a>
                <a href="admin_login.html">Admin</a>
            <?php endif; ?>

        </nav>
    </header>


    <!-- Section Heading -->
    <section class="section-header">
        <h2>Choose Your Fitness Section</h2>
        <p>Select any section to view details and available time slots.</p>
    </section>

    <!-- Sections Grid -->
    <section class="sections-grid">

        <!-- Cardio -->
        <div class="section-card">
            <img src="images/cardio.jpg" alt="Cardio">
            <h3>Cardio Training</h3>
            <p>Boost stamina, endurance and increase fat burning.</p>
            <a href="section_detail.html?section=cardio" class="btn primary">View Details</a>
        </div>

        <!-- Weight Lifting -->
        <div class="section-card">
            <img src="images/weights.jpg" alt="Weight Lifting">
            <h3>Weight Lifting</h3>
            <p>Increase muscle strength and tone your body.</p>
            <a href="section_detail.html?section=weights" class="btn primary">View Details</a>
        </div>

        <!-- Zumba -->
        <div class="section-card">
            <img src="images/zumba.gif" alt="Zumba">
            <h3>Zumba Dance</h3>
            <p>Fun, energetic dance movements for all ages.</p>
            <a href="section_detail.html?section=zumba" class="btn primary">View Details</a>
        </div>

        <!-- Yoga -->
        <div class="section-card">
            <img src="images/yoga.gif" alt="Yoga">
            <h3>Yoga Sessions</h3>
            <p>Relaxation, balance and deep breathing exercises.</p>
            <a href="section_detail.html?section=yoga" class="btn primary">View Details</a>
        </div>

        <!-- CrossFit -->
        <div class="section-card">
            <img src="images/gym1.jpg" alt="CrossFit">
            <h3>CrossFit</h3>
            <p>High-intensity interval training for maximum performance.</p>
            <a href="section_detail.html?section=crossfit" class="btn primary">View Details</a>
        </div>

    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 Fit Life Gym | All Rights Reserved</p>
    </footer>

</body>
</html>
