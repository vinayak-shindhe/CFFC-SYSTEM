<?php
session_start();
include "db.php";

if(!isset($_SESSION['name'])){
    header("Location: loginpage.html");
    exit();
}

if(isset($_GET['delete'])){
    $staff_id = mysqli_real_escape_string($con, $_GET['staff_id']);
    $subject  = mysqli_real_escape_string($con, $_GET['subject']);

    mysqli_query($con,"
        DELETE FROM staff_subjects 
        WHERE staff_id='$staff_id' AND subject_name='$subject'
    ");

    echo "<script>alert('Assignment Deleted'); window.location='assign_subject.php';</script>";
}

if(isset($_POST['assign'])){
    $staff_id = mysqli_real_escape_string($con, $_POST['staff_id']);
    $subject  = mysqli_real_escape_string($con, $_POST['subject']);

    $check = mysqli_query($con,"
        SELECT * FROM staff_subjects 
        WHERE staff_id='$staff_id' AND subject_name='$subject'
    ");

    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Subject already assigned'); window.location='assign_subject.php';</script>";
    } else {
        $insert = mysqli_query($con,"
            INSERT INTO staff_subjects (staff_id, subject_name) 
            VALUES ('$staff_id','$subject')
        ");

        if($insert){
            echo "<script>alert('Subject Assigned Successfully'); window.location='assign_subject.php';</script>";
        } else {
            echo "<script>alert('Error assigning subject');</script>";
        }
    }
}

$staffs = mysqli_query($con,"SELECT * FROM staff");
$subjects = mysqli_query($con,"SELECT * FROM subjects");

$assigned = mysqli_query($con,"
    SELECT staff_subjects.subject_name, staff.name, staff.staff_id 
    FROM staff_subjects 
    JOIN staff ON staff_subjects.staff_id = staff.staff_id 
    ORDER BY staff.name ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Subject</title>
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
.container{
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
.title{
font-size:28px;
font-weight:700;
margin-bottom:10px;
color:#0f172a;
}
.subtitle{
color:#64748b;
margin-bottom:30px;
}
.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}
.field{
display:flex;
flex-direction:column;
}
label{
margin-bottom:10px;
font-weight:600;
color:#334155;
}
select{
padding:15px;
border:1px solid #cbd5e1;
border-radius:12px;
font-size:15px;
background:#f8fafc;
}
button{
margin-top:25px;
padding:15px;
width:100%;
border:none;
border-radius:12px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-size:16px;
font-weight:600;
cursor:pointer;
}
.table-title{
margin-top:40px;
font-size:24px;
margin-bottom:20px;
color:#0f172a;
}
table{
width:100%;
border-collapse:collapse;
}
th,td{
padding:16px;
border-bottom:1px solid #e2e8f0;
}
.subject-tag{
background:#dbeafe;
color:#1d4ed8;
padding:8px 14px;
border-radius:30px;
}
.delete-btn{
background:#ef4444;
padding:10px 16px;
border-radius:10px;
color:white;
text-decoration:none;
}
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
<a href="assign_subject.php" class="menu-item  active"><span>📚</span>Assign Subject</a>
<a href="attendance_fine.php" class="menu-item"><span>💰</span>Attendance Fine</a>
<a href="attendance_rules.php" class="menu-item"><span>⚖️</span>Attendance Rules</a>
<a href="set_fee.php" class="menu-item"><span>💰</span>Set Fee</a>
<a href="student_status.php" class="menu-item ">📊 Student Status</a>
<a href="logout.php" class="menu-item"><span>⏻</span>Logout</a>
</div>
</div>

<div class="main">
<div class="container">

<div class="title">Assign Subject To Staff</div>

<form method="POST">
<div class="form-grid">

<div class="field">
<label>Select Staff</label>
<select name="staff_id" required>
<option value="">Select Staff</option>
<?php while($staff=mysqli_fetch_assoc($staffs)){ ?>
<option value="<?php echo $staff['staff_id']; ?>"><?php echo $staff['name']; ?></option>
<?php } ?>
</select>
</div>

<div class="field">
<label>Select Subject</label>
<select name="subject" required>
<option value="">Select Subject</option>
<?php while($sub=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?php echo $sub['subject_name']; ?>"><?php echo $sub['subject_name']; ?></option>
<?php } ?>
</select>
</div>

</div>

<button type="submit" name="assign">Assign Subject</button>
</form>

<div class="table-title">Assigned Subjects</div>

<table>
<tr>
<th>Staff</th><th>Subject</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($assigned)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><span class="subject-tag"><?php echo $row['subject_name']; ?></span></td>
<td>
<a href="assign_subject.php?staff_id=<?php echo $row['staff_id']; ?>&subject=<?php echo $row['subject_name']; ?>&delete=1" class="delete-btn">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>