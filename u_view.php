<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Student</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif;
}

body{
background:#d2e1f1;
min-height:100vh;
display:flex;
flex-direction:column;
}

.header{
position:fixed;
top:0;
left:0;
width:100%;
height:70px;
background:#0f172a;
color:#e2e8f0;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 50px;
z-index:1000;
}

.logo{
font-size:22px;
font-weight:bold;
}

.nav a{
text-decoration:none;
color:#e2e8f0;
margin-left:30px;
font-size:15px;
}

.nav a:hover{
color:#4F8EF7;
}

.main{
flex:1;
display:flex;
justify-content:center;
align-items:center;
padding-top:90px;
padding-bottom:70px;
}

.card{
width:420px;
background:white;
padding:30px;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

h1{
font-size:22px;
margin-bottom:20px;
color:#0f172a;
text-align:center;
}

.field{
margin-bottom:15px;
}

.field label{
display:block;
margin-bottom:6px;
font-size:13px;
font-weight:600;
color:#334155;
}

.field input,
.field select{
width:100%;
padding:12px;
border:1px solid #cbd5e1;
border-radius:10px;
font-size:14px;
background:#f8fafc;
}

.field input:focus,
.field select:focus{
outline:none;
border:1px solid #4F8EF7;
}

input[type=submit]{
width:100%;
padding:14px;
border:none;
border-radius:10px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-size:15px;
font-weight:600;
cursor:pointer;
transition:.3s;
}

input[type=submit]:hover{
transform:translateY(-1px);
}

.footer{
position:fixed;
bottom:0;
left:0;
width:100%;
height:60px;
background:#0f172a;
color:#94a3b8;
display:flex;
align-items:center;
justify-content:center;
font-size:14px;
}

</style>

<script>
function validate(){

    var name = document.check.nm.value.trim();
    var password = document.check.pwd.value.trim();
    var fee = document.check.fee.value.trim();
    var status = document.check.status.value;

    if(name == ""){
        alert("Enter name");
        document.check.nm.focus();
        return false;
    }

    if(!/^[A-Za-z\s]+$/.test(name)){
        alert("Name must contain only alphabets");
        document.check.nm.focus();
        return false;
    }

    if(name.length < 3 || name.length > 30){
        alert("Name must be between 3 and 30 characters");
        document.check.nm.focus();
        return false;
    }

    if(password == ""){
        alert("Enter password");
        document.check.pwd.focus();
        return false;
    }

    if(password.length < 4){
        alert("Password must be at least 4 characters");
        document.check.pwd.focus();
        return false;
    }

    if(fee == ""){
        alert("Enter fee");
        document.check.fee.focus();
        return false;
    }

    if(isNaN(fee) || fee <= 0){
        alert("Fee must be a positive number");
        document.check.fee.focus();
        return false;
    }

    if(Number(fee) > 200000){
        alert("Fee must not exceed 2 lakh");
        document.check.fee.focus();
        return false;
    }

    if(status == ""){
        alert("Select status");
        document.check.status.focus();
        return false;
    }

    return true;
}
</script>

</head>

<body>

<header class="header">
<div class="logo">CFFC SYSTEM</div>
<nav class="nav">
<a href="admin.php">Admin Dashboard</a>
</nav>
</header>

<?php
$rg=$_GET['regno'];
$con=mysqli_connect("localhost","root","","college");
$rs=mysqli_query($con,"SELECT * FROM students WHERE regno='$rg'");

if(mysqli_num_rows($rs)>0){
$row=mysqli_fetch_assoc($rs);
$name=$row['f_name'];
$password=$row['password'];
$reg=$row['regno'];
$fee=$row['fee'];
$status=$row['status'];
}
?>

<div class="main">

<form method="POST" action="update.php" name="check" onsubmit="return validate();">
<div class="card">

<h1>Update Details</h1>

<div class="field">
<label>Register Number</label>
<input type="text" name="regno" value="<?php echo $reg; ?>" readonly>
</div>

<div class="field">
<label>Full Name</label>
<input type="text" name="nm" value="<?php echo $name; ?>" required>
</div>

<div class="field">
<label>Password</label>
<input type="text" name="pwd" value="<?php echo $password; ?>" required>
</div>

<div class="field">
<label>Total Fee</label>
<input type="number" name="fee" value="<?php echo $fee; ?>" required min="0">
</div>


<div class="field">
<label>Status</label>
<select name="status">
<option value="active" <?php if($status=="active") echo "selected"; ?>>Active</option>
<option value="inactive" <?php if($status=="inactive") echo "selected"; ?>>Inactive</option>
</select>
</div>

<input type="submit" value="Update">

</div>

</form>

</div>

<footer class="footer">
© 2026 CFFC System | J.H Patel Institute of Management and Technology
</footer>

</body>
</html>