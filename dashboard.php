<?php
session_start();

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Graphicwala</title>
<link rel="stylesheet" href="style.css">

<style>
.dashboard-box{
width:90%;
max-width:900px;
margin:50px auto;
background:#fff;
padding:40px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
text-align:center;
}

.dashboard-box h1{
margin-bottom:10px;
font-size:38px;
color:#111;
}

.dashboard-box p{
font-size:18px;
margin-bottom:30px;
color:#555;
}

.menu{
display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;
}

.menu a{
text-decoration:none;
padding:15px 25px;
background:linear-gradient(135deg,#ff6a00,#ee0979);
color:#fff;
border-radius:30px;
font-weight:bold;
transition:0.3s;
}

.menu a:hover{
transform:scale(1.05);
}
</style>
</head>

<body>

<div class="navbar">
<div class="logo">Graphicwala</div>

<div>
<a href="dashboard.php">Dashboard</a>
<a href="courses.php">Courses</a>
<a href="mycourses.php">My Courses</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="dashboard-box">

<h1>Welcome, <?php echo $_SESSION['user_name']; ?> 🎉</h1>

<p>Start learning creative skills and grow your design career.</p>

<div class="menu">
<a href="courses.php">View Courses</a>
<a href="mycourses.php">My Enrolled Courses</a>
<a href="certificate.php">Download Certificate</a>
<a href="logout.php">Logout</a>
</div>

</div>

<div class="footer">
© 2026 Graphicwala | Dashboard
</div>

</body>
</html>