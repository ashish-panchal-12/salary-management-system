<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../index.php");
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

<div class="sidebar">
    <h2>Salary MS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_employee.php" class="active">Add Employee</a>
    <a href="view_employee.php">View Employees</a>
    <a href="generate_salary.php">Generate Salary</a>
    <a href="salary_records.php">Salary Records</a>
    <a href="../auth/logout.php" class="logout">Logout</a>
</div>

<div class="main">
<div class="topbar">
    <h1>Add Employee</h1>
</div>

<div class="content">
<form method="POST">
    <h2>Employee Details</h2>
    <input name="name" placeholder="Employee Name" required>
    <input name="email" placeholder="Email" required>
    <input name="designation" placeholder="Designation" required>
    <input name="basic" placeholder="Basic Salary" required>
    <button name="add">Add Employee</button>
</form>

<?php
if(isset($_POST['add'])){
    mysqli_query($conn,"INSERT INTO employee(name,email,designation,basic_salary)
    VALUES('$_POST[name]','$_POST[email]','$_POST[designation]','$_POST[basic]')");
    echo "<p style='text-align:center;color:green'>Employee Added Successfully</p>";
}
?>
</div>
</div>
</div>

</body>
</html>
