<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<title>Fit Life Gym</title>
<style>
body{
margin:0;
font-family:Arial;
background:url('images/gym1.jpg') center/cover no-repeat;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
.box{
background:rgba(0,0,0,0.75);
padding:50px;
border-radius:20px;
text-align:center;
color:white;
width:500px;
}
h1{
color:#00eaff;
font-size:42px;
margin-bottom:15px;
}
p{
font-size:18px;
margin-bottom:30px;
}
a{
display:inline-block;
margin:10px;
padding:12px 28px;
text-decoration:none;
border-radius:8px;
font-weight:bold;
}
.login{
background:#00eaff;
color:black;
}
.register{
background:#fff;
color:black;
}
</style>
</head>
<body>

<div class="box">
<h1>Welcome to Fit Life Gym</h1>
<p>Join now to access workout plans, bookings, fitness programs and more.</p>

<a href="login.html" class="login">Login</a>
<a href="signup.html" class="register">Register</a>
</div>

</body>
</html>