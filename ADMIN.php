<?php
session_start();
include "db.php";

if(!isset($_SESSION['name'])){
    header("Location: loginpage.html");
    exit();
}

$admin_name=$_SESSION['name'];

if(!$con){
    die("Connection failed: ".mysqli_connect_error());
}

$s=mysqli_query($con,"SELECT COUNT(*) as total FROM students");
$sd=mysqli_fetch_assoc($s);
$total_students=$sd['total'];

$st=mysqli_query($con,"SELECT COUNT(*) as total FROM staff");
$std=mysqli_fetch_assoc($st);
$total_staff=$std['total'];

$m=mysqli_query($con,"SELECT COUNT(*) as total FROM manager");
$md=mysqli_fetch_assoc($m);
$total_manager=$md['total'];

$e=mysqli_query($con,"SELECT COUNT(*) as total FROM employee");
$ed=mysqli_fetch_assoc($e);
$total_employee=$ed['total'];

$f=mysqli_query($con,"SELECT SUM(paid) as total FROM students where status='active'");
$fd=mysqli_fetch_assoc($f);
$total_fees=$fd['total'] ?? 0;

$p=mysqli_query($con,"SELECT SUM(balance) as total FROM students where status='active'");
$pd=mysqli_fetch_assoc($p);
$total_pending=$pd['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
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
color:white;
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
font-size:15px;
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
min-height:100vh;
padding:35px;
}
.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}
.topbar h1{
font-size:34px;
font-weight:700;
}
.topbar p{
color:#475569;
font-size:15px;
}
.cards{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-bottom:35px;
}
.card{
background:white;
padding:28px;
border-radius:22px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
transition:0.3s;
border:1px solid #e2e8f0;
}
.card:hover{
transform:translateY(-4px);
}
.card .icon{
font-size:28px;
margin-bottom:18px;
}
.card h2{
font-size:32px;
margin-bottom:8px;
color:#0f172a;
}
.card p{
color:#64748b;
font-size:15px;
}
.table-section{
background:white;
padding:30px;
border-radius:24px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
border:1px solid #e2e8f0;
}
.section-head{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}
.section-head h2{
font-size:24px;
}
.badge{
background:#dbeafe;
color:#2563eb;
padding:8px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}
.table-box{
overflow-x:auto;
}
table{
width:100%;
border-collapse:collapse;
}
th{background:#f8fafc;padding:18px;text-align:left;font-size:14px;color:#475569;}
td{padding:18px;border-top:1px solid #e2e8f0;font-size:15px;}
tr:hover{
background:#f8fafc;
}
.amount{
font-weight:700;
color:#16a34a;
}
.date{
color:#64748b;
}
@media(max-width:1100px){
.cards{
grid-template-columns:repeat(2,1fr);
}
}
@media(max-width:700px){
.cards{
grid-template-columns:1fr;
}
.topbar{
flex-direction:column;
align-items:flex-start;
gap:10px;
}
}
.view-btn{
    background:#2563eb;
    color:white;
    padding:8px 16px;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    margin-left:10px;
}
.view-btn:hover{
    background:#1d4ed8;
}
</style>
</head>
<body>

<div class="sidebar">
<div class="logo">CFFC System</div>
<div class="menu">
<a href="admin.php" class="menu-item active"><span>🏠</span>Dashboard</a>
<a href="student.php" class="menu-item"><span>🎓</span>Students</a>
<a href="staff.php" class="menu-item"><span>👨‍🏫</span>Staff</a>
<a href="manager_list.php" class="menu-item"><span>🧑‍💼</span>Managers</a>
<a href="employee_list.php" class="menu-item"><span>👨‍💻</span>Employees</a>
<a href="add_subject.php" class="menu-item"><span>📘</span>Add Subject</a>
<a href="assign_subject.php" class="menu-item"><span>📚</span>Assign Subject</a>
<a href="attendance_fine.php" class="menu-item"><span>💰</span>Attendance Fine</a>
<a href="attendance_rules.php" class="menu-item"><span>⚖️</span>Attendance Rules</a>
<a href="set_fee.php" class="menu-item"><span>💰</span>Set Fee</a>
<a href="student_status.php" class="menu-item ">📊 Student Status</a>
<a href="promote_students.php" class="menu-item"><span>📈</span>Promote Students</a>
<a href="logout.php" class="menu-item"><span>⏻</span>Logout</a>
</div>
</div>

<div class="main">
<div class="topbar">
<div>
<h1>Admin Dashboard</h1>
<p>Monitor students, staff and fee collections</p>
</div>
<div class="badge">Welcome 👤 <?php echo $admin_name; ?></div>
</div>

<div class="cards">
<div class="card"><div class="icon">🎓</div><h2><?php echo $total_students; ?></h2><p>Total Students</p></div>
<div class="card"><div class="icon">👨‍🏫</div><h2><?php echo $total_staff; ?></h2><p>Total Staff</p></div>
<div class="card"><div class="icon">🧑‍💼</div><h2><?php echo $total_manager; ?></h2><p>Total Managers</p></div>
<div class="card"><div class="icon">👨‍💻</div><h2><?php echo $total_employee; ?></h2><p>Total Employees</p></div>
<div class="card"><div class="icon">💰</div><h2>₹<?php echo $total_fees; ?></h2><p>Fees Collected</p></div>
<div class="card"><div class="icon">📌</div><h2>₹<?php echo $total_pending; ?></h2><p>Pending Fees</p></div>
</div>

<div class="table-section">
<div class="section-head">

<div class="section-head">
    <h2>Recent Transactions</h2>
    <div>
        <?php if(isset($_GET['view']) && $_GET['view']=="all"){ ?>
            <a href="admin.php" class="view-btn">Show Less</a>
        <?php } else { ?>
            <a href="admin.php?view=all" class="view-btn">View All</a>
        <?php } ?>
    </div>
</div>

<div class="badge">Last 10 Payments</div>
</div>

<div class="table-box">
<table>
<tr>
<th>ID</th>
<th>Student</th>
<th>Year</th>
<th>Register No</th>
<th>Amount</th>
<th>Date</th>
<th>Mode</th>
</tr>

<?php
$limit = "";

if(isset($_GET['view']) && $_GET['view'] == "all"){
    $limit = ""; 
} else {
    $limit = "LIMIT 10"; 
}

$t = mysqli_query($con,"
SELECT * FROM transactions 
ORDER BY transaction_date DESC $limit
");while($row=mysqli_fetch_assoc($t)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['year']; ?></td>
<td><?php echo $row['regno']; ?></td>
<td class="amount">₹<?php echo $row['amount']; ?></td>
<td class="date"><?php echo $row['transaction_date']; ?></td>
<td><?php echo $row['type']; ?></td>
</tr>
<?php } ?>

</table>
</div>
</div>
</div>

</body>
</html>