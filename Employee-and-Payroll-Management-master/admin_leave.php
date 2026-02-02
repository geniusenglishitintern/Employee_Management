<?php
// admin_leave.php

// Database configuration
$host = "localhost";
$user = "root";
$password = "";
$database = "payroll";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle approve/reject actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] == 'approve') {
        $update = $conn->query("UPDATE leave_details SET status='approved' WHERE id=$id");
        if (!$update) {
            echo "Error approving leave: " . $conn->error;
        }
    } elseif ($_GET['action'] == 'reject') {
        $update = $conn->query("UPDATE leave_details SET status='rejected' WHERE id=$id");
        if (!$update) {
            echo "Error rejecting leave: " . $conn->error;
        }
    }
}

// Fetch all leave requests
$result = $conn->query("
    SELECT ld.*, CONCAT(e.fname, ' ', e.lname) AS employee_name 
    FROM leave_details ld 
    JOIN employee e ON ld.emp_id = e.emp_id 
    ORDER BY ld.id DESC
");

if (!$result) {
    die("Error fetching leave requests: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Leave Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: white;
            color: #000;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: black;
            color: gold;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        a.back-button {
            color: gold;
            background-color: black;
            text-decoration: none;
            padding: 8px 15px;
            border: 2px solid gold;
            border-radius: 5px;
            font-weight: bold;
        }

        a.back-button:hover {
            background-color: gold;
            color: black;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: 30px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: gold;
            color: black;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #ffe599;
        }

        a.button {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-weight: bold;
        }

        a.approve {
            background-color: green;
        }

        a.reject {
            background-color: red;
        }
    </style>
</head>
<body>
    <header>
        <h2>Leave Requests</h2>
        <a class="back-button" href="index.php">Back</a>
    </header>

    <table>
        <tr>
            <th>ID</th>
            <th>Employee Name</th>
            <th>Leave Type</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['employee_name']}</td>
                    <td>{$row['leave_type']}</td>
                    <td>{$row['from_date']}</td>
                    <td>{$row['to_date']}</td>
                    <td>{$row['status']}</td>
                    <td>
                        <a class='button approve' href='admin_leave.php?action=approve&id={$row['id']}'>Approve</a>
                        <a class='button reject' href='admin_leave.php?action=reject&id={$row['id']}'>Reject</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No leave requests found</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>
