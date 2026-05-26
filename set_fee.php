<?php
session_start();
include "db.php"; // MAKE SURE THIS FILE HAS $con

if(!isset($_SESSION['name'])){
    header("Location: loginpage.html");
    exit();
}

if(isset($_POST['save'])){

    $year1 = $_POST['year1'];
    $year2 = $_POST['year2'];
    $year3 = $_POST['year3'];

    $years = [1=>$year1,2=>$year2,3=>$year3];

    foreach($years as $y=>$amt){

        $check = mysqli_query($con,"SELECT * FROM year_fee WHERE year='$y'");

        if(mysqli_num_rows($check)>0){
            mysqli_query($con,"UPDATE year_fee SET amount='$amt' WHERE year='$y'");
        }else{
            mysqli_query($con,"INSERT INTO year_fee(year,amount) VALUES('$y','$amt')");
        }
    }

    echo "<script>alert('Fees Updated');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Set Fees</title>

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
padding:30px;
}

.card{
background:white;
padding:25px;
border-radius:18px;
box-shadow:0 8px 20px rgba(0,0,0,0.08);
margin-bottom:25px;
}

h2{margin-bottom:15px;color:#0f172a}

input{
width:100%;
padding:12px;
margin:8px 0 15px;
border:1px solid #ddd;
border-radius:8px;
}

button{
padding:12px;
width:100%;
background:#4F8EF7;
color:white;
border:none;
border-radius:10px;
cursor:pointer;
}

/* TABLE */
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
border-bottom:1px solid #ddd;
}

tr:hover{background:#f8fafc}
</style>
<script>
function validate(){

    var y1 = document.check.year1.value.trim();
    var y2 = document.check.year2.value.trim();
    var y3 = document.check.year3.value.trim();

    if(y1==""){
        alert("Enter 1st year fee");
        document.check.year1.focus();
        return false;
    }

    if(y2==""){
        alert("Enter 2nd year fee");
        document.check.year2.focus();
        return false;
    }
 
    if(y3==""){
        alert("Enter 3rd year fee");
        document.check.year3.focus();
        return false;
    }
     if(Number(y1) > 200000 || Number(y2) > 200000 ||Number(y3) > 200000){
        alert(" Year fee must not exceed 2 lakh");
        document.check.year1.focus();
        return false;
    }
    return true;
}
</script>
</script>
</head>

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
<a href="attendance_rules.php" class="menu-item"><span>⚖️</span>Attendance Rules</a>
<a href="set_fee.php" class="menu-item active"><span>💰</span>Set Fee</a>
<a href="logout.php" class="menu-item"><span>⏻</span>Logout</a>
</div>
</div>
<div class="main">

<div class="card">

<h2>Set Year Fees</h2>

<form method="POST" name="check" onsubmit="return validate();">

<input type="number" name="year1" placeholder="1st Year Fee" min="0">
<input type="number" name="year2" placeholder="2nd Year Fee"min="0">
<input type="number" name="year3" placeholder="3rd Year Fee"min="0">

<button name="save">Save Fees</button>

</form>

</div>


<div class="card">

<h2>Year Fee Details</h2>

<table>

<tr>
<th>Year</th>
<th>Fee Amount</th>
</tr>

<?php
$q = mysqli_query($con,"SELECT * FROM year_fee ORDER BY year ASC");

while($row = mysqli_fetch_assoc($q)){
?>

<tr>
<td>
<?php
if($row['year']==1) echo "1st Year";
elseif($row['year']==2) echo "2nd Year";
else echo "3rd Year";
?>
</td>

<td>₹<?php echo $row['amount']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>