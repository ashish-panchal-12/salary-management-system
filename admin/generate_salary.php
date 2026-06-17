<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../index.php");
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Generate Salary</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

<div class="sidebar">
    <h2>Salary MS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="generate_salary.php" class="active">Generate Salary</a>
    <a href="salary_records.php">Salary Records</a>
    <a href="../auth/logout.php" class="logout">Logout</a>
</div>

<div class="main">
<div class="topbar">
    <h1>Generate Salary</h1>
</div>

<div class="content">
<form method="POST">
<input name="emp_id" placeholder="Employee ID" required>
<input name="hra" placeholder="HRA" required>
<input name="allowance" placeholder="Allowance" required>
<input name="deduction" placeholder="Deduction" required>
<input name="month" placeholder="Month (e.g. Jan-2025)" required>
<button name="gen">Generate Salary</button>
</form>

<?php
if(isset($_POST['gen'])){
$emp=$_POST['emp_id'];
$basic=mysqli_fetch_assoc(mysqli_query($conn,
"SELECT basic_salary FROM employee WHERE emp_id=$emp"))['basic_salary'];

$total=$basic+$_POST['hra']+$_POST['allowance']-$_POST['deduction'];

mysqli_query($conn,"INSERT INTO salary(emp_id,hra,allowance,deduction,total_salary,month)
VALUES($emp,'$_POST[hra]','$_POST[allowance]','$_POST[deduction]',$total,'$_POST[month]')");

echo "<p style='text-align:center;color:green'>Salary Generated: ₹$total</p>";
}
?>
</div>
</div>
</div>

</body>
</html>
