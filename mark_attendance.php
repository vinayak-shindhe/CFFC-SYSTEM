<?php
session_start();
include "db.php";

if(!isset($_SESSION['staff_id'])){
    header("Location: ../loginpage.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$subjects = mysqli_query($con,"
SELECT subject_name FROM staff_subjects WHERE staff_id='$staff_id'
");

$students = null;
$semester = "";

if(isset($_GET['load'])){
    $subject = $_GET['subject'];

$q = mysqli_query($con,"SELECT semester FROM subjects WHERE subject_name='$subject'");
$row = mysqli_fetch_assoc($q);
$sem = $row['semester'];

    $students = mysqli_query($con,"
    SELECT * FROM students 
    WHERE status='active' and semester='$sem' ");
}

if(isset($_POST['submit'])){

    $subject = $_POST['subject'];

    if(isset($_POST['regno'])){

        foreach($_POST['regno'] as $key => $regno){

            $total = $_POST['common_total'];  
            $present = $_POST['present'][$key];

            if($total > 0 && $present >= 0 && $present <= $total){

                
                $check = mysqli_query($con,"
                SELECT * FROM sem_attendance
                WHERE regno='$regno' 
                AND subject='$subject'
                AND semester='$sem'
                ");

                if(mysqli_num_rows($check) > 0){

                    
                    mysqli_query($con,"
                    UPDATE sem_attendance
                    SET total_classes='$total',
                        present_classes='$present'
                    WHERE regno='$regno'
                    AND subject='$subject'
                    AND semester='$sem'
                    ");

                }else{

                 
                    mysqli_query($con,"
                    INSERT INTO sem_attendance
                    (regno,subject,semester,total_classes,present_classes)
                    VALUES
                    ('$regno','$subject','$sem','$total','$present')
                    ");
                }

             
                $percentage = ($present / $total) * 100;

                $fine = 0;

                $rule_q = mysqli_query($con,"
                SELECT fine_amount FROM attendance_fine_rules
                WHERE $percentage BETWEEN min_percentage AND max_percentage
                LIMIT 1
                ");

                if($rule = mysqli_fetch_assoc($rule_q)){
                    $fine = $rule['fine_amount'];
                }

               
                $fcheck = mysqli_query($con,"
                SELECT * FROM fines
                WHERE regno='$regno'
                AND subject='$subject'
                AND semester='$sem'
                ");

                if(mysqli_num_rows($fcheck) > 0){

                 
                    mysqli_query($con,"
                    UPDATE fines
                    SET fine_amount='$fine'
                    WHERE regno='$regno'
                    AND subject='$subject'
                    AND semester='$sem'
                    ");

                }else{

                    
                    mysqli_query($con,"
                    INSERT INTO fines
                    (regno,subject,semester,fine_amount,status)
                    VALUES
                    ('$regno','$subject','$sem','$fine','unpaid')
                    ");
                }
            }
        }

        echo "<script>alert('Attendance Saved Successfully');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Semester Attendance</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}
body{background:#dbeafe;display:flex}

.sidebar{
width:250px;height:100vh;background:#0f172a;
padding:35px 18px;position:fixed;display:flex;flex-direction:column
}

.logo{font-size:24px;font-weight:700;margin-bottom:40px;color:white}

.menu{display:flex;flex-direction:column;gap:10px}

.menu-item{
padding:13px 15px;border-radius:12px;text-decoration:none;
color:#9ca3af;font-size:15px
}

.menu-item:hover{background:#1e293b;color:white}

.menu-item.active{
background:linear-gradient(90deg,#4F8EF7,#6AA8FF);
color:white;font-weight:600
}

.main{
margin-left:250px;width:calc(100% - 250px);padding:30px
}

.table-box{
background:white;padding:20px;border-radius:15px;margin-top:20px
}

table{
width:100%;border-collapse:collapse;margin-top:10px
}

th{
background:#4F8EF7;color:white;padding:12px;text-align:left
}

td{
padding:10px;border-bottom:1px solid #ddd
}

input{
width:80px;padding:5px;border-radius:6px;border:1px solid #ccc
}

select,button{
padding:10px;border:none;border-radius:8px;margin:10px 5px 10px 0
}

button{
background:#4F8EF7;color:white;cursor:pointer
}
</style>

<script>
function validateForm() {
    let total = parseInt(document.querySelector('[name="common_total"]').value);
    let presents = document.querySelectorAll('[name="present[]"]');

    for (let i = 0; i < presents.length; i++) {
        let presentVal = parseInt(presents[i].value);

        if (presentVal > total) {
            alert("Present classes cannot be greater than total classes!");

            presents[i].focus();

            presents[i].style.border = "2px solid red";

            return false; 
        } else {
            presents[i].style.border = "1px solid #ccc";
        }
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
<a href="mark_attendance.php" class="menu-item active">📊 Upload Attendance</a>
<a href="attendance_report.php" class="menu-item">📈 Attendance Report</a>
<a href="upload_internals.php" class="menu-item">📝 Upload Internal</a>
<a href="internal_report.php" class="menu-item ">📊 Internal Report</a>
<a href="logout.php" class="menu-item">⏻ Logout</a>
</div>
</div>
<div class="main">

<h1>Upload Semester Attendance</h1>



<form method="GET">

<select name="subject" required>
<option value="">Select Subject</option>
<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?php echo $s['subject_name']; ?>">
    <?php echo $s['subject_name']; ?>
</option>
<?php } ?>
</select>

<button type="submit" name="load">Load Students</button>

</form>

</form>

<?php if($students){ ?>

<br>
<form method="POST" onsubmit="return validateForm()">
    
Subject:  
<input type="text" name="subject" value="<?php echo $_GET['subject']; ?>" readonly>
Semester :
<input type="text" name="semester" value="<?php echo $sem; ?>" readonly>

<br><br>
<label>Total Classes (For All Students)</label>
<input type="number" name="common_total" required>

<div class="table-box">

<table>

<tr>
<th>Reg No</th>
<th>Name</th>
<th>Total Classes</th>
<th>Present</th>
</tr>

<?php while($stu=mysqli_fetch_assoc($students)){ ?>

<tr>

<td>
<input type="hidden" name="regno[]" value="<?php echo $stu['regno']; ?>">
<?php echo $stu['regno']; ?>
</td>

<td>
<?php echo $stu['f_name']; ?>
</td>

<td>
Common
</td>

<td>
<input type="number" name="present[]" required min="0">
</td>

</tr>

<?php } ?>

</table>

</div>

<button type="submit" name="submit">Save Attendance</button>

</form>

<?php } ?>

</div>

</body>
</html>