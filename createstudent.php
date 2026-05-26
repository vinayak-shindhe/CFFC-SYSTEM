<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>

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
transition:.3s;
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
width:500px;
background:white;
padding:30px;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
h1{
font-size:22px;
margin-bottom:5px;
color:#0f172a;
}
.subtitle{
color:#64748b;
font-size:13px;
margin-bottom:20px;
}
.field{
margin-bottom:15px;
}
.field label{
font-size:13px;
font-weight:600;
color:#334155;
display:block;
margin-bottom:5px;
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

     name = document.check.nm.value.trim();
     reg = document.check.reg.value.trim().toUpperCase();
     document.check.reg.value = reg;
     pwd = document.check.pwd.value.trim();
     course = document.check.course.value;
     year = document.check.year.value;

    if(name == ""){
        alert("Enter name");
        document.check.nm.focus();
        return false;
    }
    else if(!/^[A-Za-z\s]+$/.test(name)){
        alert("Name must contain only alphabets");
        document.check.nm.focus();
        return false;
    }
    else if(name.length < 2 || name.length > 20){
        alert("Name must be between 3 and 20 characters");
        document.check.nm.focus();
        return false;
    }

    else if(reg == ""){
        alert("Enter Register Number");
        document.check.reg.focus();
        return false;
    }
    else if(!/^[A-Z0-9]+$/.test(reg)){
        alert("Register number must contain only uppercase letters and numbers");
        document.check.reg.focus();
        return false;
    }
    else if(reg.length < 10){
        alert("Register number must be greater than 10 characters");
        document.check.reg.focus();
        return false;
    }

    else if(pwd == ""){
        alert("Enter password");
        document.check.pwd.focus();
        return false;
    }
    else if(pwd.length < 4){
        alert("Password must be at least 4 characters");
        document.check.pwd.focus();
        return false;
    }

    else if(course == ""){
        alert("Select course");
        document.check.course.focus();
        return false;
    }

    else if(year == ""){
        alert("Select batch");
        document.check.year.focus();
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
<a href="home.html">Home</a>
<a href="admin.php">Admin Dashboard</a>
</nav>
</header>

<div class="main">
<form method="POST" action="addstudent.php" name="check" onsubmit="return validate()">
    <div class="card">

<h1>Student Registration</h1>
<div class="subtitle">Add New Student</div>

<div class="field">
<label>Full Name</label>
<input type="text" name="nm" placeholder="Enter name" >
</div>

<div class="field">
<label>Register No</label>
<input type="text" name="reg" placeholder="Enter Reg No" >
</div>

<div class="field">
<label>Password</label>
<input type="password" name="pwd" placeholder="Create password" >
</div>

<div class="field">
<label>Course</label>
<select name="course" >
<option value="" disabled selected>Select Course</option>
<option>BCA</option>
</select>
</div>

<div class="field">
<label>Batch</label>
<select name="year" >
<option value="" disabled selected>Select Batch</option>
<option>1st year</option>
<option>2nd year</option>
<option>3rd year</option>
</select>
</div>



<input type="submit" value="Add Student" >

</div>
</form>
</div>

<footer class="footer">
© 2026 CFFC System | J.H Patel Institute of Management and Technology
</footer>

</body>
</html>