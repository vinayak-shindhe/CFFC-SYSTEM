<?php
session_start();
include "db.php";

if(!isset($_SESSION['regno'])){
    header("Location: loginpage.html");
    exit();
}

$regno = $_SESSION['regno'];


$student_q = mysqli_query($con,"SELECT * FROM students WHERE regno='$regno'");
$student = mysqli_fetch_assoc($student_q);

$fines = mysqli_query($con,"
SELECT * FROM fines 
WHERE regno='$regno' 
AND status='unpaid'
AND fine_amount > 0
");


?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Fine</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}
body{background:#eef4ff;display:flex}

.sidebar{
width:250px;height:100vh;background:#0f172a;
position:fixed;padding:30px 18px;color:white
}

.logo{font-size:22px;font-weight:700;margin-bottom:40px}

.menu{display:flex;flex-direction:column;gap:10px}

.menu a{
text-decoration:none;color:#9ca3af;
padding:13px 15px;border-radius:12px
}

.menu a:hover{background:#1e293b;color:#fff}

.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white !important;font-weight:600
}

.main{
margin-left:250px;width:calc(100% - 250px);
padding:40px
}

.box{
background:white;padding:25px;
border-radius:15px;margin-bottom:25px
}

h2{margin-bottom:15px;color:#0f172a}

table{
width:100%;border-collapse:collapse;
margin-top:10px
}

th,td{
padding:12px;border-bottom:1px solid #ddd;
text-align:left
}

th{background:#f1f5f9}

.pay-btn{
background:#22c55e;color:white;
border:none;padding:8px 12px;
border-radius:6px;cursor:pointer
}
</style>

</head>

<body>

<div class="sidebar">
<div class="logo">CFFC System</div>

<div class="menu">
<a href="sdash.php" >Dashboard</a>
<a href="view_attendance.php">View Attendance</a>
<a href="student_internal.php">Internal Marks</a>
<a href="pay_fee.php">Pay Fees</a>
<a href="pay_fine.php" class="active">Pay Fines</a>
<a href="payment_history.php">Payment History</a>
<a href="fine_p_history.php" >Fine Payment History</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="main">

<div class="box">

<h2>Fine Payment</h2>

<table>
<tr>
<th>Subject</th>
<th>Semester</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($f=mysqli_fetch_assoc($fines)){ ?>

<tr>

<td><?php echo $f['subject']; ?></td>
<td><?php echo $f['semester']; ?></td>
<td>₹<?php echo $f['fine_amount']; ?></td>
<td><?php echo $f['status']; ?></td>

<td>
<a href="pass_fine.php?id=<?php echo $f['id']; ?>">
<button class="pay-btn">Pay</button>
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>