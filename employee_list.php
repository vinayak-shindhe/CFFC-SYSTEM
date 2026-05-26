<?php

session_start();
include "db.php";

if(!isset($_SESSION['name'])){
header("Location: loginpage.html");
exit();
}

if(isset($_POST['add'])){

$name=$_POST['name'];
$username=$_POST['username'];
$password=$_POST['password'];

mysqli_query($con,"
INSERT INTO employee(name,username,password)
VALUES('$name','$username','$password')
");

header("Location: employee_list.php");
exit();
}

if(isset($_POST['update'])){

$id=$_POST['id'];
$name=$_POST['name'];
$username=$_POST['username'];
$password=$_POST['password'];

mysqli_query($con,"
UPDATE employee
SET
name='$name',
username='$username',
password='$password'
WHERE username='$id'
");

header("Location: employee_list.php");
exit();
}

if(isset($_GET['delete'])){

$id=$_GET['delete'];

mysqli_query($con,"
DELETE FROM employee
WHERE username='$id'
");

header("Location: employee_list.php");
exit();
}

$edit=null;

if(isset($_GET['edit'])){

$id=$_GET['edit'];

$q=mysqli_query($con,"
SELECT * FROM employee
WHERE username='$id'
");

$edit=mysqli_fetch_assoc($q);
}

$data=mysqli_query($con,"SELECT * FROM employee");

?>

<!DOCTYPE html>
<html>
<head>

<title>Employees</title>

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
padding:35px;
}

.container{
background:white;
padding:30px;
border-radius:24px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

h2{
margin-bottom:20px;
}

input{
width:100%;
padding:14px;
margin-top:12px;
border:1px solid #cbd5e1;
border-radius:10px;
font-size:15px;
}

button{
padding:14px 20px;
margin-top:15px;
border:none;
background:#2563eb;
color:white;
border-radius:10px;
cursor:pointer;
font-size:15px;
}

table{
width:100%;
margin-top:30px;
border-collapse:collapse;
}

th{
background:#f8fafc;
padding:16px;
text-align:left;
}

td{
padding:16px;
border-top:1px solid #e2e8f0;
}

tr:hover{
background:#f8fafc;
}

.action-btn{
text-decoration:none;
margin-right:10px;
font-weight:600;
}

.edit{
color:#2563eb;
}

.delete{
color:red;
}

</style>

<script>
function validate(){

    var f = document.check;

    var name = f.name.value.trim();
    var username = f.username.value.trim().toUpperCase();
    f.username.value = username;

    var password = f.password.value.trim();

    if(name == ""){
        alert("Enter Employee Name");
        f.name.focus();
        return false;
    }

    if(!/^[A-Za-z\s]+$/.test(name)){
        alert("Name must contain only alphabets");
        f.name.focus();
        return false;
    }

    if(name.length < 3 || name.length > 25){
        alert("Name must be 3 to 25 characters");
        f.name.focus();
        return false;
    }

    if(username == ""){
        alert("Enter Username");
        f.username.focus();
        return false;
    }

    if(!/^[A-Z0-9]+$/.test(username)){
        alert("Username must contain only uppercase letters and numbers");
        f.username.focus();
        return false;
    }

    if(username.length > 10){
        alert("Username must be less than 10 characters");
        f.username.focus();
        return false;
    }

    if(password == ""){
        alert("Enter Password");
        f.password.focus();
        return false;
    }

    if(password.length < 4){
        alert("Password must be at least 4 characters");
        f.password.focus();
        return false;
    }

    return true;
}
</script>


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

<a href="staff.php" class="menu-item">
<span>👨‍🏫</span>
Staff
</a>

<a href="manager_list.php" class="menu-item">
<span>🧑‍💼</span>
Managers
</a>

<a href="employee_list.php" class="menu-item active">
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

<div class="container">

<h2>Employees</h2>

<form method="POST" name="check" onsubmit="return validate();" novalidate>
<input
type="hidden"
name="id"
value="<?php echo $edit['username'] ?? ''; ?>"
>

<input
type="text"
name="name"
placeholder="Employee Name"
required
value="<?php echo $edit['name'] ?? ''; ?>"
>

<input
type="text"
name="username"
placeholder="Username"
required
value="<?php echo $edit['username'] ?? ''; ?>"
>

<input
type="text"
name="password"
placeholder="Password"
required
value="<?php echo $edit['password'] ?? ''; ?>"
>

<?php if($edit){ ?>

<button name="update">
Update Employee
</button>

<?php } else { ?>

<button name="add">
Add Employee
</button>

<?php } ?>

</form>

<table>

<tr>
<th>Name</th>
<th>Username</th>
<th>Password</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['password']; ?></td>

<td>

<a class="action-btn edit" href="employee_list.php?edit=<?php echo $row['username']; ?>">
Edit
</a>

<a class="action-btn delete" href="employee_list.php?delete=<?php echo $row['username']; ?>" onclick="return confirm('Delete this employee?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>