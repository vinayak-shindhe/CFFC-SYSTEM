<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student</title>
<style>
body{
margin:0;
font-family:"Segoe UI",sans-serif;
background:#d2e1f1;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
</style>
</head>
<body>

<?php
$con=mysqli_connect("localhost","root","","college");

$name=$_POST['nm'];
$regno=$_POST['reg'];
$password=$_POST['pwd'];
$course=$_POST['course'];
$year=$_POST['year'];

  if($year == "1st year"){
        $sem = 1;
        $y=1;
    }
    elseif($year == "2nd year"){
        $sem= 3;
        $y=2;
    }
    elseif($year == "3rd year"){
        $sem = 5;
        $y=3;
    }

$check="SELECT * FROM students WHERE regno='$regno'";
$result=mysqli_query($con,$check);

$q=mysqli_query($con,"select amount from year_fee where year='$y'");
$r=mysqli_fetch_assoc($q);
$fee=$r['amount'];


if(mysqli_num_rows($result)>0){
    echo "<h3 style='color:red;'>Register Number already exists!</h3>";
}else{
    $sql="INSERT INTO students (f_name, regno, password, fee,balance,status,course,year,semester) 
    VALUES ('$name','$regno','$password','$fee','$fee','active','$course','$year','$sem')";
    if(mysqli_query($con,$sql)){
        echo "<h3 style='color:green;'>Student Added Successfully</h3>";
    }else{
        echo "Error: ".mysqli_error($con);
    }
}

echo "<script>alert('Student added successfully'); window.location.href='student.php';</script>";
?>

</body>
</html>