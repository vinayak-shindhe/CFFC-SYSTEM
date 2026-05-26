<?php
include "db.php";

if(isset($_POST['promote'])){

    mysqli_begin_transaction($con);

    try{

        $check = mysqli_query($con,"
        SELECT COUNT(*) as total 
        FROM students 
        WHERE status='active' 
        AND semester IN (2,4,6)
        AND balance > 0
        ");

        $data = mysqli_fetch_assoc($check);

        if($data['total'] > 0){
            echo "<script>alert('Cannot promote! Some students (year completion) have pending fees');window.location='promote_students.php';</script>";
            exit();
        }

        mysqli_query($con,"
        UPDATE students 
        SET status='completed' 
        WHERE semester = 6 AND status='active'
        ");

        mysqli_query($con,"
        UPDATE students 
        SET semester = semester + 1
        WHERE status='active' AND semester < 6
        ");

        mysqli_query($con,"
        UPDATE students 
        SET year='2nd year' 
        WHERE semester=3 AND status='active'
        ");

        mysqli_query($con,"
        UPDATE students 
        SET year='3rd year' 
        WHERE semester=5 AND status='active'
        ");

        $q2 = mysqli_query($con,"SELECT amount FROM year_fee WHERE year='2nd year'");
        $fee2 = mysqli_fetch_assoc($q2)['amount'];

        $q3 = mysqli_query($con,"SELECT amount FROM year_fee WHERE year='3rd year'");
        $fee3 = mysqli_fetch_assoc($q3)['amount'];

        mysqli_query($con,"
        UPDATE students 
        SET fee=$fee2, balance=$fee2, paid=0
        WHERE semester=3 AND status='active'
        ");

        mysqli_query($con,"
        UPDATE students 
        SET fee=$fee3, balance=$fee3, paid=0
        WHERE semester=5 AND status='active'
        ");

        mysqli_commit($con);

        echo "<script>alert('Promotion + Fee Updated Successfully');window.location='admin.php';</script>";

    }catch(Exception $e){
        mysqli_rollback($con);
        echo "<script>alert('Error occurred!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Promote Students</title>
<style>
body{font-family:Arial;background:#eef4ff;display:flex;justify-content:center;align-items:center;height:100vh}
.box{background:white;padding:30px;border-radius:15px;text-align:center}
button{padding:12px 20px;background:#4F8EF7;color:white;border:none;border-radius:10px;cursor:pointer}
</style>
</head>

<body>

<div class="box">
<h2>Promote Semester</h2>
<form method="POST">
<button name="promote" onclick="return confirm('Promote students year-wise?')">Promote All Students</button>
</form>
</div>

</body>
</html>