<?php
session_start();
include "db.php";

if(!isset($_SESSION['regno'])){
    header("Location: loginpage.html");
    exit();
}

$regno = $_SESSION['regno'];

if(!isset($_GET['id'])){
    echo "Invalid Access";
    exit();
}

$id = $_GET['id'];

$q = mysqli_query($con,"
SELECT * FROM fines 
WHERE id='$id' AND regno='$regno'
");

$fine = mysqli_fetch_assoc($q);

if(!$fine){
    echo "Fine not found";
    exit();
}

if(isset($_POST['pay'])){

    mysqli_query($con,"
    UPDATE fines 
    SET status='paid'
    WHERE id='$id'
    ");

    $stu_q = mysqli_query($con,"
    SELECT * FROM students WHERE regno='$regno'
    ");

    $stu = mysqli_fetch_assoc($stu_q);

    $name = $stu['f_name'];
    $semester = $fine['semester'];
    $subject = $fine['subject'];
    $amount = $fine['fine_amount'];

    mysqli_query($con,"
    INSERT INTO fine_payments
    (regno,s_name,semester,subject,amount)
    VALUES
    ('$regno','$name','$semester','$subject','$amount')
    ");

    mysqli_query($con,"update fines set status='paid' where regno='$regno' And id='$id'");


    echo "<script>alert('Fine Paid');window.location='pay_fine.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Fine</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}
body{background:#eef4ff;display:flex;justify-content:center;align-items:center;height:100vh}
.box{
background:white;padding:30px;border-radius:15px;
width:400px;box-shadow:0 10px 25px rgba(0,0,0,0.1)
}
h2{margin-bottom:20px;color:#0f172a}
p{margin-bottom:10px;color:#334155}
button{
width:100%;padding:12px;
background:#22c55e;color:white;
border:none;border-radius:8px;
cursor:pointer;margin-top:20px
}
</style>

</head>

<body>

<div class="box">

<h2>Fine Payment</h2>

<p><b>Subject:</b> <?php echo $fine['subject']; ?></p>
<p><b>Semester:</b> <?php echo $fine['semester']; ?></p>
<p><b>Amount:</b> ₹<?php echo $fine['fine_amount']; ?></p>

<form method="POST">
<button name="pay">Pay Now</button>
</form>

</div>

</body>
</html>