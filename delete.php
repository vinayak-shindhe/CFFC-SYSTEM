<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Student</title>
</head>
<body>

<?php

$con = mysqli_connect("localhost","root","","college");

if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}

$reg = $_POST['regno'];

$sql = "DELETE FROM students WHERE regno='$reg'";

if(mysqli_query($con, $sql)){
    echo "
    <script>
        alert('Student deleted successfully');
        window.location.href='student.php';
    </script>
    ";
} else {
    echo "Error: " . mysqli_error($con);
}

?>

</body>
</html>