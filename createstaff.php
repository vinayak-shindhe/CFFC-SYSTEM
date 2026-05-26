<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Registration</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif;
}
body{
background:#d2e1f1;
min-height:100vh;
display:flex;
flex-direction:column;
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
transition:.3s;
}
.nav a:hover{
color:#4F8EF7;
}
.main{
flex:1;
display:flex;
justify-content:center;
align-items:center;
padding-top:90px;
padding-bottom:70px;
}
.card{
width:380px;
background:white;
padding:30px;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
h1{
font-size:22px;
margin-bottom:5px;
color:#0f172a;
}
.subtitle{
color:#64748b;
font-size:13px;
margin-bottom:20px;
}
.field{
margin-bottom:15px;
}
.field label{
font-size:13px;
font-weight:600;
color:#334155;
display:block;
margin-bottom:5px;
}
.field input,
.field select{
width:100%;
padding:12px;
border:1px solid #cbd5e1;
border-radius:10px;
font-size:14px;
background:#f8fafc;
}
.field input:focus,
.field select:focus{
outline:none;
border:1px solid #4F8EF7;
}
input[type=submit]{
width:100%;
padding:14px;
border:none;
border-radius:10px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-size:15px;
font-weight:600;
cursor:pointer;
transition:.3s;
}
input[type=submit]:hover{
transform:translateY(-1px);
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
}
</style>


<script>
function validate(){

    name = document.check.name.value.trim();
  userid = document.check.userid.value.trim().toUpperCase();
    document.check.userid.value = userid;

    password = document.check.password.value.trim();
     subject = document.check.subject.value;

    if(name == ""){
        alert("Enter name");
        document.check.name.focus();
        return false;
    }

    if(!/^[A-Za-z\s]+$/.test(name)){
        alert("Name must contain only alphabets");
        return false;
    }

    if(name.length < 2 || name.length > 20){
        alert("Name must be between 2 and 20 characters");
        return false;
    }

    if(userid == ""){
        alert("Enter Staff ID");
        return false;
    }

    if(!/^[A-Z0-9]+$/.test(userid)){
        alert("Staff ID must contain only uppercase letters and numbers");
        return false;
    }

    if(userid.length > 10){
        alert("Staff ID must be less than 10 characters");
        return false;
    }

    if(password == ""){
        alert("Enter password");
        return false;
    }

    if(password.length < 4){
        alert("Password must be at least 4 characters");
        return false;
    }


    return true;
}
</script>

</head>

<body>

<header class="header">
<div class="logo">CFFC SYSTEM</div>
<nav class="nav">
<a href="home.html">Home</a>
<a href="admin.php">Admin Dashboard</a>
</nav>
</header>

<?php
$con=mysqli_connect("localhost","root","","college");
$sub_result=mysqli_query($con,"SELECT * FROM subjects");
?>

<div class="main">
<form method="POST" action="addstaff.php" name="check" onsubmit="return validate();">
    <div class="card">

<h1>Staff Registration</h1>
<div class="subtitle">Add New Staff</div>

<div class="field">
<label>Full Name</label>
<input type="text" name="name" placeholder="Enter name" >
</div>

<div class="field">
<label>Staff ID</label>
<input type="text" name="userid" placeholder="Enter staff ID" >
</div>

<div class="field">
<label>Password</label>
<input type="password" name="password" placeholder="Create password" >
</div>


<input type="submit" value="Add Staff" >

</div>
</form>

</div>

<footer class="footer">
© 2026 CFFC System | J.H Patel Institute of Management and Technology
</footer>

</body>
</html>


