<?php

session_start();

$con=mysqli_connect("localhost","root","","college");

if(!$con){
die("Connection failed: ".mysqli_connect_error());
}

$user=$_POST['user'];

if($user=="admin"){

$username=$_POST['adname'];
$password=$_POST['apwd'];

$query="SELECT * FROM admin WHERE u_name='$username'";
$result=mysqli_query($con,$query);

if(mysqli_num_rows($result)>0){

$row=mysqli_fetch_assoc($result);

if($row['password']==$password){

$_SESSION['name']=$row['f_name'];
$_SESSION['role']="admin";

header("Location: admin.php");
exit();

}else{

echo "<script>alert('Wrong Admin Password'); window.location.href='loginpage.html';</script>";

}

}else{

$query2="SELECT * FROM staff WHERE staff_id='$username'";
$result2=mysqli_query($con,$query2);

if(mysqli_num_rows($result2)>0){

$row2=mysqli_fetch_assoc($result2);

if($row2['status']=="inactive"){

echo "<script>alert('Wait For Approval'); window.location.href='loginpage.html';</script>";

}else{

if($row2['password']==$password){

$_SESSION['staff_id']=$row2['staff_id'];
$_SESSION['role']="staff";

header("Location: staff_dash.php");
exit();

}else{

echo "<script>alert('Wrong Staff Password'); window.location.href='loginpage.html';</script>";

}

}

}else{

$query3="SELECT * FROM manager WHERE username='$username'";
$result3=mysqli_query($con,$query3);

if(mysqli_num_rows($result3)>0){

$row3=mysqli_fetch_assoc($result3);

if($row3['password']==$password){

$_SESSION['manager']=$row3['username'];
$_SESSION['manager_name']=$row3['name'];
$_SESSION['role']="manager";

header("Location: manager.php");
exit();

}else{

echo "<script>alert('Wrong Manager Password'); window.location.href='loginpage.html';</script>";

}

}else{

$query4="SELECT * FROM employee WHERE username='$username'";
$result4=mysqli_query($con,$query4);

if(mysqli_num_rows($result4)>0){

$row4=mysqli_fetch_assoc($result4);

if($row4['password']==$password){

$_SESSION['employee']=$row4['username'];
$_SESSION['employee_name']=$row4['name'];
$_SESSION['role']="employee";

header("Location: employee.php");
exit();

}else{

echo "<script>alert('Wrong Employee Password'); window.location.href='loginpage.html';</script>";

}

}else{

echo "<script>alert('User Not Found'); window.location.href='loginpage.html';</script>";

}

}

}

}

}elseif($user=="student"){

$regno=$_POST['regno'];
$password=$_POST['spwd'];

$query="SELECT * FROM students WHERE regno='$regno'";
$result=mysqli_query($con,$query);

if(mysqli_num_rows($result)>0){

$row=mysqli_fetch_assoc($result);

if($row['status']=="inactive"){

echo "<script>alert('Wait For Approval'); window.location.href='loginpage.html';</script>";

}else{

if($row['password']==$password){

$_SESSION['student_name']=$row['f_name'];
$_SESSION['regno']=$row['regno'];
$_SESSION['role']="student";

header("Location: sdash.php?regno=$regno");
exit();

}else{

echo "<script>alert('Wrong Student Password'); window.location.href='loginpage.html';</script>";

}

}

}else{

echo "<script>alert('Student Not Found'); window.location.href='loginpage.html';</script>";

}

}

?>