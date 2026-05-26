<?php
session_start();
include "db.php";

if(!isset($_SESSION['staff_id'])){
    header("Location: loginpage.html");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$where = "WHERE s.status='active'";

$staff_subjects = [];
$sub_q = mysqli_query($con,"SELECT subject_name FROM staff_subjects WHERE staff_id='$staff_id'");
while($sub = mysqli_fetch_assoc($sub_q)){
    $staff_subjects[] = $sub['subject_name'];
}

if(count($staff_subjects) > 0){
    $subject_list = "'" . implode("','", $staff_subjects) . "'";
    $where .= " AND im.subject IN ($subject_list)";
}

if(isset($_GET['filter'])){
    $subject = $_GET['subject'];
    $regno = $_GET['regno'] ?? "";

    if($subject != "all"){ $where .= " AND im.subject='$subject'"; }
    if($regno != ""){ $where .= " AND s.regno='$regno'"; }
}

$q = mysqli_query($con,"
SELECT im.*, s.f_name as student_name
FROM internal_marks im
JOIN students s ON im.regno=s.regno
$where
ORDER BY im.semester DESC
");

$avg = mysqli_query($con,"
SELECT im.regno, im.subject, AVG(im.percentage) as avgp
FROM internal_marks im
JOIN students s ON im.regno = s.regno
$where
GROUP BY im.regno, im.subject
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Internal Report</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI"}

body{background:#dbeafe;display:flex}

/* SIDEBAR */
.sidebar{
width:250px;height:100vh;background:#0f172a;
padding:35px 18px;position:fixed;display:flex;flex-direction:column
}

.logo{
font-size:24px;font-weight:700;margin-bottom:40px;color:white
}

.menu{display:flex;flex-direction:column;gap:10px}

.menu-item{
padding:13px 15px;border-radius:12px;text-decoration:none;
color:#9ca3af;font-size:15px
}

.menu-item:hover{background:#1e293b;color:white}

.menu-item.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;font-weight:600
}

/* MAIN */
.main{
margin-left:250px;width:calc(100% - 250px);padding:30px
}

.filter-box{
background:#fff;padding:15px;border-radius:12px;
margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap
}

input,select{
padding:10px;border-radius:8px;
border:1px solid #cbd5e1;background:#f8fafc
}

button{
background:#4F8EF7;color:white;border:none;
padding:10px 15px;border-radius:8px;cursor:pointer
}

.table-box{
background:#fff;padding:20px;border-radius:15px;margin-top:20px
}

table{
width:100%;border-collapse:collapse;text-align:center
}

th{
background:#f1f5f9;padding:12px;color:#475569
}

td{
padding:12px;border-bottom:1px solid #e2e8f0
}

tr:hover{
background:#f8fafc
}

.percentage{
font-weight:600;color:#16a34a
}
</style>
</head>

<body>

<div class="sidebar">
<div class="logo">CFFC System</div>

<div class="menu">
<a href="staff_dash.php" class="menu-item">🏠 Dashboard</a>
<a href="mark_attendance.php" class="menu-item">📊 Upload Attendance</a>
<a href="attendance_report.php" class="menu-item">📈 Attendance Report</a>
<a href="upload_internals.php" class="menu-item">📝 Upload Internal</a>
<a href="internal_report.php" class="menu-item active">📊 Internal Report</a>
<a href="logout.php" class="menu-item">⏻ Logout</a>
</div>
</div>

<div class="main">

<h2>Internal Marks Report</h2>

<!-- FILTER -->
<div class="filter-box">
<form method="GET">

<input type="text" name="regno" placeholder="Reg No">

<select name="subject">
<option value="all">All Subjects</option>
<?php foreach($staff_subjects as $s){ echo "<option>$s</option>"; } ?>
</select>

<button name="filter">Filter</button>

</form>
</div>

<!-- MAIN TABLE -->
<div class="table-box">
<table>

<tr>
<th>Name</th>
<th>Reg No</th>
<th>Subject</th>
<th>Semester</th>
<th>Internal</th>
<th>Total</th>
<th>Marks</th>

</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['regno']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td>Internal <?php echo $row['internal_no']; ?></td>
<td><?php echo $row['max_marks']; ?></td>
<td><?php echo $row['marks']; ?></td>

</tr>

<?php } ?>

</table>
</div>

<!-- AVERAGE TABLE -->
<div class="table-box">
<h3>Average Percentage</h3>

<table>

<tr>
<th>Reg No</th>
<th>Subject</th>
<th>Average %</th>
</tr>

<?php while($a=mysqli_fetch_assoc($avg)){ ?>

<tr>
<td><?php echo $a['regno']; ?></td>
<td><?php echo $a['subject']; ?></td>
<td class="percentage"><?php echo round($a['avgp'],2); ?>%</td>
</tr>

<?php } ?>

</table>
</div>

</div>

</body>
</html>