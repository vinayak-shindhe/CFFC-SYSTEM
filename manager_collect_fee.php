<?php
session_start();
include "db.php";

$student = null;
$error = "";

if(isset($_GET['regno'])){

$regno = $_GET['regno'];

if(!preg_match("/^[a-zA-Z0-9]+$/",$regno)){
    echo "<script>alert('Invalid Register Number format');</script>";
}else{

$q = mysqli_query($con,"
SELECT * FROM students
WHERE regno='$regno'
");

if(mysqli_num_rows($q) > 0){
$student = mysqli_fetch_assoc($q);
}else{
echo "<script>alert('Student not found');</script>";
}

}
}

if(isset($_POST['collect'])){

    $regno = $_POST['regno'];
    $amount = (int)$_POST['amount'];

    if(!preg_match("/^[a-zA-Z0-9]+$/",$regno)){
        echo "<script>alert('Invalid Register Number');window.location='manager_collect_fee.php';</script>";
        exit();
    }

    if($amount <= 0){
        echo "<script>alert('Enter valid amount');window.history.back();</script>";
        exit();
    }

    $get = mysqli_query($con,"SELECT * FROM students WHERE regno='$regno'");
    $row = mysqli_fetch_assoc($get);

    if(!$row){
        echo "<script>alert('Student not found');window.location='manager_collect_fee.php';</script>";
        exit();
    }

    $name = $row['f_name'];
    $current_paid = (int)$row['paid'];
    $current_balance = (int)$row['balance'];
    $year = $row['year'];
    $semester = $row['semester'];

    if($amount > $current_balance){
        echo "<script>alert('Amount exceeds pending balance');window.location='manager_collect_fee.php?regno=$regno';</script>";
        exit();
    }

    $new_paid = $current_paid + $amount;
    $new_balance = $current_balance - $amount;

    $update = mysqli_query($con,"
    UPDATE students
    SET paid='$new_paid', balance='$new_balance'
    WHERE regno='$regno'
    ");

    if(!$update){
        die("Update Error: ".mysqli_error($con));
    }

    $insert = mysqli_query($con,"
    INSERT INTO transactions
    (regno, student_name, amount, total_paid, remaining_balance, year, semester, type)
    VALUES
    ('$regno','$name','$amount','$new_paid','$new_balance','$year','$semester','cash')
    ");

    if(!$insert){
        die("Insert Error: ".mysqli_error($con));
    }

    echo "
    <script>
    alert('Fee Collected Successfully');
    window.location='manager_collect_fee.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Collect Fee</title>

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
padding:40px;
}

.container{
background:white;
padding:35px;
border-radius:22px;
max-width:750px;
margin:auto;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.title{
font-size:30px;
font-weight:700;
color:#0f172a;
margin-bottom:8px;
}

.subtitle{
color:#64748b;
margin-bottom:30px;
}

.search-box{
display:flex;
gap:10px;
margin-bottom:30px;
}

.search-box input{
flex:1;
}

label{
display:block;
margin-top:18px;
margin-bottom:8px;
font-weight:600;
color:#334155;
}

input{
width:100%;
padding:14px;
border:1px solid #cbd5e1;
border-radius:12px;
background:#f8fafc;
font-size:15px;
}

input:focus{
outline:none;
border:1px solid #4F8EF7;
}

button{
padding:14px 18px;
border:none;
border-radius:12px;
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

.info{
margin-top:25px;
background:#f8fafc;
border:1px solid #cbd5e1;
border-radius:18px;
padding:25px;
}

.info-grid{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:18px;
margin-bottom:20px;
}

.info-card{
background:white;
padding:18px;
border-radius:14px;
border:1px solid #e2e8f0;
}

.info-card h4{
font-size:13px;
color:#64748b;
margin-bottom:8px;
}

.info-card p{
font-size:20px;
font-weight:700;
color:#0f172a;
}

.collect-btn{
width:100%;
margin-top:25px;
}

</style>

<script>
function validateRegno(){
    let reg = document.querySelector("input[name='regno']").value;

    if(reg.trim() === ""){
        alert("Enter Register Number");
        return false;
    }

    if(!/^[a-zA-Z0-9]+$/.test(reg)){
        alert("Register Number must contain only letters and numbers");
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

<a href="manager.php" class="menu-item">
<span>🏠</span>
Dashboard
</a>

<a href="manager_add_student.php" class="menu-item">
<span>🎓</span>
Add Student
</a>

<a href="manager_collect_fee.php" class="menu-item active">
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

<div class="container">

<div class="title">
Collect Fee
</div>

<div class="subtitle">
Search student and update fee payment
</div>

<form method="GET" onsubmit="return validateRegno()">

<div class="search-box">

<input
type="text"
name="regno"
placeholder="Enter Register Number"

>

<button type="submit">
Search
</button>

</div>

</form>

<?php
if($student){
?>

<div class="info">

<div class="info-grid">

<div class="info-card">
<h4>Student Name</h4>
<p><?php echo $student['f_name']; ?></p>
</div>

<div class="info-card">
<h4>Register Number</h4>
<p><?php echo $student['regno']; ?></p>
</div>

<div class="info-card">
<h4>Total Fee</h4>
<p>₹<?php echo $student['fee']; ?></p>
</div>

<div class="info-card">
<h4>Paid Amount</h4>
<p>₹<?php echo $student['paid']; ?></p>
</div>

<div class="info-card">
<h4>Pending Fee</h4>
<p>₹<?php echo $student['balance']; ?></p>
</div>

<div class="info-card">
<h4>Status</h4>
<p><?php echo $student['status']; ?></p>
</div>

</div>

<form method="POST">

<label>
Enter Amount
</label>

<input
type="number"
name="amount"
required
>

<input
type="hidden"
name="regno"
value="<?php echo $student['regno']; ?>"
>

<button
type="submit"
name="collect"
class="collect-btn"
>
Collect Payment
</button>

</form>

</div>

<?php } ?>

</div>

</div>

</body>
</html>