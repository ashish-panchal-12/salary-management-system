<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../index.php");
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>View Employees</title>
<link rel="stylesheet" href="../assets/css/style.css">
<script src="../assets/js/script.js"></script>
</head>
<body>

<div class="layout">

<div class="sidebar">
    <h2>Salary MS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_employee.php">Add Employee</a>
    <a href="view_employee.php" class="active">View Employees</a>
    <a href="generate_salary.php">Generate Salary</a>
    <a href="salary_records.php">Salary Records</a>
    <a href="../auth/logout.php" class="logout">Logout</a>
</div>

<div class="main">
<div class="topbar">
    <h1>Employee List</h1>
</div>

<div class="content">
<input type="text" id="search" placeholder="Search Employee" onkeyup="searchEmp()">

<table id="empTable">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Designation</th><th>Salary</th><th>Action</th>
</tr>

<?php
$q=mysqli_query($conn,"SELECT * FROM employee");
while($r=mysqli_fetch_assoc($q)){
echo "<tr>
<td>$r[emp_id]</td>
<td>$r[name]</td>
<td>$r[email]</td>
<td>$r[designation]</td>
<td>₹$r[basic_salary]</td>
<td>
<a href='edit_employee.php?id=$r[emp_id]'>Edit</a> |
<a href='delete_employee.php?id=$r[emp_id]'>Delete</a>
</td>
</tr>";
}
?>
</table>
</div>
</div>
</div>

</body>
</html>
