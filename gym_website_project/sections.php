<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Sections - Fit Life Gym</title>

<style>
/* ---------- Background / Overlay ---------- */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: url('images/pattern-bg.jpg') repeat;
    background-size: 350px;
}

.overlay {
    background: rgba(0,0,0,0.78);
    min-height: 100vh;
    padding-bottom: 40px;
}

/* ---------- NAVBAR ---------- */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 40px;
    background: rgba(0,0,0,0.9);
    box-shadow: 0 0 20px rgba(0,255,255,0.25);
}

.logo {
    font-size: 26px;
    font-weight: 700;
    color: #00eaff;
    text-shadow: 0 0 12px #00eaff;
}

nav a {
    color: #00eaff;
    margin-left: 25px;
    text-decoration: none;
    font-size: 17px;
    transition: 0.3s;
}
nav a:hover {
    color: #ffdd00;
}

/* ---------- PAGE HEADING ---------- */
.section-header {
    text-align: center;
    margin-top: 40px;
    color: white;
}

.section-header h2 {
    font-size: 32px;
    text-shadow: 0 0 12px rgba(0,255,255,0.7);
    color: #00eaff;
}

.section-header p {
    color: #d9f7ff;
    margin-top: 8px;
    font-size: 17px;
}

/* ---------- SECTIONS GRID ---------- */
.sections-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(260px,1fr));
    gap: 30px;
    padding: 40px 60px;
}

/* ---------- SECTION CARD ---------- */
.section-card {
    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(8px);
    border-radius: 18px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 0 20px rgba(0,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.15);
    transition: 0.35s ease;
}

.section-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 0 25px rgba(0,255,255,0.38);
}

/* ---------- IMAGES ---------- */
.section-card img {
    width: 100%;
    height: 180px;
    border-radius: 12px;
    object-fit: cover;
    margin-bottom: 15px;
    box-shadow: 0 0 15px rgba(0,255,255,0.4);
}

/* ---------- TITLES ---------- */
.section-card h3 {
    color: #00eaff;
    text-shadow: 0 0 10px rgba(0,255,255,0.6);
    margin-bottom: 10px;
}

/* ---------- DESCRIPTION ---------- */
.section-card p {
    color: #c9f1ff;
    font-size: 14px;
    margin-bottom: 18px;
    line-height: 1.4;
}

/* ---------- BUTTON ---------- */
.btn {
    display: inline-block;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}

.primary {
    background: linear-gradient(90deg,#00eaff,#007bff);
    color: black;
}

.primary:hover {
    background: linear-gradient(90deg,#00bcd4,#004cff);
    color: white;
    box-shadow: 0 0 15px rgba(0,255,255,0.7);
}

/* ---------- FOOTER ---------- */
footer {
    background: rgba(0,0,0,0.88);
    padding: 15px;
    color: white;
    text-align: center;
    margin-top: 50px;
}
</style>

</head>

<body>
<div class="overlay">

    <!-- Navigation -->
    <header class="navbar">
        <h1 class="logo">FIT LIFE GYM</h1>
        <nav>

            <?php if (isset($_SESSION['username'])): ?>
                <a href="php/logout.php" style="color:#ff4d4d; font-weight:bold;">Logout</a>
            <?php else: ?>
                <a href="login.html">Login</a>
                <a href="admin_login.html">Admin</a>
            <?php endif; ?>

        </nav>
    </header>

    <!-- Page Heading -->
    <section class="section-header">
        <h2>Choose Your Fitness Section</h2>
        <p>Select any section to view details and available time slots.</p>
    </section>

    <!-- Sections Grid -->
    <section class="sections-grid">

        <div class="section-card">
            <img src="images/cardio.jpg" alt="Cardio">
            <h3>Cardio Training</h3>
            <p>Boost stamina and burn calories with high-energy cardio workouts.</p>
            <a href="section_detail.html?section=cardio" class="btn primary">View Details</a>
        </div>

        <div class="section-card">
            <img src="images/weights.jpg" alt="Weights">
            <h3>Weight Lifting</h3>
            <p>Enhance muscle strength with guided weight training sessions.</p>
            <a href="section_detail.html?section=weights" class="btn primary">View Details</a>
        </div>

        <div class="section-card">
            <img src="images/zumba.gif" alt="Zumba">
            <h3>Zumba Dance</h3>
            <p>Fun, energetic and exciting dance-based fitness sessions.</p>
            <a href="section_detail.html?section=zumba" class="btn primary">View Details</a>
        </div>

        <div class="section-card">
            <img src="images/yoga.gif" alt="Yoga">
            <h3>Yoga Sessions</h3>
            <p>Relaxing stretches to improve balance, flexibility & peace.</p>
            <a href="section_detail.html?section=yoga" class="btn primary">View Details</a>
        </div>

        <div class="section-card">
            <img src="images/gym1.jpg" alt="CrossFit">
            <h3>CrossFit</h3>
            <p>High-intensity interval training to boost body performance.</p>
            <a href="section_detail.html?section=crossfit" class="btn primary">View Details</a>
        </div>

    </section>

    <!-- Footer -->
    <footer>
        © 2025 Fit Life Gym | All Rights Reserved
    </footer>

</div>
</body>
</html>
