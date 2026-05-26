<?php
session_start();
include "db.php";

if(isset($_POST['save'])){
    $min=$_POST['min'];
    $max=$_POST['max'];
    $fine=$_POST['fine'];

    mysqli_query($con,"
    INSERT INTO attendance_fine_rules
    (min_percentage,max_percentage,fine_amount)
    VALUES
    ('$min','$max','$fine')
    ");

    echo "<script>alert('Rule Added'); window.location='attendance_rules.php';</script>";
}

if(isset($_GET['delete'])){
    $id=$_GET['delete'];

    mysqli_query($con,"
    DELETE FROM attendance_fine_rules
    WHERE id='$id'
    ");

    echo "<script>alert('Rule Deleted'); window.location='attendance_rules.php';</script>";
}

$rules=mysqli_query($con,"
SELECT * FROM attendance_fine_rules
ORDER BY min_percentage DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Fine Rules</title>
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
padding:35px;
border-radius:24px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
.top{
margin-bottom:30px;
}
.top h1{
font-size:32px;
font-weight:700;
color:#0f172a;
margin-bottom:8px;
}
.top p{
color:#64748b;
font-size:15px;
}
.form-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:18px;
margin-top:25px;
}
.input-group{
display:flex;
flex-direction:column;
}
.input-group label{
margin-bottom:8px;
font-size:14px;
font-weight:600;
color:#334155;
}
.input-group input{
padding:15px;
border:1px solid #cbd5e1;
border-radius:14px;
background:#f8fafc;
font-size:15px;
transition:0.3s;
}
.input-group input:focus{
outline:none;
border-color:#4F8EF7;
background:white;
}
.button-box{
margin-top:25px;
}
button{
padding:15px 30px;
border:none;
border-radius:14px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-size:15px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}
button:hover{
transform:translateY(-2px);
}
.table-box{
margin-top:35px;
overflow:hidden;
border-radius:18px;
border:1px solid #e2e8f0;
}
table{
width:100%;
border-collapse:collapse;
background:white;
}
th{background:#f1f5f9;padding:18px;text-align:left;font-size:14px;color:#475569;}
td{padding:18px;border-top:1px solid #e2e8f0;font-size:15px;}
tr:hover{
background:#f8fafc;
}
.rule-badge{
background:#dbeafe;
color:#1d4ed8;
padding:8px 14px;
border-radius:30px;
font-size:13px;
font-weight:600;
display:inline-block;
}
.fine{
font-weight:700;
color:#dc2626;
}
.delete-btn{
background:#ef4444;
color:white;
padding:10px 16px;
border-radius:10px;
text-decoration:none;
font-size:14px;
font-weight:600;
transition:0.3s;
display:inline-block;
}
.delete-btn:hover{
background:#dc2626;
}
@media(max-width:900px){
.form-grid{
grid-template-columns:1fr;
}
.main{
padding:20px;
}
}
</style>
</head>

<script>
function validate()
{
    let mn = document.check.min.value.trim();
    let mx = document.check.max.value.trim();
    let fn = document.check.fine.value.trim();

    if (mn == "") {
        alert("Enter minimum % of attendance");
        document.check.min.focus();
        return false;
    }

    if (mx == "") {
        alert("Enter maximum % of attendance");
        document.check.max.focus();
        return false;
    }

    if (fn == "") {
        alert("Enter Fine Amount");
        document.check.fine.focus();
        return false;
    }

    if (parseInt(mn) >= parseInt(mx)) {
        alert("Minimum % must be less than Maximum %");
        return false;
    }
     if (parseInt(mn)= parseInt(mx)) {
        alert("Minimum % and  Maximum % not be Equal");
        return false;
    }


    return true;
}
</script>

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
<a href="attendance_rules.php" class="menu-item active"><span>⚖️</span>Attendance Rules</a>
<a href="set_fee.php" class="menu-item "><span>💰</span>Set Fee</a>
<a href="student_status.php" class="menu-item ">📊 Student Status</a>
<a href="logout.php" class="menu-item"><span>⏻</span>Logout</a>
</div>
</div>

<div class="main">
<div class="container">
<div class="top">
<h1>Attendance Fine Rules</h1>
<p>Configure attendance percentage ranges and automatic fine amounts</p>
</div>

<form method="POST" name="check" onsubmit="return validate();">

<div class="form-grid">
<div class="input-group">
<label>Minimum Percentage</label>
<input type="number" name="min" placeholder="Enter minimum %"  min="0" max="99">
</div>

<div class="input-group">
<label>Maximum Percentage</label>
<input type="number" name="max" placeholder="Enter maximum %" min="0" max="100">
</div>

<div class="input-group">
<label>Fine Amount</label>
<input type="number" name="fine" placeholder="Enter fine amount"  min="0">
</div>
</div>

<div class="button-box">
<button type="submit" name="save">Add Rule</button>
</div>
</form>

<div class="table-box">
<table>
<tr>
<th>Attendance Range</th><th>Fine Amount</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($rules)){ ?>
<tr>
<td><span class="rule-badge"><?php echo $row['min_percentage']; ?>% - <?php echo $row['max_percentage']; ?>%</span></td>
<td class="fine">₹<?php echo $row['fine_amount']; ?></td>
<td>
<a href="attendance_rules.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete Rule?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</div>
</div>

</body>
</html>