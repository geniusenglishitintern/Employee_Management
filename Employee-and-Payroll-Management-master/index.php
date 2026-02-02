<?php
include("auth.php");
include("add_employee.php");
include("db.php");

$total = 0;
$query = mysqli_query($connection, "SELECT * FROM deductions");
while ($row = mysqli_fetch_assoc($query)) {
    $total += $row['philhealth'] 
            + $row['bir'] 
            + $row['gsis'] 
            + $row['pag_ibig'] 
            + $row['loans'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Employee Management System</title>
<link href="assets/must.png" rel="shortcut icon">
<link href="assets/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f5f5f5;
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
.masthead {
    background: #000;
    padding: 20px;
    border-bottom: 4px solid #D4AF37;
}
.masthead h3 {
    color: #D4AF37;
}
.masthead a {
    color: #fff;
}
.masthead a:hover {
    color: #D4AF37;
    text-decoration: none;
}

/* NAVIGATION */
.nav-justified > li > a {
    color: #fff;
    background: #000;
    border-radius: 0;
}
.nav-justified > li > a:hover {
    background: #D4AF37;
    color: #000;
    font-weight: bold;
}

/* JUMBOTRON */
.jumbotron {
    background: #fff;
    border-left: 6px solid #D4AF37;
    box-shadow: 0 2px 10px rgba(0,0,0,.1);
}
.jumbotron h1 {
    color: #000;
}
.jumbotron p {
    color: #555;
}

/* FOOTER */
.footer {
    margin-top: 40px;
    padding: 20px;
    background: #000;
    color: #fff;
    border-top: 3px solid #D4AF37;
}
.footer span {
    color: #D4AF37;
    font-weight: bold;
}

/* BUTTONS */
.btn-gold {
    background: #D4AF37;
    color: #000;
    font-weight: bold;
}
.btn-gold:hover {
    background: #b8962e;
    color: #000;
}
</style>
</head>

<body>

<div class="container">

<!-- HEADER -->
<div class="masthead">
    <h3>
        <b>Employee Management System</b>

        <!-- LOGOUT BUTTON -->
        <a href="logout.php" class="btn btn-danger pull-right">
            Logout
        </a>
    </h3>

    <ul class="nav nav-justified">
        <li><a href="home_employee.php">Employee</a></li>
        <li><a href="home_deductions.php">Deductions</a></li>
        <li><a href="home_salary.php">Income</a></li>
        <li><a href="admin_leave.php">Leave</a></li>
    </ul>
</div>

<br>

<!-- MAIN CONTENT -->
<div class="jumbotron text-center">
    <h1>Welcome, Admin</h1>
    <p>Manage employees, salaries, and deductions efficiently.</p>
    <hr>
    <p><b>Total Deductions:</b> ₱ <?php echo number_format($total, 2); ?></p>
    <a href="home_employee.php" class="btn btn-gold btn-lg">Go to Employees</a>
</div>

<!-- FOOTER -->
<footer class="footer text-center">
    <p>
        &copy; <?php echo date("Y"); ?>
        <span>Genius English Academy</span>
    </p>
</footer>

</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

</body>
</html>
