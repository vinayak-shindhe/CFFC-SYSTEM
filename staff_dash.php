<?php
session_start();
include "db.php";

if(!isset($_SESSION['staff_id'])){
header("Location: ../loginpage.html");
exit();
}

$staff_id=$_SESSION['staff_id'];

$staff=mysqli_fetch_assoc(mysqli_query($con,"
SELECT name FROM staff WHERE staff_id='$staff_id'
"));

$total=mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM students"));

$subjects=mysqli_query($con,"SELECT * FROM staff_subjects WHERE staff_id='$staff_id'");

$year1=mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM students WHERE year='1st year'"));
$year2=mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM students WHERE year='2nd year'"));
$year3=mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM students WHERE year='3rd year'"));


$where="";
if(isset($_GET['filter'])){
$year=$_GET['year'];
$status=$_GET['status'];

$conditions=[];

if($year!="all"){$conditions[]="a.year='$year'";}
if($status!="all"){$conditions[]="a.status='$status'";}

if(count($conditions)>0){
$where=" AND ".implode(" AND ",$conditions);
}
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Dashboard</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}

body{background:#dbeafe;display:flex}

.sidebar{
width:250px;
height:100vh;
background:#0f172a;
padding:35px 18px;
position:fixed;
display:flex;
flex-direction:column
}

.logo{
font-size:24px;
font-weight:700;
margin-bottom:40px;
color:white
}

.menu{
display:flex;
flex-direction:column;
gap:10px
}

.menu-item{
display:flex;
align-items:center;
gap:12px;
padding:13px 15px;
border-radius:12px;
text-decoration:none;
color:#9ca3af;
font-size:15px;
transition:.3s
}

.menu-item:hover{
background:#1e293b;
color:white
}

.menu-item.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-weight:600
}

.main{
margin-left:250px;
width:calc(100% - 250px);
padding:30px
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:30px
}

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1)
}

.card h2{margin-bottom:10px}

.subjects{line-height:26px}

.table-box{
background:white;
padding:20px;
border-radius:15px
}

table{
width:100%;
border-collapse:collapse;
margin-top:10px
}

th{
background:#4F8EF7;
color:white;
padding:12px;
text-align:left
}

td{
padding:12px;
border-bottom:1px solid #ddd
}

tr:hover{background:#f1f5f9}

select,button{
padding:10px;
border:none;
border-radius:8px;
margin-right:10px
}

button{
background:#4F8EF7;
color:white;
cursor:pointer
}
</style>

</head>

<body>
<div class="sidebar">
<div class="logo">CFFC System</div>

<div class="menu">
<a href="staff_dash.php" class="menu-item active">🏠 Dashboard</a>
<a href="mark_attendance.php" class="menu-item">📊 Upload Attendance</a>
<a href="attendance_report.php" class="menu-item">📈 Attendance Report</a>
<a href="upload_internals.php" class="menu-item">📝 Upload Internal</a>
<a href="internal_report.php" class="menu-item ">📊 Internal Report</a>
<a href="logout.php" class="menu-item">⏻ Logout</a>
</div>
</div>

<div class="main">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
<h1> Staff Dashboard</h1>
<div style="font-weight:600; font-size:16px;">
👤 <?php echo $staff['name']; ?>
</div>
</div>

<div class="cards">

<div class="card">
<h2><?php echo $total['total']; ?></h2>
<p>Total Students</p>
</div>

<div class="card">
<h2>Subjects</h2>
<div class="subjects">
<?php while($s=mysqli_fetch_assoc($subjects)){echo $s['subject_name']."<br>";} ?>
</div>
</div>

<div class="card">
<h2>By Year</h2>
<p>
1st : <?php echo $year1['total']; ?><br><br>
2nd : <?php echo $year2['total']; ?><br><br>
3rd : <?php echo $year3['total']; ?>
</p>
</div>

</div>



</div>

</body>
</html>