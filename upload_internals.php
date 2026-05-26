<?php
session_start();
include "db.php";

if(!isset($_SESSION['staff_id'])){
    header("Location: loginpage.html");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$subjects = mysqli_query($con,"
SELECT subject_name FROM staff_subjects WHERE staff_id='$staff_id'
");

$students = null;
$subject = "";
$sem = "";
$internal_no = $_POST['internal_no'] ?? "";
$load_internal = false;

if(isset($_GET['load'])){
    $subject = $_GET['subject'];

    $q = mysqli_query($con,"SELECT semester FROM subjects WHERE subject_name='$subject'");
    $row = mysqli_fetch_assoc($q);
    $sem = $row['semester'];

    $students = mysqli_query($con,"
    SELECT * FROM students 
    WHERE status='active' AND semester='$sem'
    ORDER BY regno ASC
    ");
}

if(isset($_POST['load_internal'])){
    $subject = $_POST['subject'];
    $sem = $_POST['semester'];
    $internal_no = $_POST['internal_no'];
    $load_internal = true;

    $students = mysqli_query($con,"
    SELECT s.*, im.marks 
    FROM students s
    LEFT JOIN internal_marks im 
    ON s.regno = im.regno 
    AND im.subject='$subject'
    AND im.semester='$sem'
    AND im.internal_no='$internal_no'
    WHERE s.status='active' AND s.semester='$sem'
    ORDER BY s.regno ASC
    ");
}

if(isset($_POST['submit'])){
    $subject = $_POST['subject'];
    $sem = $_POST['semester'];
    $internal_no = $_POST['internal_no'];
    $max = $_POST['max_marks'];

    foreach($_POST['regno'] as $key => $regno){

        $marks = $_POST['marks'][$key];

        if($marks >= 0 && $marks <= $max){

            $percentage = ($marks / $max) * 100;

            mysqli_query($con,"
            INSERT INTO internal_marks
            (regno,subject,semester,internal_no,marks,max_marks,percentage)
            VALUES
            ('$regno','$subject','$sem','$internal_no','$marks','$max','$percentage')
            ON DUPLICATE KEY UPDATE
            marks='$marks',
            max_marks='$max',
            percentage='$percentage'
            ");
        }
    }

    echo "<script>alert('Marks Saved / Updated');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Internals</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI"}

body{background:#dbeafe;display:flex}

/* SIDEBAR */
.sidebar{
width:250px;height:100vh;background:#0f172a;
padding:35px 18px;position:fixed;display:flex;flex-direction:column
}

.logo{
font-size:24px;font-weight:700;margin-bottom:40px;color:white
}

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
margin-left:250px;padding:30px;width:100%
}

.form-box{
background:white;padding:15px;border-radius:12px;
margin-bottom:20px
}

input,select,button{
padding:8px;border-radius:6px;margin:5px
}

button{
background:#4F8EF7;color:white;border:none;cursor:pointer
}

.table-box{
background:white;padding:20px;border-radius:12px
}

table{width:100%;border-collapse:collapse}
th{background:#4F8EF7;color:white;padding:10px}
td{padding:10px;border-bottom:1px solid #ddd}
</style>

<script>
function validateMarks(){
    let max = parseInt(document.getElementById("max").value);
    let inputs = document.querySelectorAll('[name="marks[]"]');

    for(let i=0;i<inputs.length;i++){
        let val = parseInt(inputs[i].value);

        if(val > max){
            alert("Marks cannot exceed max!");
            inputs[i].focus();
            return false;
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
<a href="mark_attendance.php" class="menu-item">📊 Upload Attendance</a>
<a href="attendance_report.php" class="menu-item">📈 Attendance Report</a>
<a href="upload_internals.php" class="menu-item active">📝 Upload Internal</a>
<a href="internal_report.php" class="menu-item ">📊 Internal Report</a>
<a href="logout.php" class="menu-item">⏻ Logout</a>
</div>
</div>

<div class="main">

<h2>Upload Internal Marks</h2>

<form method="GET" class="form-box">

<select name="subject" required>
<option value="">Select Subject</option>

<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?php echo $s['subject_name']; ?>"
<?php if(isset($_GET['subject']) && $_GET['subject']==$s['subject_name']) echo "selected"; ?>>
<?php echo $s['subject_name']; ?>
</option>
<?php } ?>

</select>

<button name="load">Load Students</button>

</form>

<?php if($students){ ?>

<form method="POST" class="form-box">

<input type="hidden" name="subject" value="<?php echo $subject; ?>">
<input type="hidden" name="semester" value="<?php echo $sem; ?>">

<label>Internal</label>
<select name="internal_no" required>
<option value="">Select Internal</option>
<option value="1" <?php if($internal_no==1) echo "selected"; ?>>Internal 1</option>
<option value="2" <?php if($internal_no==2) echo "selected"; ?>>Internal 2</option>
<option value="3" <?php if($internal_no==3) echo "selected"; ?>>Internal 3</option>
</select>

<button name="load_internal">Load Internal Marks</button>

</form>

<?php } ?>

<?php if($load_internal && $students){ ?>

<form method="POST" onsubmit="return validateMarks()">

<div class="form-box">

<input type="hidden" name="subject" value="<?php echo $subject; ?>">
<input type="hidden" name="semester" value="<?php echo $sem; ?>">
<input type="hidden" name="internal_no" value="<?php echo $internal_no; ?>">

<label>Max Marks</label>
<input type="number" id="max" name="max_marks" required>

</div>

<div class="table-box">

<table>

<tr>
<th>Reg No</th>
<th>Name</th>
<th>Marks</th>
</tr>

<?php while($stu=mysqli_fetch_assoc($students)){ ?>

<tr>

<td>
<input type="hidden" name="regno[]" value="<?php echo $stu['regno']; ?>">
<?php echo $stu['regno']; ?>
</td>

<td><?php echo $stu['f_name']; ?></td>

<td>
<input type="number" name="marks[]" 
value="<?php echo $stu['marks'] ?? ''; ?>" 
min="0">
</td>

</tr>

<?php } ?>

</table>

</div>

<br>

<button name="submit">Save / Update</button>

</form>

<?php } ?>

</div>

</body>
</html>