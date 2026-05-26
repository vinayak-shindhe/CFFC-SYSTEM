<?php
session_start();
include "db.php";

if(!isset($_SESSION['name'])){
    header("Location: loginpage.html");
    exit();
}

$semester = $_GET['semester'] ?? "";
$type = $_GET['type'] ?? "";

$status = ($type == "paid") ? "paid" : "unpaid";

if($semester!=""){
    $students = mysqli_query($con,"
    SELECT * FROM students 
    WHERE status='active' AND semester='$semester'
    ");
}else{
    $students = mysqli_query($con,"
    SELECT * FROM students 
    WHERE status='active'
    ");
}

$paid_q = mysqli_query($con,"
SELECT SUM(f.fine_amount) as total_paid
FROM fines f
JOIN students s ON f.regno=s.regno
WHERE s.status='active'
AND f.status='paid'
");

$paid_data = mysqli_fetch_assoc($paid_q);
$total_paid = $paid_data['total_paid'] ?? 0;

$pending_q = mysqli_query($con,"
SELECT SUM(f.fine_amount) as total_pending
FROM fines f
JOIN students s ON f.regno=s.regno
WHERE s.status='active'
AND f.status='unpaid'

");

$pending_data = mysqli_fetch_assoc($pending_q);
$total_pending = $pending_data['total_pending'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Fine</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif
}

body{
background:#dbeafe;
display:flex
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
display:flex;
flex-direction:column;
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
}

.menu-item:hover{
background:#1e293b;
color:white
}

.menu-item.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-weight:600;
}

.main{
margin-left:250px;
width:calc(100% - 250px);
padding:30px
}

.filter-box{
background:white;
padding:20px;
border-radius:15px;
margin-bottom:20px
}

select,button{
padding:10px;
margin:5px;
border:none;
border-radius:8px
}

button{
background:#4F8EF7;
color:white;
cursor:pointer
}

.fine-cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:25px;
}

.fine-card{
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.fine-icon{
font-size:28px;
margin-bottom:15px;
}

.fine-amount{
font-size:40px;
font-weight:700;
margin:10px 0;
}

.fine-title{
font-size:18px;
color:#64748b;
}

.paid{
border-left:8px solid #16a34a;
}

.pending{
border-left:8px solid #dc2626;
}

.paid .fine-amount{
color:#16a34a;
}

.pending .fine-amount{
color:#dc2626;
}

.table-box{
background:white;
padding:20px;
border-radius:15px
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

th{
background:#0f172a;
color:white;
padding:12px
}

td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

tr:hover{
background:#f1f5f9
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">CFFC System</div>

<div class="menu">
<a href="admin.php" class="menu-item"><span>🏠</span>Dashboard</a>
<a href="student.php" class="menu-item"><span>🎓</span>Students</a>
<a href="staff.php" class="menu-item"><span>👨‍🏫</span>Staff</a>
<a href="manager_list.php" class="menu-item"><span>🧑‍💼</span>Managers</a>
<a href="employee_list.php" class="menu-item"><span>👨‍💻</span>Employees</a>
<a href="add_subject.php" class="menu-item"><span>📘</span>Add Subject</a>
<a href="assign_subject.php" class="menu-item"><span>📚</span>Assign Subject</a>
<a href="attendance_fine.php" class="menu-item active"><span>💰</span>Attendance Fine</a>
<a href="attendance_rules.php" class="menu-item"><span>⚖️</span>Attendance Rules</a>
<a href="set_fee.php" class="menu-item"><span>💰</span>Set Fee</a>
<a href="student_status.php" class="menu-item">📊 Student Status</a>
<a href="logout.php" class="menu-item"><span>⏻</span>Logout</a>
</div>

</div>

<div class="main">

<h2 style="margin-bottom:20px;">Attendance Fine Report</h2>

<div class="fine-cards">

<div class="fine-card paid">
<div class="fine-icon">💰</div>
<div class="fine-amount">₹<?php echo $total_paid; ?></div>
<div class="fine-title">Total Collected Fines</div>
</div>

<div class="fine-card pending">
<div class="fine-icon">📌</div>
<div class="fine-amount">₹<?php echo $total_pending; ?></div>
<div class="fine-title">Pending Fines</div>
</div>

</div>

<div class="filter-box">

<form method="GET">

<select name="semester">
<option value="">Select Semester</option>
<option value="1">Sem 1</option>
<option value="2">Sem 2</option>
<option value="3">Sem 3</option>
<option value="4">Sem 4</option>
<option value="5">Sem 5</option>
<option value="6">Sem 6</option>
</select>

<button name="type" value="subject">Subject Wise</button>
<button name="type" value="overall">Overall</button>
<button name="type" value="paid">View Paid</button>

</form>

</div>

<div class="table-box">

<table>

<tr>
<th>Reg No</th>
<th>Name</th>

<?php if($type=="subject" || $type=="paid"){ ?>
<th>Subject</th>
<?php } ?>

<th>Semester</th>
<th>Attendance %</th>
<th>Fine</th>
</tr>

<?php

$found = false;

if($type!=""){

while($s=mysqli_fetch_assoc($students)){

$reg = $s['regno'];

if($type=="subject" || $type=="paid"){

$att_q = mysqli_query($con,"
SELECT subject,
SUM(total_classes) as total,
SUM(present_classes) as present,
semester
FROM sem_attendance
WHERE regno='$reg' ".($semester!="" ? "AND semester='$semester'" : "")."
GROUP BY subject,semester
");

while($att=mysqli_fetch_assoc($att_q)){

$total = $att['total'] ?? 0;
$present = $att['present'] ?? 0;

if($total == 0) continue;

$percent = ($present/$total)*100;

$fine_q = mysqli_query($con,"
SELECT fine_amount FROM fines
WHERE regno='$reg'
AND subject='".$att['subject']."'
".($semester!="" ? "AND semester='".$att['semester']."'" : "")."
AND status='$status'
");

$fdata = mysqli_fetch_assoc($fine_q);
$fine = $fdata['fine_amount'] ?? 0;

if($fine <= 0) continue;

$found = true;
?>

<tr>
<td><?php echo $reg; ?></td>
<td><?php echo $s['f_name']; ?></td>
<td><?php echo $att['subject']; ?></td>
<td><?php echo $att['semester']; ?></td>
<td><?php echo round($percent,2); ?>%</td>

<td style="color:<?php echo $status=='paid' ? 'green' : 'red'; ?>;font-weight:bold;">
₹<?php echo $fine; ?>
</td>

</tr>

<?php } }

elseif($type=="overall"){

$att_q = mysqli_query($con,"
SELECT 
semester,
SUM(total_classes) as total,
SUM(present_classes) as present
FROM sem_attendance
WHERE regno='$reg' ".($semester!="" ? "AND semester='$semester'" : "")."
GROUP BY semester
");

while($att=mysqli_fetch_assoc($att_q)){

$total = $att['total'] ?? 0;
$present = $att['present'] ?? 0;

if($total == 0) continue;

$percent = ($present/$total)*100;

$fine_q = mysqli_query($con,"
SELECT SUM(fine_amount) as fine FROM fines
WHERE regno='$reg'
AND semester='".$att['semester']."'
AND status='$status'
");

$fdata = mysqli_fetch_assoc($fine_q);
$fine = $fdata['fine'] ?? 0;

if($fine <= 0) continue;

$found = true;
?>

<tr>
<td><?php echo $reg; ?></td>
<td><?php echo $s['f_name']; ?></td>
<td><?php echo $att['semester']; ?></td>
<td><?php echo round($percent,2); ?>%</td>

<td style="color:<?php echo $status=='paid' ? 'green' : 'red'; ?>;font-weight:bold;">
₹<?php echo $fine; ?>
</td>

</tr>

<?php } } } }

if(!$found){
echo "<tr><td colspan='6'>No ".($status=='paid'?'paid':'unpaid')." fine records found</td></tr>";
}
?>

</table>

</div>

</div>

</body>
</html>