<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../index.php");
include "../config/db.php";

$id=$_GET['id'];
$r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employee WHERE emp_id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

<div class="sidebar">
    <h2>Salary MS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="view_employee.php" class="active">View Employees</a>
    <a href="../auth/logout.php" class="logout">Logout</a>
</div>

<div class="main">
<div class="topbar">
    <h1>Edit Employee</h1>
</div>

<div class="content">
<form method="POST">
    <input name="name" value="<?= $r['name'] ?>">
    <input name="designation" value="<?= $r['designation'] ?>">
    <input name="basic" value="<?= $r['basic_salary'] ?>">
    <button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
mysqli_query($conn,"UPDATE employee SET
name='$_POST[name]',
designation='$_POST[designation]',
basic_salary='$_POST[basic]'
WHERE emp_id=$id");
echo "<p style='text-align:center;color:green'>Updated Successfully</p>";
}
?>
</div>
</div>
</div>

</body>
</html>
