<?php
session_start();
include 'db.php';

if(isset($_POST['login']))
{
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
$row = mysqli_fetch_assoc($result);

$_SESSION['user_id'] = $row['id'];
$_SESSION['user_name'] = $row['name'];

header("Location: dashboard.php");
}
else
{
echo "<script>alert('Invalid Login');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Graphicwala</title>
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
.show-pass{
display:flex;
align-items:center;
gap:10px;
margin:12px 0 18px 0;
}

.show-pass input[type="checkbox"]{
width:auto;
margin:0;
cursor:pointer;
}

.show-pass label{
font-size:16px;
cursor:pointer;
}
</style>
</head>
<body>

<div class="form-box">
<h2>Login Now</h2>

<form method="post">
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" id="pass" placeholder="Enter Password" required>

<br><br>
<div class="show-pass">
    <input type="checkbox" id="check" onclick="showPass()">
    <label for="check">Show Password</label>
</div>
<script>
function showPass()
{
var x = document.getElementById("pass");

if(x.type=="password")
x.type="text";
else
x.type="password";
}
</script>

<button type="submit" name="login">Login</button>
</form>

<br>
<center><a href="register.php">Create new account</a></center>
</div>

</body>
</html>