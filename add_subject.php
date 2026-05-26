<?php
include "db.php";

session_start();

if(!isset($_SESSION['name'])){
    header("Location: loginpage.html");
    exit();
}



if(isset($_POST['add'])){
    $subject=trim($_POST['subject']);
    $sem=$_POST['semester'];
    if($subject=="" or $sem==" "){
        echo "<script>alert('Enter subject name and semester');</script>";
    }else{
        mysqli_query($con,"INSERT INTO subjects(subject_name,semester) VALUES('$subject','$sem')");
        echo "<script>alert('Subject Added'); window.location='add_subject.php';</script>";
    }
}

if(isset($_GET['delete'])){
    $sub=$_GET['delete'];
    mysqli_query($con,"DELETE FROM subjects WHERE subject_name='$sub'");
    echo "<script>alert('Subject Deleted'); window.location='add_subject.php';</script>";
}

$subjects=mysqli_query($con,"SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Subject</title>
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
padding:40px;
}
.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
margin-bottom:25px;
}
h2{
margin-bottom:15px;
}
input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:8px;
}
button{
padding:10px 15px;
background:#4F8EF7;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
}
button:hover{
opacity:0.9;
}
table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:10px;
overflow:hidden;
}
th{background:#0f172a;color:white;padding:12px;text-align:left;}
td{padding:12px;border-bottom:1px solid #ddd;}
tr:hover{
background:#f5f5f5;
}
.delete-btn{
background:#ef4444;
padding:6px 12px;
border-radius:6px;
color:white;
text-decoration:none;
}
.delete-btn:hover{
background:#dc2626;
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
<a href="add_subject.php" class="menu-item active"><span>📘</span>Add Subject</a>
<a href="assign_subject.php" class="menu-item"><span>📚</span>Assign Subject</a>
<a href="attendance_fine.php" class="menu-item"><span>💰</span>Attendance Fine</a>
<a href="attendance_rules.php" class="menu-item"><span>⚖️</span>Attendance Rules</a>
<a href="set_fee.php" class="menu-item "><span>💰</span>Set Fee</a>
<a href="student_status.php" class="menu-item ">📊 Student Status</a>
<a href="logout.php" class="menu-item"><span>⏻</span>Logout</a>
</div>
</div>

<div class="main">
<div class="card">
<h2>Add Subject</h2>
<form method="POST">
<input type="text" name="subject" placeholder="Enter Subject Name">
<input type="number" name="semester" placeholder="Enter Semester">

<button type="submit" name="add">Add Subject</button>
</form>
</div>

<div class="card">
<h2>Existing Subjects</h2>
<table>
<tr>
<th>Subject Name</th><th>Semester</th><th>Action</th>
</tr>
<?php while($row=mysqli_fetch_assoc($subjects)){ ?>
<tr>
<td><?php echo $row['subject_name']; ?></td>
<td><?php echo $row['semester']; ?></td>

<td>
<a href="add_subject.php?delete=<?php echo $row['subject_name']; ?>" class="delete-btn" onclick="return confirm('Delete this subject?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</div>

</body>
</html>