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

Staff Management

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
font-size:15px;
color:#64748b;
}

.add-btn{
padding:14px 24px;
border:none;
border-radius:14px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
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
min-width:950px;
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
vertical-align:top;
}

tr:hover{
background:#f8fafc;
}

.password{
font-family:monospace;
background:#f1f5f9;
padding:8px 12px;
border-radius:10px;
display:inline-block;
}

.subjects{
display:flex;
flex-wrap:wrap;
gap:10px;
}

.subject-tag{
background:#dbeafe;
color:#1d4ed8;
padding:8px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

.no-subject{
color:#94a3b8;
font-style:italic;
}

.action-buttons{
display:flex;
gap:12px;
}

.action-btn{
padding:10px 16px;
border-radius:12px;
text-decoration:none;
font-size:14px;
font-weight:600;
transition:0.3s;
}

.edit-btn{
background:#dbeafe;
color:#1d4ed8;
}

.delete-btn{
background:#fee2e2;
color:#dc2626;
}

.action-btn:hover{
transform:translateY(-2px);
}

.no-record{
text-align:center;
padding:30px;
font-weight:600;
color:#dc2626;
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

<a href="student.php" class="menu-item">
<span>🎓</span>
Students
</a>

<a href="staff.php" class="menu-item active">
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

Staff Management

</h1>

<p>

Manage staff accounts, subject assignments, and academic responsibilities.

</p>

</div>

<form method="POST" action="createstaff.php">

<button type="submit" class="add-btn">

+ Add Staff

</button>

</form>

</div>

<?php

$con = mysqli_connect("localhost","root","","college");

if(!$con){

die("Connection Failed: " . mysqli_connect_error());

}

$sql = "
SELECT s.name,s.staff_id,s.password,s.status,
GROUP_CONCAT(ss.subject_name SEPARATOR ', ') AS subjects
FROM staff s
LEFT JOIN staff_subjects ss
ON s.staff_id = ss.staff_id
GROUP BY s.staff_id
";

$rs = mysqli_query($con, $sql);

?>

<div class="table-container">

<table>

<tr>

<th>Status</th>

<th>Staff Name</th>

<th>Staff ID</th>

<th>Password</th>

<th>Assigned Subjects</th>

<th>Actions</th>

</tr>

<?php

if(mysqli_num_rows($rs) > 0){

while($row = mysqli_fetch_assoc($rs)){

?>

<tr>
    <td>
<?php if($row['status'] == 'active'){ ?>
    <span style="background:#fee2e2;color:#dc2626;padding:6px 12px;border-radius:20px;font-size:13px;">
        active
    </span>
<?php } else { ?>
    <span style="background:#dcfce7;color:#16a34a;padding:6px 12px;border-radius:20px;font-size:13px;">
        inactive
    </span>
<?php } ?>
</td>

<td>

<?php echo $row['name']; ?>

</td>

<td>

<?php echo $row['staff_id']; ?>

</td>

<td>

<span class="password">

<?php echo $row['password']; ?>

</span>

</td>

<td>

<?php

if($row['subjects']){

$subjects = explode(",", $row['subjects']);

echo "<div class='subjects'>";

foreach($subjects as $sub){

echo "<span class='subject-tag'>".$sub."</span>";

}

echo "</div>";

}else{

echo "<span class='no-subject'>No Subjects Assigned</span>";

}

?>

</td>

<td>

<div class="action-buttons">

<a
href="stf_u_view.php?staff_id=<?php echo $row['staff_id']; ?>"
class="action-btn edit-btn">

Edit

</a>

<a
href="stdelete.php?staff_id=<?php echo $row['staff_id']; ?>"
class="action-btn delete-btn">

Delete

</a>

</div>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="no-record">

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