<!-- <?php
// <?php include("db.php");
// include("auth.php");

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//     $id       = isset($_POST['id']) ? intval($_POST['id']) : 0;
//     $emp_type = isset($_POST['emp_type']) ? trim($_POST['emp_type']) : '';
//     $division = isset($_POST['division']) ? trim($_POST['division']) : '';

//     if ($id > 0 && $emp_type != '' && $division != '') {

//         // Prepared statement to safely update employee
//         $stmt = mysqli_prepare($connection, "UPDATE employee SET emp_type = ?, division = ? WHERE emp_id = ?");
//         mysqli_stmt_bind_param($stmt, "ssi", $emp_type, $division, $id);

//         if (mysqli_stmt_execute($stmt)) {
//             echo "<script>
//                     alert('Employee successfully updated.');
//                     window.location.href='home_employee.php';
//                   </script>";
//         } else {
//             echo "<script>
//                     alert('Error updating employee: ".mysqli_error($connection)."');
//                     window.location.href='view_employee.php?emp_id=$id';
//                   </script>";
//         }

//         mysqli_stmt_close($stmt);

//     } else {
//         echo "<script>
//                 alert('Please fill all required fields.');
//                 window.location.href='view_employee.php?emp_id=$id';
//               </script>";
//     }

// } else {
//     header("Location: home_employee.php");
//     exit;
// }

// mysqli_close($connection);
?> -->




<?php
include("auth.php");
include("db.php");

if(isset($_POST['emp_id'])) {
    $emp_id = intval($_POST['emp_id']);
    $basic_pay = floatval($_POST['basic_pay']);
    $overtime = floatval($_POST['overtime']);
    $bonus = floatval($_POST['bonus']);

    $query = "UPDATE employee 
              SET basic_pay='$basic_pay', overtime='$overtime', bonus='$bonus' 
              WHERE emp_id='$emp_id'";
    mysqli_query($connection, $query);

    header("Location: home_salary.php"); // redirect back to table page
    exit;
}
?>
