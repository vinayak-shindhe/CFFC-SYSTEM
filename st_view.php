<!DOCTYPE html>
<html lan="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Registration</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 70px; 
    background: #0f172a;
    color: #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 50px;
    z-index: 1000; 
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.logo {
    font-size: 22px;
    font-weight: bold;
}

.nav a {
    text-decoration: none;
    color: #e2e8f0;
    margin-left: 30px;
    font-size: 15px;
    transition: color 0.3s;
}

.nav a:hover {
    color: #38bdf8;
}

.main-wrapper {
    padding-top: 70px; 
    padding-bottom: 60px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.footer {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: #0f172a;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    z-index: 1000;
}

body{
    margin-top:100px;
    font-family:"Segoe UI", sans-serif;
    background:#d2e1f1;
    height:100vh;
    display:flex;
    justify-content:center;
}

table{
    margin-top:20px;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
    min-width:1200px;
}

th,td{
    padding:12px 20px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

th{
    background:#6366f1;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

tr:hover{
    background:lightgray;
}

a{
    text-decoration: none;
    margin:10px;
}

</style>
</head>

<body>
<header class="header">
    <div class="logo">CFFC SYSTEM</div>
    <nav class="nav">
        <a href="home.html">Home</a>
        <a href="admin.html">Admin Dashboard</a>
    </nav>
</header>

</div>
<?php

$con = mysqli_connect("localhost","root","","college");

if(!$con){
    die("Connection Failed: " . mysqli_connect_error());
}

$sql = "SELECT s.name, s.staff_id, s.password,
        GROUP_CONCAT(ss.subject_name SEPARATOR ', ') AS subjects
        FROM staff s
        LEFT JOIN staff_subjects ss 
        ON s.staff_id = ss.staff_id
        GROUP BY s.staff_id";

$rs = mysqli_query($con, $sql);

?>

<center>
<h1>Students Details</h1>

<table border="1" cellpadding="10">
<tr> 
    <th>Name</th>
    <th>Staff ID</th>
    <th>Password</th>
    <th>Update/Delete</th>
    <th>Subjects</th>    
</tr>

<?php

if(mysqli_num_rows($rs) > 0){

    while($row = mysqli_fetch_assoc($rs)) {

        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['staff_id']."</td>";
        echo "<td>".$row['password']."</td>";

        echo "<td>
                <a href='u_view.php?rgno=".$row['staff_id']."'>Edit</a> |
                <a href='d_view.php?regno=".$row['staff_id']."'>Delete</a>
              </td>";

        echo "<td>".($row['subjects'] ? $row['subjects'] : "No Subjects")."</td>";

        echo "</tr>";
    }

} else {

    echo "<tr><td colspan='5'>No Records Found</td></tr>";
}

?>

</table>
</center>
</table>

<footer class="footer">
    © 2026 CFFC System | J.H Patel Institute of Management and Technology
</footer>

</body>
</html>