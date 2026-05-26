<?php
$con=mysqli_connect("localhost","root","","college");

if(!$con){
    die("Connection Failed: ".mysqli_connect_error());
}

$name=$_POST['name'];
$staff_id=$_POST['userid'];
$password=$_POST['password'];

try{
    $sql="INSERT INTO staff (name, staff_id,password,status) VALUES ('$name','$staff_id','$password','inactive')";
    mysqli_query($con,$sql);


    echo "<script>alert('Staff added successfully'); window.location.href='staff.php';</script>";
   } catch(Exception $e){
    mysqli_rollback($con);
    echo "Error: ".$e->getMessage();
}
?>