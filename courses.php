<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Courses - Graphicwala</title>
<link rel="stylesheet" href="style.css">

<style>
.course-section{
width:95%;
max-width:1200px;
margin:40px auto;
}

.course-title{
text-align:center;
font-size:40px;
color:#fff;
margin-bottom:30px;
}

.search-box{
text-align:center;
margin-bottom:30px;
}

.search-box input{
padding:12px;
width:260px;
border:none;
border-radius:10px;
outline:none;
}

.search-box button{
padding:12px 20px;
border:none;
border-radius:10px;
background:#111;
color:#fff;
cursor:pointer;
}

.course-grid{
display:flex;
flex-wrap:wrap;
justify-content:center;
gap:25px;
}

.course-card{
width:300px;
background:#fff;
padding:25px;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
text-align:center;
transition:0.3s;
}

.course-card:hover{
transform:translateY(-8px);
}

.course-card h2{
font-size:24px;
margin-bottom:15px;
color:#111;
}

.course-card p{
font-size:16px;
margin-bottom:12px;
color:#555;
min-height:50px;
}

.price{
font-size:22px;
font-weight:bold;
color:#ee0979;
margin-bottom:18px;
}

.btn-enroll{
display:inline-block;
padding:12px 22px;
background:linear-gradient(135deg,#ff6a00,#ee0979);
color:#fff;
text-decoration:none;
border-radius:25px;
font-weight:bold;
}

.no-data{
background:#fff;
padding:20px;
border-radius:15px;
text-align:center;
width:350px;
margin:auto;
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

<div class="course-section">

<h1 class="course-title">Our Creative Courses</h1>

<div class="search-box">
<form method="get">
<input type="text" name="search" placeholder="Search Course">
<button type="submit">Search</button>
</form>
</div>

<div class="course-grid">

<?php

if(isset($_GET['search']))
{
$search = $_GET['search'];
$sql = "SELECT * FROM courses WHERE course_name LIKE '%$search%'";
}
else
{
$sql = "SELECT * FROM courses";
}

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0)
{
while($row = mysqli_fetch_assoc($result))
{
?>

<div class="course-card">

<h2><?php echo $row['course_name']; ?></h2>

<p><?php echo $row['description']; ?></p>

<div class="price">
<?php
if($row['price']=="Free")
{
echo "Free";
}
else
{
echo "Rs. ".$row['price'];
}
?>
</div>

<a href="enroll.php?id=<?php echo $row['id']; ?>" class="btn-enroll">
Enroll Now
</a>

</div>

<?php
}
}
else
{
echo "<div class='no-data'>
<h2>No Course Found</h2>
<p>Try another search.</p>
</div>";
}
?>

</div>
</div>

<div class="footer">
© 2026 Graphicwala | Courses
</div>

</body>
</html>