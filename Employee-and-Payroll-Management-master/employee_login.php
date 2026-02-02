<?php
session_start();
require_once "db.php"; // Database connection
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Employee Login</title>

<style>
body {
    margin: 0;
    height: 100vh;
    background-image: url('uploads/bar.jpg');
    background-size: cover;      /* Makes the image cover the entire background */
    background-position: center; /* Centers the image */
    background-repeat: no-repeat;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}


.back-top-link {
    position: absolute;
    top: 20px;
    right: 20px;
    text-decoration: none;
    font-weight: bold;
    color: #D4AF37;
    background: #000;
    padding: 8px 14px;
    border-radius: 4px;
}

.back-top-link:hover {
    background: #D4AF37;
    color: #000;
}

.login-box {
    background: #fff;
    width: 360px;
    padding: 35px;
    border-radius: 8px;
    box-shadow: 0 15px 40px rgba(0,0,0,.4);
    border-top: 6px solid #D4AF37;
}

.login-box h1 {
    text-align: center;
    margin-bottom: 25px;
}

.login-box input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #000;
    border-radius: 4px;
}

.login-box input[type="submit"] {
    background: #000;
    color: #D4AF37;
    font-weight: bold;
    cursor: pointer;
}

.login-box input[type="submit"]:hover {
    background: #D4AF37;
    color: #000;
}

.login-footer {
    text-align: center;
    font-size: 13px;
    color: #D4AF37;
    font-weight: bold;
}
</style>
</head>

<body>

<a href="login.php" class="back-top-link">← Back to Admin Login</a>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare SQL statement to prevent SQL injection
    $stmt = $connection->prepare(
        "SELECT emp_id, username, password FROM employee WHERE username = ? LIMIT 1"
    );

    if (!$stmt) {
        die("SQL Error: " . $connection->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Secure password verification
        if (password_verify($password, $row['password'])) {
            $_SESSION['employee_logged_in'] = true;
            $_SESSION['emp_id'] = $row['emp_id'];
            $_SESSION['username'] = $row['username'];

            header("Location: employee_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid Username or Password');</script>";
        }
    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }

    $stmt->close();
}
?>

<div class="login-box">
    <form method="post">
        <h1>Employee Login</h1>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <input type="submit" value="Sign In">

        <div class="login-footer">
            © 2026 Genius English Academy
        </div>
    </form>
</div>

</body>
</html>
