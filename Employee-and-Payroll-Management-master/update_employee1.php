<?php
// Include database connection and authentication
include("db.php");
include("auth.php");

// Get employee ID from session
$emp_id = $_SESSION['emp_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get POST variables safely
    $city    = isset($_POST['city']) ? $_POST['city'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $zip     = isset($_POST['zip']) ? $_POST['zip'] : ''; // optional, only if column exists
    $country = isset($_POST['country']) ? $_POST['country'] : '';
    $contact = isset($_POST['contact']) ? $_POST['contact'] : '';
    $email   = isset($_POST['email']) ? $_POST['email'] : '';

    // Check if the 'zip' column exists in the table
    $zipColumnExists = false;
    $checkColumn = mysqli_query($connection, "SHOW COLUMNS FROM employee LIKE 'zip'");
    if (mysqli_num_rows($checkColumn) > 0) {
        $zipColumnExists = true;
    }

    // Build SQL query dynamically
    $fields = "address=?, contact=?, email=?, city=?, country=?";
    if ($zipColumnExists) {
        $fields .= ", zip=?";
    }

    $sql = "UPDATE employee SET $fields WHERE emp_id=?";

    // Prepare statement
    if ($stmt = mysqli_prepare($connection, $sql)) {
        if ($zipColumnExists) {
            mysqli_stmt_bind_param($stmt, "ssssssi", $address, $contact, $email, $city, $country, $zip, $emp_id);
        } else {
            mysqli_stmt_bind_param($stmt, "sssssi", $address, $contact, $email, $city, $country, $emp_id);
        }

        // Execute query
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                    alert('Employee successfully updated.');
                    window.location.href='employee_home.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Update failed. Please try again.');
                  </script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>
                alert('Database error. Please try again later.');
              </script>";
    }
}
?>

