<?php
include "../config/db.php";
$id=$_GET['id'];
$s=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM salary WHERE salary_id=$id"));
$e=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employee WHERE emp_id=".$s['emp_id']));
?>
<h2>Payslip</h2>
<p>Name: <?= $e['name'] ?></p>
<p>Month: <?= $s['month'] ?></p>
<p>Basic: <?= $e['basic_salary'] ?></p>
<p>HRA: <?= $s['hra'] ?></p>
<p>Allowance: <?= $s['allowance'] ?></p>
<p>Deduction: <?= $s['deduction'] ?></p>
<h3>Total Salary: ₹<?= $s['total_salary'] ?></h3>
