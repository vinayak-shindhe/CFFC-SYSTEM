<?php

session_start();
include "db.php";

if(!isset($_SESSION['name'])){
    header("Location: loginpage.html");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>

Student Management

</title>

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
flex-wrap:wrap;
gap:20px;
}

.page-title h1{
font-size:34px;
margin-bottom:8px;
}

.page-title p{
color:#64748b;
font-size:15px;
}

.add-btn{
padding:14px 24px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
border:none;
border-radius:14px;
color:white;
font-size:15px;
font-weight:600;
cursor:pointer;
transition:0.3s;
box-shadow:0 10px 20px rgba(79,142,247,0.25);
}

.add-btn:hover{
transform:translateY(-2px);
}

.table-container{
background:white;
padding:25px;
border-radius:24px;
box-shadow:0 10px 30px rgba(0,0,0,0.05);
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
min-width:900px;
}

th{
text-align:left;
padding:18px;
font-size:14px;
background:#f8fafc;
color:#475569;
border-bottom:1px solid #e2e8f0;
}

td{
padding:18px;
border-bottom:1px solid #eef2f7;
font-size:15px;
}

tr:hover{
background:#f8fafc;
}

.status{
padding:8px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
display:inline-block;
}

.active-status{
background:#dcfce7;
color:#166534;
}

.inactive-status{
background:#fee2e2;
color:#991b1b;
}

.paid{
color:#16a34a;
font-weight:600;
}

.pending{
color:#dc2626;
font-weight:600;
}

.actions{
display:flex;
gap:12px;
}

.action-btn{
width:42px;
height:42px;
border-radius:12px;
display:flex;
align-items:center;
justify-content:center;
background:#f1f5f9;
transition:0.3s;
}

.action-btn:hover{
transform:scale(1.05);
background:#e2e8f0;
}

.action-btn img{
width:22px;
height:22px;
}

.no-record{
text-align:center;
padding:30px;
color:#dc2626;
font-weight:600;
}

@media(max-width:900px){
.sidebar{
width:220px;
}
.main{
margin-left:220px;
width:calc(100% - 220px);
}
}

@media(max-width:768px){
.topbar{
flex-direction:column;
align-items:flex-start;
}
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
CFFC System
</div>

<div class="menu">

<a href="admin.php" class="menu-item">
<span>🏠</span>
Dashboard
</a>

<a href="student.php" class="menu-item active">
<span>🎓</span>
Students
</a>

<a href="staff.php" class="menu-item">
<span>👨‍🏫</span>
Staff
</a>

<a href="manager_list.php" class="menu-item">
<span>🧑‍💼</span>
Managers
</a>

<a href="employee_list.php" class="menu-item ">
<span>👨‍💻</span>
Employees
</a>

<a href="add_subject.php" class="menu-item">
<span>📘</span>
Add Subject
</a>

<a href="assign_subject.php" class="menu-item">
<span>📚</span>
Assign Subject
</a>

<a href="attendance_fine.php" class="menu-item">
<span>💰</span>
Attendance Fine
</a>

<a href="attendance_rules.php" class="menu-item">
<span>⚖️</span>
Attendance Rules
</a>

<a href="set_fee.php" class="menu-item "><span>💰</span>Set Fee</a>

<a href="student_status.php" class="menu-item ">📊 Student Status</a>


<a href="logout.php" class="menu-item">
<span>⏻</span>
Logout
</a>

</div>

</div>

<div class="main">

<div class="topbar">

<div class="page-title">

<h1>

Student Management

</h1>

<p>

Manage student records, fee status, and account information.

</p>

</div>

<form method="POST" action="createstudent.php">

<button type="submit" class="add-btn">

+ Add Student

</button>

</form>

</div>

<?php

$con = mysqli_connect("localhost","root","","college");

$sql = "SELECT * FROM students WHERE status != 'completed' ORDER BY FIELD(year, '1st year','2nd year','3rd year'),
regno ASC";


$rs = mysqli_query($con, $sql);

?>

<div class="table-container">

<table>

<tr>

<th>Status</th>

<th> Year </th>

<th>Student Name</th>

<th>Register No</th>

<th>Total Fee</th>

<th>Paid</th>

<th>Pending</th>

<th>Actions</th>

</tr>

<?php

if(mysqli_num_rows($rs) > 0){

while($row = mysqli_fetch_array($rs)) {

?>

<tr>

<td>

<?php

if($row['status'] == "Active"){

echo "<span class='status active-status'>Active</span>";

}else{

echo "<span class='status inactive-status'>".$row['status']."</span>";

}

?>

</td>

<td>

<?php echo $row['year']; ?>

</td>

<td>

<?php echo $row['f_name']; ?>

</td>

<td>

<?php echo $row['regno']; ?>

</td>

<td>

₹<?php echo $row['fee']; ?>

</td>

<td class="paid">

₹<?php echo $row['paid']; ?>

</td>

<td class="pending">

₹<?php echo $row['balance']; ?>

</td>

<td>

<div class="actions">

<a
href="u_view.php?regno=<?php echo $row['regno']; ?>"
class="action-btn">

<img src="ed.png">

</a>

<a
href="d_view.php?regno=<?php echo $row['regno']; ?>"
class="action-btn">

<img src="d1.png">

</a>

</div>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="7" class="no-record">

No Records Found

</td>

</tr>

<?php

}

?>

</table>

</div>

</div>

</body>

</html>