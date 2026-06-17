<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:../index.php");
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Salary Records</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

<div class="sidebar">
    <h2>Salary MS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="salary_records.php" class="active">Salary Records</a>
    <a href="../auth/logout.php" class="logout">Logout</a>
</div>

<div class="main">
<div class="topbar">
    <h1>Salary Records</h1>
</div>

<div class="content">
<table>
<tr>
<th>Employee ID</th>
<th>Month</th>
<th>Total Salary</th>
<th>Payslip</th>
</tr>

<?php
$q=mysqli_query($conn,"SELECT * FROM salary");
while($r=mysqli_fetch_assoc($q)){
echo "<tr>
<td>$r[emp_id]</td>
<td>$r[month]</td>
<td>₹$r[total_salary]</td>
<td><a href='payslip.php?id=$r[salary_id]'>View</a></td>
</tr>";
}
?>
</table>
</div>
</div>
</div>

</body>
</html>
