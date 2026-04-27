<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Courses - Graphicwala</title>
<link rel="stylesheet" href="style.css">

<style>
.wrap{
width:95%;
max-width:1200px;
margin:40px auto;
}

.heading{
text-align:center;
font-size:48px;
color:#fff;
margin-bottom:30px;
padding-top:20px;
}

/* 3 cards in one row */
.grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:30px;
max-width:1100px;
margin:auto;
justify-items:center;
}

/* Responsive */
@media(max-width:992px){
.grid{
grid-template-columns:repeat(2,1fr);
}
}

@media(max-width:768px){
.grid{
grid-template-columns:1fr;
}
}

.card{
width:300px;
background:#fff;
padding:25px;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
text-align:center;
min-height:320px;

display:flex;
flex-direction:column;
justify-content:space-between;

transition:0.3s;
}

.card:hover{
transform:translateY(-8px);
}

.card h2{
margin-bottom:15px;
font-size:24px;
color:#111;
}

.card p{
margin-bottom:12px;
color:#555;
}

.price{
font-size:22px;
font-weight:bold;
color:#ee0979;
margin-bottom:20px;
}

.empty{
background:#fff;
padding:20px;
border-radius:15px;
text-align:center;
max-width:500px;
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

<div class="wrap">

<h1 class="heading">My Enrolled Courses</h1>

<div class="grid">

<?php

$sql = "SELECT courses.* FROM enrollments
INNER JOIN courses ON enrollments.course_id = courses.id
WHERE enrollments.user_id='$user_id'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
while($row = mysqli_fetch_assoc($result))
{
?>

<div class="card">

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

<a href="remove.php?id=<?php echo $row['id']; ?>" class="btn">
Remove Course
</a>

</div>

<?php
}
}
else
{
echo "<div class='empty'>
<h2>No Courses Enrolled Yet</h2>
<p>Go to Courses page and enroll now.</p>
</div>";
}
?>

</div>
</div>

<div class="footer">
© 2026 Graphicwala | My Courses
</div>

</body>
</html>