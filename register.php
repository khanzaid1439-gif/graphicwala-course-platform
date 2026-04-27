<?php
include 'db.php';

if(isset($_POST['register']))
{
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

if(mysqli_query($conn,$sql))
{
echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
}
else
{
echo "<script>alert('Email Already Exists');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Graphicwala</title>
<link rel="stylesheet" href="style.css">
<style>
.form-box{
width:400px;
margin:60px auto;
background:#fff;
padding:30px;
border-radius:15px;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
}
.form-box h2{text-align:center;margin-bottom:20px;}
.form-box input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:8px;
}
.form-box button{
width:100%;
padding:12px;
background:#111;
color:#fff;
border:none;
border-radius:25px;
cursor:pointer;
}
</style>
</head>
<body>

<div class="form-box">
<h2>Create Account</h2>

<form method="post">
<input type="text" name="name" placeholder="Enter Name" required>
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="register">Register</button>
</form>

<br>
<center><a href="login.php">Already have account?</a></center>
</div>

</body>
</html>