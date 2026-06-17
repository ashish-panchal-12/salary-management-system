<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:../index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Salary Management Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Salary MS</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="add_employee.php">Add Employee</a>
        <a href="view_employee.php">View Employees</a>
        <a href="generate_salary.php">Generate Salary</a>
        <a href="salary_records.php">Salary Records</a>
        <a href="../auth/logout.php" class="logout">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="topbar">
            <h1>Dashboard</h1>
            <span>Welcome, Admin</span>
        </div>

        <div class="cards">
            <a href="add_employee.php" class="card">
                <h3>Add Employee</h3>
                <p>Create new employee record</p>
            </a>

            <a href="view_employee.php" class="card">
                <h3>View Employees</h3>
                <p>Manage employee details</p>
            </a>

            <a href="generate_salary.php" class="card">
                <h3>Generate Salary</h3>
                <p>Calculate monthly salary</p>
            </a>

            <a href="salary_records.php" class="card">
                <h3>Salary Records</h3>
                <p>View salary history</p>
            </a>
        </div>
    </div>

</div>

</body>
</html>
