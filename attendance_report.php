<?php
session_start();
include "db.php";

if(!isset($_SESSION['staff_id'])){
    header("Location: loginpage.html");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$where = "WHERE s.status='active'";

$staff_subjects = [];
$sub_q = mysqli_query($con,"SELECT subject_name FROM staff_subjects WHERE staff_id='$staff_id'");
while($sub = mysqli_fetch_assoc($sub_q)){
    $staff_subjects[] = $sub['subject_name'];
}

if(count($staff_subjects) > 0){
    $subject_list = "'" . implode("','", $staff_subjects) . "'";
    $where .= " AND sa.subject IN ($subject_list)";
}

if(isset($_GET['filter'])){
    $subject = $_GET['subject'];
    $regno = $_GET['regno'] ?? "";

    if($subject != "all"){ $where .= " AND sa.subject='$subject'"; }
    if($regno != ""){ $where .= " AND s.regno='$regno'"; }
}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $total = $_POST['total'];
    $present = $_POST['present'];

    mysqli_query($con,"
    UPDATE sem_attendance
    SET total_classes='$total', present_classes='$present'
    WHERE id='$id'
    ");

    $get = mysqli_query($con,"SELECT * FROM sem_attendance WHERE id='$id'");
    $data = mysqli_fetch_assoc($get);

    $regno = $data['regno'];
    $subject = $data['subject'];
    $semester = $data['semester'];

    $percentage = ($total>0)?($present/$total)*100:0;

    $fine=0;
    $rule_q=mysqli_query($con,"
    SELECT fine_amount FROM attendance_fine_rules
    WHERE $percentage BETWEEN min_percentage AND max_percentage LIMIT 1
    ");
    if($r=mysqli_fetch_assoc($rule_q)){ $fine=$r['fine_amount']; }

    $check=mysqli_query($con,"
    SELECT * FROM fines WHERE regno='$regno' AND subject='$subject' AND semester='$semester'
    ");

    if(mysqli_num_rows($check)>0){
        mysqli_query($con,"
        UPDATE fines SET fine_amount='$fine'
        WHERE regno='$regno' AND subject='$subject' AND semester='$semester'
        ");
    }else{
        mysqli_query($con,"
        INSERT INTO fines(regno,subject,semester,fine_amount,status)
        VALUES('$regno','$subject','$semester','$fine','pending')
        ");
    }
}


$q = mysqli_query($con,"
SELECT sa.*, s.f_name as student_name
FROM sem_attendance sa
JOIN students s ON sa.regno = s.regno
$where
ORDER BY sa.semester DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Report</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}

body{background:#dbeafe;display:flex}

.sidebar{
width:250px;
height:100vh;
background:#0f172a;
padding:35px 18px;
position:fixed;
display:flex;
flex-direction:column
}

.logo{
font-size:24px;
font-weight:700;
margin-bottom:40px;
color:white
}

.menu{
display:flex;
flex-direction:column;
gap:10px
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
transition:.3s
}

.menu-item:hover{
background:#1e293b;
color:white
}

.menu-item.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;
font-weight:600
}

.main{margin-left:250px;padding:30px;width:100%}

.filter-box{
background:#fff;padding:15px;border-radius:12px;
margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap
}

input,select{
padding:10px;
border-radius:8px;
border:1px solid #cbd5e1;
background:#f8fafc
}

button{
background:#4F8EF7;
color:white;
border:none;
padding:10px 15px;
border-radius:8px;
cursor:pointer
}

.table-box{
background:#fff;padding:20px;border-radius:15px
}

table{
width:100%;
border-collapse:collapse;
text-align:center
}

th{
background:#f1f5f9;
padding:12px
}

td{
padding:10px;
border-bottom:1px solid #ddd
}

/* FIXED INPUT STYLE */
.small-input{
width:70px;
padding:6px;
border-radius:6px;
border:1px solid #ccc;
text-align:center;
}

/* UPDATE BUTTON */
.update-btn{
background:#22c55e;
color:white;
border:none;
padding:6px 10px;
border-radius:6px;
cursor:pointer
}
</style>

<script>
function validateRow(form) {
    let total = parseInt(form.total.value);
    let present = parseInt(form.present.value);

    if (present > total) {
        alert("Present classes cannot be greater than total!");

        form.present.focus();

        form.present.style.border = "2px solid red";

        return false;
    } else {
        form.present.style.border = "1px solid #ccc";
    }

    return true;
}
</script>


</head>

<body>

<div class="sidebar">
<div class="logo">CFFC System</div>

<div class="menu">
<a href="staff_dash.php" class="menu-item">🏠 Dashboard</a>
<a href="mark_attendance.php" class="menu-item">📊 Upload Attendance</a>
<a href="attendance_report.php" class="menu-item active">📈 Attendance Report</a>
<a href="upload_internals.php" class="menu-item">📝 Upload Internal</a>
<a href="internal_report.php" class="menu-item ">📊 Internal Report</a>
<a href="logout.php" class="menu-item">⏻ Logout</a>
</div>
</div>

<div class="main">

<h2>Attendance Report</h2>

<div class="filter-box">
<form method="GET">

<input type="text" name="regno" placeholder="Reg No">


<select name="subject">
<option value="all">All Subjects</option>
<?php
foreach($staff_subjects as $s){
echo "<option>$s</option>";
}
?>
</select>

<button name="filter">Filter</button>

</form>
</div>

<div class="table-box">
<table>

<tr>
<th>Name</th>
<th>Reg</th>
<th>Subject</th>
<th>Sem</th>
<th>Total</th>
<th>Present</th>
<th>Fine</th>
<th>Save</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ 

$total=$row['total_classes'];
$present=$row['present_classes'];
$percentage=($total>0)?($present/$total)*100:0;

$fine=0;
$rq=mysqli_query($con,"
SELECT fine_amount FROM attendance_fine_rules
WHERE $percentage BETWEEN min_percentage AND max_percentage LIMIT 1
");
if($r=mysqli_fetch_assoc($rq)){ $fine=$r['fine_amount']; }
?>

<tr>
<form method="POST" onsubmit="return validateRow(this)">

<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['regno']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['semester']; ?></td>

<td>
<input type="number" name="total" value="<?php echo $total; ?>" class="small-input" readonly>
</td>

<td>
<input type="number" name="present" value="<?php echo $present; ?>" class="small-input">
</td>

<td>₹<?php echo $fine; ?></td>

<td>
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<button name="update" class="update-btn">Save</button>
</td>

</form>
</tr>

<?php } ?>

</table>
</div>

</div>

</body>
</html>