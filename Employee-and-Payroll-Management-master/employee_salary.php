<?php
include("auth.php");
include("db.php");

/* ================= FETCH RATES ================= */

// Overtime rate
$rate = 0;
$q = mysqli_query($connection, "SELECT * FROM overtime");
while ($row = mysqli_fetch_assoc($q)) {
    $rate = $row['rate'];
}

// Salary rate
$salary = 0;
$q = mysqli_query($connection, "SELECT * FROM salary");
while ($row = mysqli_fetch_assoc($q)) {
    $salary = $row['salary_rate'];
}

// Deductions
$philhealth = $bir = $gsis = $love = $loans = $leave_rate = 0;
$q = mysqli_query($connection, "SELECT * FROM deductions");
while ($row = mysqli_fetch_assoc($q)) {
    $philhealth = $row['philhealth'];
    $bir        = $row['bir'];
    $gsis       = $row['gsis'];
    $love       = $row['pag_ibig'];
    $loans      = $row['loans'];
    $leave_rate = $row['leave_rate'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Employee Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="shortcut icon" href="assets/must.png">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/dataTables.min.css">

<style>
:root{
    --primary:#000000;
    --accent:#d4af37;
    --secondary:#ffffff;
    --border:#d4af37;
    --text:#111111;
    --muted:#888888;
}
body{background-color:#f5f5f5;color:var(--text);font-family:"Segoe UI", Roboto, Arial, sans-serif;font-size:14px;}
a{color:var(--accent);} a:hover{text-decoration:none;opacity:.85;}
.masthead{background:#000;border-bottom:3px solid var(--accent);padding:20px;margin-bottom:30px;}
.masthead h3{font-weight:600;color:#fff;}
.masthead h3 a{color:var(--accent);}
.nav-justified>li>a{background:#000;color:#fff;border:1px solid var(--accent);font-weight:500;}
.nav-justified>li.active>a,
.nav-justified>li>a:hover{background:var(--accent);color:#000;}
.well{background:#fff;border:2px solid var(--accent);border-radius:6px;padding:30px;}
.well h3{color: var(--primary);font-weight:600;margin-bottom:25px;}
.table{background:#fff;color: var(--text);}
.table th{background:#000;color:var(--accent);border-bottom:2px solid var(--accent);text-transform:uppercase;font-size:12px;letter-spacing:.5px;text-align:center;}
.table td{border:1px solid #ddd;text-align:center;}
.table-hover tbody tr:hover{background:#fff7d6;}
.table td b{color: var(--accent);font-size:15px;}
.form-control,
.dataTables_wrapper input,
.dataTables_wrapper select{background:#fff;color: var(--text);border:1px solid var(--accent);}
.paginate_button{color: var(--accent)!important;}
.paginate_button.current{background: var(--accent)!important;color:#000!important;border:none!important;}
.btn-danger{background: var(--accent);border:none;color:#000;font-weight:600;}
.btn-danger:hover{background:#b8962e;color:#000;}
.modal-content{background:#fff;border-radius:6px;border:2px solid var(--accent);}
.modal-header{background:#000;color:#fff;}
.modal-header h3{color: var(--accent);}
.close{color:#fff;opacity:1;}
.btn {background-color: #000000;color: #d4af37;border: 2px solid #d4af37;font-weight: bold;}
</style>
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <div class="masthead">
        <h3>
            <b>Employee Management System</b>
            <a href="employee_dashboard.php" class="btn btn-success pull-right"><b>Back</b></a>
        </h3>

        <ul class="nav nav-justified">
            <!-- <li><a href="employee_home.php">Employee</a></li>
            <li><a href="leave.php">Leave/s</a></li> -->
            <li class="active"><a>Income</a></li>
        </ul>
    </div>

    <!-- SALARY -->
    <div class="well">
        <h3 class="text-center">Salary Overview</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="myTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Total Deduction</th>
                        <th>Overtime</th>
                        <th>Bonus</th>
                        <th>Net Pay</th>
                    </tr>
                </thead>
                <tbody>

<?php
$emp_id = $_SESSION['emp_id'];
$q = mysqli_query($connection, "SELECT * FROM employee WHERE emp_id=$emp_id");

while ($row = mysqli_fetch_assoc($q)) {

    $lname     = $row['lname'];
    $fname     = $row['fname'];
    $basic_pay = $row['basic_pay'];
    $overtime  = $row['overtime'];
    $bonus     = $row['bonus'];

    $over   = $overtime * $rate;
    $income = $basic_pay + $over + $bonus;

    // Check if leave_details table exists
    $table_check = mysqli_query($connection, "SHOW TABLES LIKE 'leave_details'");
    if(mysqli_num_rows($table_check) > 0){
        $lq = mysqli_query($connection,
            "SELECT SUM(days) AS total_leaves 
             FROM leave_details 
             WHERE status='approved' AND emp_id=$emp_id");
        $lr = mysqli_fetch_assoc($lq);
        $leaves = (int)$lr['total_leaves'];
    } else {
        $leaves = 0; // default if table doesn't exist
    }

    $total_deduction =
        ($philhealth + $bir + $gsis + $love + $loans) * $basic_pay
        + ($leave_rate * $leaves);

    $netpay = $income - $total_deduction;
?>
<tr>
    <td><?php echo "$lname, $fname"; ?></td>
    <td><?php echo number_format($total_deduction,2); ?></td>
    <td><?php echo $overtime; ?> hrs</td>
    <td><?php echo number_format($bonus,2); ?></td>
    <td><b><?php echo number_format($netpay,2); ?></b></td>
</tr>
<?php } ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- USER MODAL -->
<div class="modal fade" id="userModal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close" data-dismiss="modal">&times;</button>
                <h3 class="text-center">
                    Logged in as<br>
                    <b><?php echo $_SESSION['username']; ?></b>
                </h3>
            </div>
            <div class="modal-body text-center">
                <a href="logout.php" class="btn btn-danger btn-block">Logout</a>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/dataTables.min.js"></script>
<script>
$(function(){
    $('#myTable').DataTable();
});
</script>

</body>
</html>
