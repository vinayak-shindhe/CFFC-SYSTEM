<?php
session_start();
include "db.php";

if(!isset($_SESSION['regno'])){
    header("Location: loginpage.html");
    exit();
}

$regno = $_SESSION['regno'];

$student_q = mysqli_query($con,"SELECT * FROM students WHERE regno='$regno'");
$student = mysqli_fetch_assoc($student_q);

$total_fine = 0;
$subject_data = [];
$sem=$student['semester'];
if($sem>6){
    $sem="6";
}


$attendance_q = mysqli_query($con,"
SELECT subject,
SUM(total_classes) as total,
SUM(present_classes) as present
FROM sem_attendance
WHERE regno='$regno' And semester='$sem'
GROUP BY subject
");


$fine_q = mysqli_query($con,"
SELECT SUM(fine_amount) as total_fine 
FROM fines
WHERE regno='$regno' AND status='unpaid'
");

$fine_data = mysqli_fetch_assoc($fine_q);
$fine = $fine_data['total_fine'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}
body{background:#eef4ff;display:flex}
.sidebar{
width:250px;height:100vh;background:#0f172a;
position:fixed;padding:30px 18px;color:white;
}
.logo{font-size:22px;font-weight:700;margin-bottom:40px}
.menu{display:flex;flex-direction:column;gap:10px}
.menu a{
text-decoration:none;color:#9ca3af;padding:13px 15px;
border-radius:12px;transition:.25s;
}
.menu a:hover{background:#1e293b;color:#fff}
.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white !important;font-weight:600
}
.main{
margin-left:250px;width:calc(100% - 250px);padding:30px;
}
.header{margin-bottom:25px}
.welcome h1{font-size:26px;color:#0f172a}
.welcome p{color:#64748b;margin-top:4px}
.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:18px;margin-bottom:25px;
}
.card{
background:white;padding:18px;border-radius:16px;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
border-left:5px solid #4F8EF7;
}
.card p{color:#64748b;font-size:13px}
.card h2{font-size:22px;margin-top:5px;color:#0f172a}
.section{
background:white;border-radius:16px;padding:20px;
margin-bottom:20px;box-shadow:0 6px 18px rgba(0,0,0,0.08);
}
.section h2{
font-size:18px;margin-bottom:12px;color:#0f172a;
border-left:4px solid #4F8EF7;padding-left:8px;
}
table{width:100%;border-collapse:collapse;margin-top:10px}
th{
background:#f1f5f9;padding:12px;font-size:13px;
color:#334155;text-align:left;
}
td{
padding:12px;font-size:14px;
border-bottom:1px solid #e2e8f0;
}
tr:hover{background:#f8fafc}
</style>

</head>

<body>

<div class="sidebar">
<div class="logo">CFFC System</div>

<div class="menu">
<a href="sdash.php" class="active">Dashboard</a>
<a href="view_attendance.php">View Attendance</a>
<a href="student_internal.php">Internal Marks</a>
<a href="pay_fee.php">Pay Fees</a>
<a href="pay_fine.php">Pay Fines</a>
<a href="payment_history.php">Payment History</a>
<a href="fine_p_history.php" >Fine Payment History</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="main">

<div class="header">
<div class="welcome">
<h1>Welcome, <?php echo $student['f_name']; ?></h1>
<p>Student Dashboard</p>
</div>
</div>

<div class="cards">

<div class="card">
<p>Course</p>
<h2><?php echo $student['course']; ?></h2>
</div>

<div class="card">
<p>Year</p>
<h2><?php echo $student['year']; ?></h2>
</div>

<div class="card">
<p>Fees Paid</p>
<h2>₹<?php echo $student['paid']; ?></h2>
</div>

<div class="card">
<p>Pending Fees</p>
<h2>₹<?php echo $student['balance']; ?></h2>
</div>

<div class="card">
<p>Total Attendance Fine</p>
<h2>₹<?php echo $fine; ?></h2>
</div>


</div>

<div class="section">

<h2>Student Information</h2>

<table>
<tr><th>Name</th><td><?php echo $student['f_name']; ?></td></tr>
<tr><th>Reg No</th><td><?php echo $student['regno']; ?></td></tr>
<tr><th>Course</th><td><?php echo $student['course']; ?></td></tr>
<tr><th> Current Semester</th><td><?php echo $student['semester']; ?></td></tr>
<tr><th>Status</th><td><?php echo $student['status']; ?></td></tr>
</table>

</div>



</body>
</html>