<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['emp_id'])) {
    header("Location: employee_login.php");
    exit();
}

// Get employee name
$emp_name = $_SESSION['emp_name'] ?? 'Employee';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Dashboard</title>
<link href="assets/must.png" rel="shortcut icon">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">
<style>
    /* Full page setup */
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        font-family: 'Arial', sans-serif;
        background: url('assets/background.png') no-repeat center center fixed;
        background-size: cover;
        color: #fff;
    }

    /* Sidebar styling */
    .sidebar {
        height: 100%;
        width: 220px;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #000; /* black */
        border-right: 2px solid #d4af37; /* gold border */
        padding-top: 40px;
    }

    .sidebar .btn {
        width: 180px;
        margin: 15px auto;
        display: block;
        font-size: 16px;
        text-align: left;
        padding-left: 20px;
        background-color: #111; /* dark black */
        color: #d4af37; /* gold text */
        border: none;
        transition: all 0.3s;
    }

    .sidebar .btn:hover {
        background-color: #d4af37; /* gold hover */
        color: #000;
    }

    /* Content styling */
    .content {
        margin-left: 240px;
        padding: 40px;
        background-color: rgba(0, 0, 0, 0.6); /* semi-transparent black */
        min-height: 100vh;
    }

    .content h2 {
        color: #d4af37; /* gold title */
    }

    .content p {
        color: #fff; /* white text */
        font-size: 16px;
    }

    hr {
        border-color: #d4af37;
    }
</style>
</head>
<body>

<!-- Sidebar menu -->
<div class="sidebar">
    <a href="employee_home.php" class="btn">My Account</a>
    <a href="employee_salary.php" class="btn">My Income</a>
    <a href="add_leave.php" class="btn">Leave/s</a>
     <a href="employee_logout.php" class="btn">Logout</a>
</div>

<!-- Main content -->
<div class="content">
    <h2>Welcome to the New Genius English Academy Corp.</h2>
    <hr>
    <p>Select an option from the menu on the left to get started.</p>
</div>

</body>
</html>
