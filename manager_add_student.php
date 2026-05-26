<?php
session_start();
include "db.php";

if(isset($_POST['save'])){

$name = $_POST['name'];
$regno = $_POST['regno'];
$course = $_POST['course'];
$year = $_POST['year'];
$password = $_POST['password'];

if($year == "1st year"){
    $sem = 1;
    $y = 1;
}
elseif($year == "2nd year"){
    $sem = 3;
    $y = 2;
}
elseif($year == "3rd year"){
    $sem = 5;
    $y = 3;
}

$check = "SELECT * FROM students WHERE regno='$regno'";
$result = mysqli_query($con,$check);

if(mysqli_num_rows($result) > 0){
    echo "<script>alert('This Student Already Exist!'); window.location.href='manager_add_student.php';</script>";
} else {

    $q = mysqli_query($con,"SELECT amount FROM year_fee WHERE year='$y'");
    $r = mysqli_fetch_assoc($q);
    $fee = $r['amount'];

    $sql="INSERT INTO students (f_name, regno, password, fee, balance, status, course, year, semester) 
    VALUES ('$name','$regno','$password','$fee','$fee','inactive','$course','$year','$sem')";

    if(mysqli_query($con,$sql)){
        echo "<script>alert('Student added successfully'); window.location.href='manager.php';</script>";
    }else{
        echo "Error: ".mysqli_error($con);
    }
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif;
}

body{
background:#dbeafe;
display:flex;
color:#0f172a;
}

.sidebar{
width:250px;
height:100vh;
background:#0f172a;
padding:35px 18px;
position:fixed;
top:0;
left:0;
overflow-y:auto;
}

.logo{
font-size:24px;
font-weight:700;
color:white;
margin-bottom:40px;
}

.menu{
display:flex;
flex-direction:column;
gap:10px;
}

.menu-item{
display:flex;
align-items:center;
gap:12px;
padding:13px 15px;
border-radius:12px;
text-decoration:none;
color:#9ca3af;
transition:0.3s;
}

.menu-item:hover{
background:#1e293b;
color:white;
}

.menu-item.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-weight:600;
}

.main{
margin-left:250px;
width:calc(100% - 250px);
display:flex;
justify-content:center;
align-items:center;
padding:40px;
}

.container{
width:500px;
background:white;
padding:35px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.title{
font-size:28px;
font-weight:bold;
margin-bottom:8px;
color:#0f172a;
}

.subtitle{
color:#64748b;
margin-bottom:25px;
}

label{
display:block;
margin-top:15px;
margin-bottom:6px;
font-weight:600;
color:#334155;
}

input,select{
width:100%;
padding:14px;
border:1px solid #cbd5e1;
border-radius:10px;
font-size:15px;
background:#f8fafc;
}

input:focus,
select:focus{
outline:none;
border:1px solid #4F8EF7;
}

button{
width:100%;
padding:15px;
margin-top:25px;
border:none;
border-radius:12px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-size:16px;
font-weight:600;
cursor:pointer;
}

button:hover{
opacity:0.9;
}
</style>

<script>
function valid(){

let name = document.check.name.value.trim();
let regno = document.check.regno.value.trim().toUpperCase();
document.check.regno.value = regno;

let course = document.check.course.value;
let year = document.check.year.value;
let password = document.check.password.value.trim();

if(name == ""){
alert("Enter Student name");
document.check.name.focus();
return false;
}
else if(!/^[A-Za-z\s]+$/.test(name)){
alert("Name should contain only alphabets");
return false;
}

else if(regno == ""){
alert("Enter Register No");
document.check.regno.focus();
return false;
}
else if(!/^[A-Z0-9]+$/.test(regno)){
alert("Register number must contain only uppercase letters and numbers");
return false;
}
else if(regno.length < 12){
alert("Register number must be minimum 12 characters");
return false;
}
else if(course == ""){
alert("Please select course");
document.check.course.focus();
return false;
}

else if(year == ""){
alert("Please select year");
document.check.year.focus();
return false;
}

else if(password == ""){
alert("Please enter password");
document.check.password.focus();
return false;
}

return true;
}
</script>

</head>

<body>

<div class="sidebar">

<div class="logo">
CFFC System
</div>

<div class="menu">

<a href="manager.php" class="menu-item">
<span>🏠</span>
Dashboard
</a>

<a href="manager_add_student.php" class="menu-item active">
<span>🎓</span>
Add Student
</a>

<a href="manager_collect_fee.php" class="menu-item">
<span>💰</span>
Collect Fee
</a>

<a href="logout.php" class="menu-item">
<span>⏻</span>
Logout
</a>

</div>

</div>

<div class="main">

<div class="container">

<div class="title">
Add Student
</div>

<div class="subtitle">
Create new student account
</div>

<form method="POST" name="check" onsubmit="return valid();">

<label>Full Name</label>
<input type="text" name="name" >

<label>Register Number</label>
<input type="text" name="regno" >

<label>Password</label>
<input type="text" name="password"  autocomplete="off">

<label>Course</label>
<select name="course">
<option value="">Select Cource</option>
<option>BCA</option>
</select>

<label>Year</label>
<select name="year" >
<option value="">Select Year</option>
<option>1st year</option>
<option>2nd year</option>
<option>3rd year</option>
</select>

<button type="submit" name="save">
Add Student
</button>

</form>

</div>

</div>

</body>
</html>