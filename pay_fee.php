<?php
session_start();
include "db.php";

if(!isset($_SESSION['regno'])){
    header("Location: loginpage.html");
    exit();
}

$regno = $_SESSION['regno'];

$q = mysqli_query($con,"SELECT * FROM students WHERE regno='$regno'");
$student = mysqli_fetch_assoc($q);

$year=$student['year'];
$semester=$student['semester'];

if(isset($_POST['pay_fee'])){

    $amount = (int) $_POST['amount'];

    $paid = $student['paid'];
    $balance = $student['balance'];

    if($amount <= 0){
        echo "<script>alert('Invalid amount');</script>";
    }
    elseif($amount > $balance){
        echo "<script>alert('Amount exceeds balance');</script>";
    }
    else{

        $new_paid = $paid + $amount;
        $new_balance = $balance - $amount;

        mysqli_query($con,"
        INSERT INTO transactions
        (regno, student_name, year,semester,amount, total_paid, remaining_balance,type)
        VALUES
        ('$regno','".$student['f_name']."','$year','$semester','$amount','$new_paid','$new_balance','online')
        ");

        mysqli_query($con,"
        UPDATE students 
        SET paid='$new_paid', balance='$new_balance'
        WHERE regno='$regno'
        ");

        echo "<script>alert('Fee Paid Successfully'); window.location='pay_fee.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Fees</title>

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

input{
width:100%;padding:12px;
margin-top:10px;margin-bottom:15px;
border:1px solid #ddd;border-radius:8px
}

button{
padding:10px 15px;
background:#4F8EF7;color:white;
border:none;border-radius:8px;
cursor:pointer
}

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
background:#22c55e;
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
<a href="pay_fee.php" class="active">Pay Fees</a>
<a href="pay_fine.php">Pay Fines</a>
<a href="payment_history.php">Payment History</a>
<a href="fine_p_history.php" >Fine Payment History</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="main">

<div class="box">

<h2>Fee Payment</h2>

<p><b>Total:</b> ₹<?php echo $student['fee']; ?></p>
<p><b>Paid:</b> ₹<?php echo $student['paid']; ?></p>
<p><b>Balance:</b> ₹<?php echo $student['balance']; ?></p>

<form method="POST">
<input type="number" name="amount" placeholder="Enter amount" required min="0">
<button name="pay_fee">Pay Fee</button>
</form>

</div>


</div>

</body>
</html>