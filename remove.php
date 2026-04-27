<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
}

$user_id = $_SESSION['user_id'];
$course_id = $_GET['id'];

$sql = "DELETE FROM enrollments 
WHERE user_id='$user_id' AND course_id='$course_id'";

mysqli_query($conn,$sql);

header("Location: mycourses.php");
?>