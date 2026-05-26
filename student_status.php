<?php
session_start();
include "db.php";

if(!isset($_SESSION['name'])){
    header("Location: loginpage.html");
    exit();
}

if(isset($_POST['activate_all'])){
    mysqli_query($con,"UPDATE students SET status='active' WHERE status='inactive'");
    header("Location: student_status.php?filter=inactive");
    exit();
}

if(isset($_POST['deactivate_all'])){
    mysqli_query($con,"UPDATE students SET status='inactive' WHERE status='active'");
    header("Location: student_status.php?filter=active");
    exit();
}

$filter = $_GET['filter'] ?? 'all';

$where = "";

if($filter == "active"){
    $where = "WHERE status='active'";
}
elseif($filter == "inactive"){
    $where = "WHERE status='inactive'";
}
elseif($filter == "completed"){
    $where = "WHERE status='completed'";
}
else{
    $where = "WHERE status IN ('active','inactive')";
}

$q = mysqli_query($con,"
SELECT * FROM students 
$where
ORDER BY 
CASE 
    WHEN year='1st year' THEN 1
    WHEN year='2nd year' THEN 2
    WHEN year='3rd year' THEN 3
END,
regno ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Status</title>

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
margin-left:250px;width:calc(100% - 250px);padding:35px;
}

.topbar{
display:flex;justify-content:space-between;align-items:center;
margin-bottom:20px;
}

.view-btn{
background:#2563eb;color:white;padding:8px 16px;
border-radius:10px;text-decoration:none;font-size:14px;
margin-right:5px;border:none;cursor:pointer;
}

.view-btn:hover{background:#1d4ed8;}

.green{background:#16a34a;}
.red{background:#dc2626;}

.table-container{
background:white;padding:25px;border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

table{width:100%;border-collapse:collapse;}

th{background:#f8fafc;padding:15px;text-align:left;}
td{padding:15px;border-top:1px solid #e2e8f0;}

.status{
padding:5px 12px;border-radius:20px;font-size:13px;font-weight:600;
}

.active{background:#dcfce7;color:#16a34a;}
.inactive{background:#fee2e2;color:#dc2626;}
.completed{background:#e2e8f0;color:#475569;}
</style>
</head>

<body>

<div class="sidebar">
<div class="logo">CFFC System</div>
<div class="menu">
<a href="admin.php" class="menu-item "><span>🏠</span>Dashboard</a>
<a href="student.php" class="menu-item"><span>🎓</span>Students</a>
<a href="staff.php" class="menu-item"><span>👨‍🏫</span>Staff</a>
<a href="manager_list.php" class="menu-item"><span>🧑‍💼</span>Managers</a>
<a href="employee_list.php" class="menu-item"><span>👨‍💻</span>Employees</a>
<a href="add_subject.php" class="menu-item"><span>📘</span>Add Subject</a>
<a href="assign_subject.php" class="menu-item"><span>📚</span>Assign Subject</a>
<a href="attendance_fine.php" class="menu-item"><span>💰</span>Attendance Fine</a>
<a href="attendance_rules.php" class="menu-item"><span>⚖️</span>Attendance Rules</a>
<a href="set_fee.php" class="menu-item"><span>💰</span>Set Fee</a>
<a href="student_status.php" class="menu-item active">📊 Student Status</a>
<a href="logout.php" class="menu-item"><span>⏻</span>Logout</a>
</div>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
<h2>Student Status Management</h2>
</div>
<div style="margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">

    <div>
        <a href="student_status.php?filter=inactive" class="view-btn">Inactive</a>
        <a href="student_status.php?filter=active" class="view-btn">Active</a>
        <a href="student_status.php?filter=completed" class="view-btn">Completed</a>
        <a href="student_status.php?filter=all" class="view-btn">All</a>
    </div>

    <div>
        <form method="POST" style="display:inline;"
        onsubmit="return confirm('Activate all inactive students?');">
            <button name="activate_all" class="view-btn green">
                Activate All
            </button>
        </form>

        <form method="POST" style="display:inline;"
        onsubmit="return confirm('Deactivate all active students?');">
            <button name="deactivate_all" class="view-btn red">
                Deactivate All
            </button>
        </form>
    </div>

</div>

<div class="table-container">
<table>

<tr>
<th>Status</th>
<th>Name</th>
<th>Register No</th>
<th>Year</th>
<th>Fee</th>
<th>Paid</th>
<th>Balance</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>
<tr>

<td>
<span class="status <?php echo $row['status']; ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td><?php echo $row['f_name']; ?></td>
<td><?php echo $row['regno']; ?></td>
<td><?php echo $row['year']; ?></td>
<td>₹<?php echo $row['fee']; ?></td>
<td style="color:green;">₹<?php echo $row['paid']; ?></td>
<td style="color:red;">₹<?php echo $row['balance']; ?></td>

</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>