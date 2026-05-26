
<?php
session_start();
include "db.php";

if(!isset($_SESSION['regno'])){
    header("Location: loginpage.html");
    exit();
}

$regno = $_SESSION['regno'];


$trx_q = mysqli_query($con,"
SELECT *
FROM transactions
WHERE regno='$regno' 
ORDER BY transaction_date DESC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Payment History</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif;
}

body{
background:#eef4ff;
display:flex;
}

/* SIDEBAR SAME */

.sidebar{
width:250px;
height:100vh;
background:#0f172a;
position:fixed;
padding:30px 18px;
color:white;
}

.logo{
font-size:22px;
font-weight:700;
margin-bottom:40px;
}

.menu{
display:flex;
flex-direction:column;
gap:10px;
}

.menu a{
text-decoration:none;
color:#9ca3af;
padding:13px 15px;
border-radius:12px;
}

.menu a:hover{
background:#1e293b;
color:white;
}

.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white !important;
}


.main{
margin-left:250px;
width:calc(100% - 250px);
padding:30px;
}


.section{
background:white;
padding:20px;
border-radius:16px;
margin-bottom:20px;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

h2{
margin-bottom:15px;
}


table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

th{
background:#f1f5f9;
padding:12px;
text-align:left;
}

td{
padding:12px;
border-bottom:1px solid #e2e8f0;
}

tr:hover{
background:#f8fafc;
}

.year-title{
margin-top:20px;
color:#4F8EF7;
font-weight:600;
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
<a href="pay_fine.php">Pay Fines</a>
<a href="payment_history.php "class="active">Payment History</a>
<a href="fine_p_history.php" >Fine Payment History</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="main">

<h1>Payment History</h1>


<div class="section">

<table>

<tr>
<th>Transaction ID</th>
<th> Year </th>
<th>Amount Paid</th>
<th>Total Paid</th>
<th>Remaining Balance</th>
<th>Date</th>
</tr>

<?php while($trx = mysqli_fetch_assoc($trx_q)){ ?>

<tr>
<td><?php echo $trx['id']; ?></td>
<td><?php echo $trx['year']?></td>
<td>₹<?php echo $trx['amount']; ?></td>
<td>₹<?php echo $trx['total_paid']; ?></td>
<td>₹<?php echo $trx['remaining_balance']; ?></td>
<td><?php echo $trx['transaction_date']; ?></td>
</tr>

<?php } ?>

</table>
</div>

<?php ?>

</div>

</body>
</html>