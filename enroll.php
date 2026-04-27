<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
}

$user_id = $_SESSION['user_id'];
$course_id = $_GET['id'];

/* Check already enrolled */
$check = "SELECT * FROM enrollments 
WHERE user_id='$user_id' AND course_id='$course_id'";

$result = mysqli_query($conn,$check);

if(mysqli_num_rows($result) > 0)
{
echo "<script>
alert('You already enrolled in this course');
window.location='mycourses.php';
</script>";
}
else
{
$sql = "INSERT INTO enrollments(user_id,course_id)
VALUES('$user_id','$course_id')";

mysqli_query($conn,$sql);

echo "<script>
alert('Course Enrolled Successfully');
window.location='mycourses.php';
</script>";
}
?>