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
<title>Certificate</title>

<style>
body{
text-align:center;
font-family:Arial;
padding:100px;
background:#f5f5f5;
}

.box{
background:#fff;
padding:50px;
border:8px solid gold;
width:800px;
margin:auto;
}

h1{
font-size:50px;
color:#111;
}

h2{
font-size:35px;
margin:20px 0;
}

p{
font-size:22px;
}
</style>
</head>

<body>

<div class="box">

<h1>Certificate of Completion</h1>

<p>This is proudly awarded to</p>

<h2><?php echo $_SESSION['user_name']; ?></h2>

<p>For Successfully Completing Course at Graphicwala</p>

<br><br>

<p>Date: <?php echo date("d-m-Y"); ?></p>

</div>

</body>
</html>