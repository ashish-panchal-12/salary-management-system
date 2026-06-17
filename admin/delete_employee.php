<?php
include "../config/db.php";
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM employee WHERE emp_id=$id");
header("location:view_employee.php");
?>
