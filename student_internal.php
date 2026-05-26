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

$sem = $student['semester'];
if($sem > 6){ $sem = 6; }

$q = mysqli_query($con,"
SELECT subject,

SUM(CASE WHEN internal_no=1 THEN marks ELSE 0 END) as i1,
SUM(CASE WHEN internal_no=1 THEN max_marks ELSE 0 END) as m1,

SUM(CASE WHEN internal_no=2 THEN marks ELSE 0 END) as i2,
SUM(CASE WHEN internal_no=2 THEN max_marks ELSE 0 END) as m2,

SUM(CASE WHEN internal_no=3 THEN marks ELSE 0 END) as i3,
SUM(CASE WHEN internal_no=3 THEN max_marks ELSE 0 END) as m3

FROM internal_marks
WHERE regno='$regno' AND semester='$sem'
GROUP BY subject
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Internal Marks</title>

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

.section{
background:white;border-radius:16px;padding:20px;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

.section h2{
font-size:18px;margin-bottom:15px;color:#0f172a;
border-left:4px solid #4F8EF7;padding-left:8px;
}

.table-box{
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#f1f5f9;
padding:12px;
font-size:13px;
color:#334155;
text-align:center;
}

td{
padding:12px;
font-size:14px;
border-bottom:1px solid #e2e8f0;
text-align:center;
}

td:first-child, th:first-child{
text-align:left;
}

tr:hover{background:#f8fafc}

.no-data{
text-align:center;
padding:20px;
color:#dc2626;
font-weight:600;
}
</style>

</head>

<body>

<div class="sidebar">
<div class="logo">CFFC System</div>

<div class="menu">
<a href="sdash.php">Dashboard</a>
<a href="view_attendance.php">View Attendance</a>
<a href="student_internal.php" class="active">Internal Marks</a>
<a href="pay_fee.php">Pay Fees</a>
<a href="pay_fine.php">Pay Fines</a>
<a href="payment_history.php">Payment History</a>
<a href="fine_p_history.php">Fine Payment History</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="main">

<div class="section">

<h2>My Internal Marks (Semester <?php echo $sem; ?>)</h2>

<div class="table-box">

<table>

<tr>
<th>Subject</th>
<th>Internal 1</th>
<th>Internal 2</th>
<th>Internal 3</th>
<th>Total</th>
<th>Average</th>
</tr>

<?php 
if(mysqli_num_rows($q) > 0){
while($row=mysqli_fetch_assoc($q)){ 

$i1 = $row['m1'] ? $row['i1']."/".$row['m1'] : "-";
$i2 = $row['m2'] ? $row['i2']."/".$row['m2'] : "-";
$i3 = $row['m3'] ? $row['i3']."/".$row['m3'] : "-";

$total_marks = ($row['i1'] ?? 0) + ($row['i2'] ?? 0) + ($row['i3'] ?? 0);
$total_max = ($row['m1'] ?? 0) + ($row['m2'] ?? 0) + ($row['m3'] ?? 0);

$total = $total_max > 0 ? $total_marks."/".$total_max : "-";

$avg = $total_max > 0 ? round(($total_marks/$total_max)*100,2)."%" : "-";
?>

<tr>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $i1; ?></td>
<td><?php echo $i2; ?></td>
<td><?php echo $i3; ?></td>
<td><b><?php echo $total; ?></b></td>
<td><?php echo $avg; ?></td>
</tr>

<?php } } else { ?>

<tr>
<td colspan="6" class="no-data">No Internal Marks Available</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>