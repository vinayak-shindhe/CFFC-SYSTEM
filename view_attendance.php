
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

$attendance_q = mysqli_query($con,"
SELECT subject,
SUM(total_classes) AS total,
SUM(present_classes) AS present
FROM sem_attendance
WHERE regno='$regno' AND semester='$sem'
GROUP BY subject
");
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
<a href="sdash.php" >Dashboard</a>
<a href="view_attendance.php" class="active">View Attendance</a>
<a href="student_internal.php">Internal Marks</a>
<a href="pay_fee.php">Pay Fees</a>
<a href="pay_fine.php">Pay Fines</a>
<a href="payment_history.php">Payment History</a>
<a href="fine_p_history.php" >Fine Payment History</a>
<a href="logout.php">Logout</a>
</div>
</div>
<div class="main">
<div class="section">

<h2>Subject Wise Attendance</h2>

<table>
<tr>
<th>Subject</th>
<th>Total Classes</th>
<th>Present</th>
<th>Attendance %</th>
</tr>

<?php while($row = mysqli_fetch_assoc($attendance_q)){

    $subject = $row['subject'];
    $total = $row['total'];
    $present = $row['present'];

    $percentage = 0;
    if($total > 0){
        $percentage = ($present / $total) * 100;
    }

    $class = ($percentage < 75) ? "low" : "good";
?>

<tr>
<td><?php echo $subject; ?></td>
<td><?php echo $total; ?></td>
<td><?php echo $present; ?></td>
<td class="<?php echo $class; ?>">
    <?php echo round($percentage,2); ?>%
</td>
</tr>

<?php } ?>

</table>

</div>

</div>


</body>
</html>



