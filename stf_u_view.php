<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Staff</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif;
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
box-shadow:0 2px 10px rgba(0,0,0,0.2);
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
color:#38bdf8;
}

body{
background:#d2e1f1;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
padding-top:70px;
}

.card{
width:400px;
background:white;
padding:30px;
border-radius:18px;
box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

h1{
text-align:center;
margin-bottom:20px;
}

.field{
margin-bottom:15px;
}

.field label{
font-size:13px;
font-weight:600;
color:#333;
}

.field input,
.field select{
width:100%;
padding:10px;
margin-top:5px;
border:1px solid #ccc;
border-radius:8px;
}

.field input:focus,
.field select:focus{
outline:none;
border-color:#4F8EF7;
box-shadow:0 0 5px rgba(79,142,247,0.4);
}

button{
width:100%;
padding:12px;
border:none;
border-radius:10px;
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:translateY(-2px);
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
    var status = document.check.status.value;

    if(name == ""){
        alert("Enter staff name");
        document.check.nm.focus();
        return false;
    }

    if(!/^[A-Za-z\s]+$/.test(name)){
        alert("Name must contain only alphabets");
        document.check.nm.focus();
        return false;
    }

    if(name.length < 2 || name.length > 30){
        alert("Name must be between 2 and 30 characters");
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

$staff_id=$_GET['staff_id'];

$con=mysqli_connect("localhost","root","","college");

$sql="SELECT * FROM staff WHERE staff_id='$staff_id'";
$rs=mysqli_query($con,$sql);

if(mysqli_num_rows($rs)>0){

$row=mysqli_fetch_assoc($rs);

$name=$row['name'];
$id=$row['staff_id'];
$password=$row['password'];
$status=$row['status'];

}
?>

<form method="POST" action="st_update.php" name="check" onsubmit="return validate();">

<div class="card">

<h1>Update Staff</h1>

<div class="field">
<label>Staff ID</label>
<input type="text" value="<?php echo $id; ?>" name="stfid" readonly>
</div>

<div class="field">
<label>Staff Name</label>
<input type="text" value="<?php echo $name; ?>" name="nm" required>
</div>

<div class="field">
<label>Password</label>
<input type="text" value="<?php echo $password; ?>" name="pwd" required>
</div>

<div class="field">
<label>Status</label>
<select name="status">
<option value="">Select Status</option>
<option value="active" <?php if($status=="active") echo "selected"; ?>>active</option>
<option value="inactive" <?php if($status=="inactive") echo "selected"; ?>>inactive</option>
</select>
</div>

<button type="submit">Update</button>

</div>

</form>

<footer class="footer">
© 2026 CFFC System | J.H Patel Institute of Management and Technology
</footer>

</body>
</html>