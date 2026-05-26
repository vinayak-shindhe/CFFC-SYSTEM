<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Registration</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif;
}
.header{
position:fixed;
top:0;
left:0;
width:100%;
height:70px;
background:#0f172a;
color:#e2e8f0;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 50px;
z-index:1000;
box-shadow:0 2px 10px rgba(0,0,0,0.2);
}
.logo{
font-size:22px;
font-weight:bold;
}
.nav a{
text-decoration:none;
color:#e2e8f0;
margin-left:30px;
font-size:15px;
transition:color .3s;
}
.nav a:hover{
color:#38bdf8;
}
.footer{
position:fixed;
bottom:0;
left:0;
width:100%;
height:60px;
background:#0f172a;
color:#94a3b8;
display:flex;
align-items:center;
justify-content:center;
font-size:14px;
z-index:1000;
}
body{
margin:0;
font-family:"Segoe UI",sans-serif;
background:#d2e1f1;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
.card{
width:380px;
background:rgba(255,255,255,0.95);
padding:30px;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,0.4);
text-align:center;
}
h1{
margin:6px 0;
font-size:20px;
}
.field{
width:100%;
margin-bottom:8px;
text-align:left;
}
.field label{
font-size:11px;
color:#555;
font-weight:600;
}
.field input{
width:93%;
padding:8px;
border:1px solid #ddd;
border-radius:6px;
margin-top:4px;
font-size:13px;
}
.field input:focus{
outline:none;
border:2px solid #6366f1;
box-shadow:0 0 5px #0f172a;
}
input[type=submit]{
width:100%;
padding:10px;
border:none;
border-radius:8px;
background:#6366f1;
color:#fff;
font-size:16px;
cursor:pointer;
}
input[type=submit]:hover{
background:#6366f1;
}
</style>
</head>

<body>

<header class="header">
<div class="logo">CFFC SYSTEM</div>
<nav class="nav">
<a href="admin.php">Admin Dashboard</a>
</nav>
</header>

<?php
$rg=$_GET['regno'];
$con=mysqli_connect("localhost","root","","college");
$sql="SELECT * FROM students WHERE regno='$rg'";
$rs=mysqli_query($con,$sql);

if(mysqli_num_rows($rs)>0){
$row=mysqli_fetch_assoc($rs);
$name=$row['f_name'];
$password=$row['password'];
$reg=$row['regno'];
$fee=$row['fee'];
$year=$row['year'];
$sem=$row['semester'];
}
?>

<form method="POST" action="delete.php">
<div class="card">

<h1>Check Details Before Delete</h1>

<div class="field">
<label>Register Number</label>
<input type="text" value="<?php echo $reg; ?>" name="regno" required readonly>
</div>

<div class="field">
<label>Full Name</label>
<input type="text" value="<?php echo $name; ?>" name="nm" readonly>
</div>

<div class="field">
<label>Year</label>
<input type="text" value="<?php echo $year; ?>" name="year" readonly>
</div>

<div class="field">
<label>sem</label>
<input type="text" value="<?php echo $sem; ?>" name="sem" readonly>
</div>

<input type="submit" value="Delete Student">

</div>
</form>

<footer class="footer">
© 2026 CFFC System | J.H Patel Institute of Management and Technology
</footer>

</body>
</html>