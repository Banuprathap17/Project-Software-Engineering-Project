<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fit Life Gym – Dashboard</title>
<style>

/* BACKGROUND UPGRADE */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: url('images/gym1.jpg') no-repeat center center fixed;
    background-size: cover;
    overflow-x: hidden;
}

.overlay {
    position: relative;
    min-height: 100vh;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(6px);
}

/* glow effect */
.overlay::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 30% 20%, rgba(0,234,255,0.15), transparent 40%),
                radial-gradient(circle at 70% 80%, rgba(0,123,255,0.15), transparent 40%);
    z-index: 0;
}

.overlay > * {
    position: relative;
    z-index: 1;
}

/* NAVBAR */
.navbar {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(0,0,0,0.88);
    padding: 18px 40px;
    color: white;
    position: sticky;
    top: 0;
    z-index: 999;
}

.logo {
    font-size: 26px;
    font-weight: 700;
    color: #00eaff;
    text-decoration: none;
}

/* CENTER MENU */
.center-menu {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}

.center-menu a {
    color: #00eaff;
    text-decoration: none;
    margin: 0 15px;
}

.center-menu a:hover {
    color: #ffdd00;
}

/* RIGHT MENU */
.right-menu a {
    margin-left: 15px;
    color: #00eaff;
    text-decoration: none;
}

/* HERO */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 90px 60px;
}

.hero-text {
    width: 50%;
    color: white;
}

.hero-text h2 {
    font-size: 45px;
    color: #00eaff;
}

.hero-text p {
    color: #cfefff;
}

.btn {
    padding: 12px 25px;
    background: linear-gradient(90deg, #00eaff, #007bff);
    color: black;
    text-decoration: none;
    border-radius: 10px;
}

/* HERO IMAGE */
.hero-image img {
    width: 520px;
    border-radius: 20px;
}

/* FEATURES */
.features {
    margin-top: 60px;
    padding: 40px 60px;
    text-align: center;
    color: white;
}

.features h2 {
    font-size: 33px;
    color: #00eaff;
    margin-bottom: 30px;
}

.feature-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
}

.feature-card {
    width: 30%;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 18px;
}

.feature-card img {
    width: 100%;
    border-radius: 15px;
}

.feature-card h3 {
    margin-top: 15px;
    color: #00eaff;
}

.feature-card p {
    color: #cfefff;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 15px;
    color: white;
    margin-top: 60px;
    background: rgba(0,0,0,0.85);
}

/* HOW IT WORKS MATCHED TO GYM THEME */
.how-section{
    padding:100px 60px;
    background:rgba(0,0,0,0.75);
    color:#fff;
}

.process-tag{
    color:#00eaff;
    font-size:18px;
    font-weight:700;
    letter-spacing:4px;
    margin-bottom:20px;
    text-transform:uppercase;
}

.how-title{
    font-size:56px;
    font-weight:800;
    line-height:1.1;
    margin-bottom:25px;
    color:#00eaff;
    text-shadow:0 0 15px rgba(0,234,255,0.35);
}

.how-desc{
    font-size:22px;
    color:#cfefff;
    max-width:750px;
    margin-bottom:55px;
    line-height:1.6;
}

.steps{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:28px;
}

.step-card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    border:1px solid rgba(0,234,255,0.12);
    border-radius:20px;
    padding:35px 25px;
    text-align:center;
    transition:0.3s;
}

.step-card:hover{
    transform:translateY(-8px);
    border:1px solid #00eaff;
    box-shadow:0 0 30px rgba(0,234,255,0.35);
}

.step-number{
    width:70px;
    height:70px;
    margin:0 auto 25px;
    border-radius:50%;
    background:#00eaff;
    color:#000;
    font-size:28px;
    font-weight:800;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 0 18px rgba(0,234,255,0.65);
}

.step-card h3{
    color:#00eaff;
    font-size:28px;
    margin-bottom:15px;
}

.step-card p{
    color:#cfefff;
    font-size:17px;
    line-height:1.7;
}

/* PLANS SECTION */
.plans-section{
    padding:100px 60px;
    background:#050505;
    color:#fff;
}

.plans-tag{
    color:#00eaff;
    font-size:18px;
    font-weight:700;
    letter-spacing:4px;
    margin-bottom:20px;
}

.plans-title{
    font-size:58px;
    font-weight:800;
    margin-bottom:25px;
}

.plans-desc{
    font-size:22px;
    color:#bfbfbf;
    max-width:760px;
    margin-bottom:60px;
    line-height:1.6;
}

.plans-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
}

.plan-card{
    background:#151515;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:22px;
    padding:35px 30px;
    position:relative;
    transition:0.3s;
}

.plan-card:hover{
    transform:translateY(-10px);
    box-shadow:0 0 30px rgba(0,234,255,0.18);
}

.plan-level{
    color:#00eaff;
    font-size:15px;
    font-weight:700;
    letter-spacing:2px;
    margin-bottom:20px;
}

.plan-card h3{
    font-size:42px;
    line-height:1.2;
    margin-bottom:25px;
}

.plan-card ul{
    list-style:none;
    padding:0;
    margin:0 0 30px;
}

.plan-card ul li{
    padding:10px 0;
    color:#cfcfcf;
    font-size:18px;
    border-bottom:1px solid rgba(255,255,255,0.05);
}

.plan-btn{
    display:inline-block;
    padding:14px 28px;
    border-radius:35px;
    text-decoration:none;
    color:#00eaff;
    border:1px solid #00eaff;
    font-weight:700;
    transition:0.3s;
}

.plan-btn:hover{
    background:#00eaff;
    color:#000;
}

.featured-plan{
    border:1px solid #00eaff;
    box-shadow:0 0 30px rgba(0,234,255,0.15);
}

.popular-badge{
    position:absolute;
    top:0;
    right:0;
    background:#00eaff;
    color:#000;
    padding:12px 20px;
    font-weight:800;
    border-radius:0 22px 0 22px;
}

.active-btn{
    background:#00eaff;
    color:#000;
}

/* TESTIMONIAL FINAL WITH GYM BACKGROUND */
.testimonial-section{
    padding:100px 60px;
    color:#fff;

    /* use same gym cover background */
    background:
        linear-gradient(rgba(0,0,0,0.82), rgba(0,0,0,0.82)),
        url('images/gym-bg.jpg');   /* change path to your actual gym cover image */

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    background-repeat:no-repeat;
}

.testimonial-top{
    max-width:850px;
    margin:0 auto 60px;
}

.testimonial-tag{
    color:#00eaff;
    font-size:18px;
    font-weight:bold;
    margin-bottom:15px;
    letter-spacing:3px;
}

.testimonial-title{
    font-size:58px;
    font-weight:800;
    line-height:1.1;
    margin-bottom:20px;
}

.testimonial-desc{
    color:#bfbfbf;
    font-size:20px;
    line-height:1.7;
}

.testimonial-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
    margin-top:50px;
}

.review-card{
    background:rgba(17,17,17,0.78);
    backdrop-filter:blur(10px);
    border:1px solid rgba(0,234,255,0.15);
    border-radius:22px;
    padding:32px;
}

.stars{
    color:#d7ff00;
    font-size:22px;
    margin-bottom:20px;
}

.review-text{
    color:#dcdcdc;
    font-size:18px;
    line-height:1.8;
    margin-bottom:35px;
}

.user-box{
    display:flex;
    align-items:center;
    gap:14px;
}

.user-circle{
    width:52px;
    height:52px;
    border-radius:50%;
    background:#00eaff;
    color:#000;
    font-weight:800;
    display:flex;
    align-items:center;
    justify-content:center;
}

.user-name{
    font-size:18px;
    font-weight:bold;
}

.user-plan{
    color:#999;
    font-size:14px;
    margin-top:4px;
}

@media(max-width:1000px){
    .testimonial-grid{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:700px){
    .testimonial-grid{
        grid-template-columns:1fr;
    }

    .testimonial-title{
        font-size:40px;
    }

    .testimonial-section{
        padding:80px 25px;
    }
}

/* ABOUT US SECTION */
.about-section{
    padding:90px 60px 40px;
    background:#050505;
    color:#fff;
    border-top:1px solid rgba(255,255,255,0.06);
}

.about-grid{
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1fr;
    gap:50px;
    max-width:1400px;
    margin:auto;
}

.about-logo{
    font-size:48px;
    font-weight:900;
    color:#00eaff;
    margin-bottom:25px;
}

.about-text{
    color:#a8a8a8;
    font-size:20px;
    line-height:1.8;
    margin-bottom:10px;
}

.about-links h3{
    font-size:22px;
    margin-bottom:25px;
    color:#fff;
    letter-spacing:2px;
}

.about-links a{
    display:block;
    color:#9d9d9d;
    text-decoration:none;
    margin-bottom:18px;
    font-size:18px;
    transition:0.3s;
}

.about-links a:hover{
    color:#00eaff;
    padding-left:6px;
}

.about-bottom{
    margin-top:60px;
    padding-top:30px;
    border-top:1px solid rgba(255,255,255,0.06);
    display:flex;
    justify-content:space-between;
    gap:20px;
    flex-wrap:wrap;
}

.about-bottom p{
    color:#8f8f8f;
    font-size:16px;
}

@media(max-width:1000px){
    .about-grid{
        grid-template-columns:1fr 1fr;
    }
}

@media(max-width:700px){
    .about-grid{
        grid-template-columns:1fr;
    }

    .about-section{
        padding:70px 25px 30px;
    }

    .about-logo{
        font-size:38px;
    }

    .about-bottom{
        flex-direction:column;
    }
}

</style>

</head>

<body>

<div class="overlay">

<!-- NAVBAR -->
<header class="navbar">

    <!-- LEFT -->
    <a href="index.php" class="logo">FIT LIFE GYM</a>

    <!-- CENTER -->
    <div class="center-menu">
    <a href="#features">Features</a>
    <a href="#how">How It Works</a>
    <a href="#plans">Plans</a>
    <a href="#testimonial">Testimonial</a>
    <a href="#about">About Us</a>
</div>

    <!-- RIGHT -->
    <div class="right-menu">
        <?php if (isset($_SESSION['username'])) { ?>
            <a href="#">
                <?php echo $_SESSION['username']; ?>'s Dashboard
            </a>
            <a href="php/logout.php">Logout</a>
        <?php } else { ?>
            <a href="signup.html">Sign Up</a>
            <a href="login.html">Login</a>
            <a href="admin_login.html">Admin</a>
        <?php } ?>
    </div>

</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h2>Transform Your Body & Mind</h2>
        <p>Explore Cardio, Zumba, Strength Training, Yoga & more – all in one fitness destination.</p>
        <br>
        <a href="signup.html" class="btn">Get Started</a>
    </div>

    <div class="hero-image">
        <img src="images/gym1.jpg">
    </div>
</section>

<!-- FEATURES -->
<section id="features" class="features">
    <h2>Why Choose Us?</h2>

    <div class="feature-grid">
        <div class="feature-card">
            <img src="images/cardio.jpg">
            <h3>Cardio Training</h3>
            <p>Boost stamina, burn fat, and improve your cardiovascular health.</p>
        </div>

        <div class="feature-card">
            <img src="images/zumba.gif">
            <h3>Zumba Classes</h3>
            <p>Energetic dance workouts perfect for all age groups.</p>
        </div>

        <div class="feature-card">
            <img src="images/weights.jpg">
            <h3>Strength Training</h3>
            <p>Build muscle and increase power with professional equipment.</p>

            <a href="sections.php" style="
                display:inline-block;
                margin-top:10px;
                color:#00eaff;
                text-decoration:none;
                font-weight:bold;
            ">
                View All →
            </a>
        </div>
    </div>
</section>

<section id="how" class="how-section">

<div class="process-tag">PROCESS</div>

<div class="how-title">
Get Your Plan in <br> 4 Simple Steps
</div>

<div class="how-desc">
Start your personalized fitness journey in minutes. No complicated setup required.
</div>

<div class="steps">

<div class="step-card">
<div class="step-number">1</div>
<h3>Create Your Account</h3>
<p>Sign up with your name and email. Your profile is secure.</p>
</div>

<div class="step-card">
<div class="step-number">2</div>
<h3>Set Your Goals</h3>
<p>Choose fat loss, muscle gain or fitness goals.</p>
</div>

<div class="step-card">
<div class="step-number">3</div>
<h3>Get Your Plan</h3>
<p>Receive your workout plan instantly.</p>
</div>

<div class="step-card">
<div class="step-number">4</div>
<h3>Track & Improve</h3>
<p>Monitor progress and improve weekly.</p>
</div>

</div>
</section>

<section id="plans" class="plans-section">

    <p class="plans-tag">FITNESS PROGRAMS</p>
    <h2 class="plans-title">Choose Your Program</h2>
    <p class="plans-desc">
        Whether you're just starting out or pushing to the next level,
        we have a plan built for you.
    </p>

    <div class="plans-grid">

        <!-- CARD 1 -->
        <div class="plan-card">
            <p class="plan-level">BEGINNER</p>
            <h3>Foundation Builder</h3>

            <ul>
                <li>3 workouts per week</li>
                <li>Full body strength training</li>
                <li>Basic nutrition guidance</li>
                <li>Form tutorials included</li>
                <li>6 week starter program</li>
            </ul>

            <a href="login.html" class="plan-btn">Get Started</a>
        </div>

        <!-- CARD 2 -->
        <div class="plan-card featured-plan">
            <span class="popular-badge">MOST POPULAR</span>

            <p class="plan-level">INTERMEDIATE</p>
            <h3>Muscle & Strength</h3>

            <ul>
                <li>4 to 5 workouts per week</li>
                <li>Push Pull Legs split</li>
                <li>Macro nutrition plan</li>
                <li>Progress tracking tools</li>
                <li>12 week muscle program</li>
            </ul>

            <a href="login.html" class="plan-btn active-btn">Get Started</a>
        </div>

        <!-- CARD 3 -->
        <div class="plan-card">
            <p class="plan-level">ADVANCED</p>
            <h3>Peak Performance</h3>

            <ul>
                <li>5 to 6 workouts per week</li>
                <li>Advanced training blocks</li>
                <li>Custom calorie cycling</li>
                <li>Recovery & mobility work</li>
                <li>24 week elite program</li>
            </ul>

            <a href="login.html" class="plan-btn">Get Started</a>
        </div>

    </div>

</section>

<section class="testimonial-section" id="testimonial">

    <!-- LEFT SIDE HEADING -->
    <div class="testimonial-top" style="max-width:850px; margin:0 0 60px 0; text-align:left;">

        <p class="testimonial-tag">COMMUNITY</p>

        <h2 class="testimonial-title">
            Real Results from<br>Real People
        </h2>

        <p class="testimonial-desc">
            Thousands of users have transformed their fitness journey with Fit Life Gym personalized approach.
        </p>

    </div>

    <div class="testimonial-grid">

        <!-- Review 1 -->
        <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">
                "The custom workout plan matched my schedule perfectly. I lost weight and stayed consistent."
            </p>
            <div class="user-box">
                <div class="user-circle">SR</div>
                <div>
                    <div class="user-name">Sarah R.</div>
                    <div class="user-plan">Weight Loss • 3 Months</div>
                </div>
            </div>
        </div>

        <!-- Review 2 -->
        <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">
                "I finally stopped guessing in the gym. I gained strength in just a few weeks."
            </p>
            <div class="user-box">
                <div class="user-circle">MK</div>
                <div>
                    <div class="user-name">Marcus K.</div>
                    <div class="user-plan">Strength Gain • 8 Weeks</div>
                </div>
            </div>
        </div>

        <!-- Review 3 -->
        <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">
                "Perfect for beginners. Easy guidance, motivation, and real progress."
            </p>
            <div class="user-box">
                <div class="user-circle">JP</div>
                <div>
                    <div class="user-name">Jasmine P.</div>
                    <div class="user-plan">Beginner Plan • 6 Weeks</div>
                </div>
            </div>
        </div>

        <!-- Review 4 -->
        <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">
                "The cardio sessions improved my stamina fast. I feel healthier every day."
            </p>
            <div class="user-box">
                <div class="user-circle">AR</div>
                <div>
                    <div class="user-name">Alex R.</div>
                    <div class="user-plan">Cardio Plan • 2 Months</div>
                </div>
            </div>
        </div>

        <!-- Review 5 -->
        <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">
                "Excellent trainers and clear plans. I built confidence and muscle together."
            </p>
            <div class="user-box">
                <div class="user-circle">DN</div>
                <div>
                    <div class="user-name">Daniel N.</div>
                    <div class="user-plan">Muscle Build • 10 Weeks</div>
                </div>
            </div>
        </div>

        <!-- Review 6 -->
        <div class="review-card">
            <div class="stars">★★★★★</div>
            <p class="review-text">
                "Very motivating environment. I stayed disciplined and reached my target weight."
            </p>
            <div class="user-box">
                <div class="user-circle">EM</div>
                <div>
                    <div class="user-name">Emma M.</div>
                    <div class="user-plan">Fat Loss • 4 Months</div>
                </div>
            </div>
        </div>

    </div>

</section>

<!-- ABOUT US SECTION -->
<section class="about-section" id="about">

    <div class="about-grid">

        <!-- LEFT SIDE -->
        <div class="about-brand">
            <h2 class="about-logo">FIT LIFE GYM</h2>

            <p class="about-text">
                Your trusted fitness partner for better health and strength. Personalized plans, expert guidance, and real results for every level.
            </p>

        </div>

        <!-- COLUMN 2 -->
        <div class="about-links">
            <h3>QUICK LINKS</h3>
            <a href="#features">Features</a>
            <a href="#how">How It Works</a>
            <a href="#plans">Plans</a>
            <a href="#testimonial">Testimonial</a>
        </div>

        <!-- COLUMN 3 -->
        <div class="about-links">
            <h3>SERVICES</h3>
            <a href="#">Cardio Training</a>
            <a href="#">Strength Training</a>
            <a href="#">Zumba Classes</a>
            <a href="#">Workout Plans</a>
        </div>

        <!-- COLUMN 4 -->
        <div class="about-links">
            <h3>CONTACT</h3>
            <a href="#">About Us</a>
            <a href="#">Email Support</a>
            <a href="#">Terms & Policy</a>
            <a href="#">Help Center</a>
        </div>

    </div>

    <div class="about-bottom">
        <p>© 2026 Fit Life Gym. All Rights Reserved.</p>
        <p>Built with HTML, CSS, PHP & MySQL</p>
    </div>

</section>

<!-- FOOTER -->
<footer>
    © 2025 Fit Life Gym | All Rights Reserved
</footer>

</div>
</body>
</html>