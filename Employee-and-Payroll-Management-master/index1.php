<?php
  include("auth.php"); // Include authentication
  include("add_employee.php"); // Employee functions
  include("db.php"); // Database connection

  // Fetch deductions
  $query  = mysqli_query($connection, "SELECT * from deductions");
  while($row = mysqli_fetch_array($query)) {
      $id         = $row['deduction_id'];
      $philhealth = $row['philhealth'];
      $bir        = $row['bir'];
      $gsis       = $row['gsis'];
      $love       = $row['pag_ibig'];
      $loans      = $row['loans'];

      $total = $philhealth + $bir + $gsis + $love + $loans;
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Management System</title>

  <!-- Bootstrap CSS -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="assets/css/dataTables.min.css">

  <style>
    /* Body */
    body {
      background-color: #ffffff;
      color: #000000;
      font-family: Arial, sans-serif;
    }

    /* Masthead */
    .masthead h3 {
      color: #000000;
      font-weight: bold;
    }

    /* Navbar */
    .nav-justified > li > a {
      background-color: #000000;
      color: #FFD700;
      font-weight: bold;
    }
    .nav-justified > li > a:hover {
      background-color: #FFD700;
      color: #000000;
    }

    /* Jumbotron */
    .jumbotron {
      background-color: #FFD700;
      color: #000000;
      text-align: center;
      border-radius: 15px;
      padding: 50px 30px;
    }

    /* Footer */
    .footer {
      background-color: #000000;
      color: #FFD700;
      padding: 15px 0;
      text-align: center;
    }
    .footer a {
      color: #FFD700;
      text-decoration: none;
    }
    .footer a:hover {
      color: #ffffff;
    }

    /* Buttons */
    .btn-gold {
      background-color: #FFD700;
      color: #000000;
      border: 1px solid #000000;
    }
    .btn-gold:hover {
      background-color: #000000;
      color: #FFD700;
      border: 1px solid #FFD700;
    }

    /* Modal Header */
    .modal-header {
      background-color: #000000;
      color: #FFD700;
      border-bottom: 2px solid #FFD700;
    }

    /* Modal Body */
    .modal-body {
      background-color: #ffffff;
      color: #000000;
    }

    /* DataTables styling */
    table.dataTable thead {
      background-color: #000000;
      color: #FFD700;
    }
    table.dataTable tbody {
      background-color: #ffffff;
      color: #000000;
    }

    /* Black button with gold text and border */
    .btn-black-gold {
      background-color: #ce3c3c; /* Black background */
      color: #FFD700;           /* Gold text */
      border: 1px solid #FFD700; /* Gold border */
    }

    .btn-black-gold:hover {
      background-color: #FFD700; /* Hover swaps colors */
      color: #000000;
      border: 1px solid #000000;
    }
  </style>

  <!-- Scroll title script -->
  <script>
    var ScrollMsg= "Employee Management System - ";
    var CharacterPosition=0;
    function StartScrolling() {
      document.title = ScrollMsg.substring(CharacterPosition, ScrollMsg.length) +
                       ScrollMsg.substring(0, CharacterPosition);
      CharacterPosition++;
      if(CharacterPosition > ScrollMsg.length) CharacterPosition=0;
      window.setTimeout("StartScrolling()",150);
    }
    StartScrolling();
  </script>
</head>
<body>
  <div class="container">
    <!-- Masthead -->
    <div class="masthead">
      <h3>
        <b>Employee Management System</b>
        <a href="logout.php" class="pull-right btn btn-black-gold btn-sm"><b>Logout</b></a>
      </h3>
      <nav>
        <ul class="nav nav-justified">
          <li><a href="employee_home.php">Employee</a></li>
          <li><a href="leave.php">Leave/s</a></li>
          <li><a href="employee_salary.php">Income</a></li>
        </ul>
      </nav>
    </div><br>

    <!-- Jumbotron -->
    <div class="jumbotron">
      <h1>Welcome <?php echo $_SESSION['username']; ?></h1>
      <h2>Now you can check your leave details, employee details, and salary</h2>             
    </div>

    <!-- Footer -->
    <footer class="footer">
      <p>&copy; 2026 <span style="color: #FFD700; font-weight: bold;">Genius English Academy</span></p>
    </footer>

    <!-- Colins Modal -->
    <div class="modal fade" id="colins" role="dialog">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" title="Close">&times;</button>
            <h3 align="center">You are logged in as <b><?php echo $_SESSION['username']; ?></b></h3>
          </div>
          <div class="modal-body">
            <div align="center">
              <a href="logout.php" class="btn btn-gold btn-block">Logout</a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- JS Scripts -->
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/dataTables.min.js"></script>

  <script>
    $(document).ready(function() {
      $('#myTable').DataTable();
      $("#myBtn").click(function() {
        $("#myModal").modal();
      });
    });
  </script>
</body>
</html>
