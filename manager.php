<?php

session_start();
include "db.php";

if(!isset($_SESSION['manager'])){
header("Location: Loginpage.html");
exit();
}

$search=$_GET['regno'] ?? "";


$sql = "SELECT * FROM students ORDER BY 
FIELD(year, '1st year','2nd year','3rd year'),
regno ASC;";

$rs=mysqli_query($con,$sql);

$total_students=mysqli_fetch_assoc(mysqli_query($con,"
SELECT COUNT(*) as total FROM students
"))['total'];

$total_paid=mysqli_fetch_assoc(mysqli_query($con,"
SELECT SUM(paid) as total FROM students
"))['total'] ?? 0;

$total_pending=mysqli_fetch_assoc(mysqli_query($con,"
SELECT SUM(balance) as total FROM students
"))['total'] ?? 0;

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manager Dashboard</title>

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
color:#0f172a;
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
}

.logo{
font-size:24px;
font-weight:700;
color:white;
margin-bottom:40px;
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

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.topbar h1{
font-size:32px;
}

.topbar p{
color:#475569;
}

.cards{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

.card h2{
font-size:30px;
margin-bottom:10px;
}

.card p{
color:#64748b;
}

.search-box{
background:white;
padding:20px;
border-radius:20px;
margin-bottom:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
display:flex;
gap:15px;
align-items:center;
}

.search-box input{
flex:1;
padding:14px;
border:1px solid #cbd5e1;
border-radius:12px;
font-size:15px;
}

.search-box input:focus{
outline:none;
border-color:#4F8EF7;
}

.search-box button{
padding:14px 25px;
border:none;
border-radius:12px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
cursor:pointer;
font-weight:600;
}

.table-box{
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#f8fafc;
padding:16px;
text-align:left;
color:#475569;
}

td{
padding:16px;
border-top:1px solid #e2e8f0;
}

tr:hover{
background:#f8fafc;
}

.status{
padding:6px 12px;
border-radius:30px;
font-size:13px;
font-weight:600;
}

.active-status{
background:#dcfce7;
color:#15803d;
}

.inactive-status{
background:#fee2e2;
color:#dc2626;
}

.action-btn{
padding:10px 16px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:10px;
font-size:14px;
}

@media(max-width:1000px){

.cards{
grid-template-columns:1fr;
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

<a href="manager.php" class="menu-item active">
<span>🏠</span>
Dashboard
</a>

<a href="manager_add_student.php" class="menu-item">
<span>🎓</span>
Add Student
</a>

<a href="manager_collect_fee.php" class="menu-item">
<span>💰</span>
Collect Fee
</a>

<a href="logout.php" class="menu-item">
<span>⏻</span>
Logout
</a>

</div>

</div>

<div class="main">

<div class="topbar">

<div>
<h1>Manager Dashboard</h1>
<p>Manage students and collect fees</p>
</div>

<div>
Welcome,
<b>
<?php echo $_SESSION['manager_name']; ?>
</b>
</div>

</div>

<div class="cards">

<div class="card">
<h2><?php echo $total_students; ?></h2>
<p>Total Students</p>
</div>

<div class="card">
<h2>₹<?php echo $total_paid; ?></h2>
<p>Total Fees Collected</p>
</div>

<div class="card">
<h2>₹<?php echo $total_pending; ?></h2>
<p>Pending Fees</p>
</div>

</div>


<div class="table-box">

<table>

<tr>

<th>Status</th>

<th>Year</th>

<th>Student Name</th>

<th>Register No</th>

<th>Total Fee</th>

<th>Paid</th>

<th>Balance</th>

<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($rs)){

?>

<tr>

<td>

<span class="status <?php echo $row['status']=="active" ? "active-status" : "inactive-status"; ?>">

<?php echo ucfirst($row['status']); ?>

</span>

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

<td>

₹<?php echo $row['paid']; ?>

</td>

<td>

₹<?php echo $row['balance']; ?>

</td>

<td>

<a
href="manager_collect_fee.php?regno=<?php echo $row['regno']; ?>"
class="action-btn"
>

Collect Fee

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>