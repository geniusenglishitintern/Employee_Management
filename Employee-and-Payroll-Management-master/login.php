<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Employee Management System</title>

<script>
var ScrollMsg="Employee Management System - ";
var CharacterPosition=0;
function StartScrolling(){
    document.title=ScrollMsg.substring(CharacterPosition)+ScrollMsg.substring(0,CharacterPosition);
    CharacterPosition++;
    if(CharacterPosition>ScrollMsg.length) CharacterPosition=0;
    setTimeout(StartScrolling,150);
}
StartScrolling();
</script>

<link href="assets/must.png" rel="shortcut icon">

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


/* UPPER LEFT TITLE */
.top-left-title {
    position: absolute;
    top: 20px;
    left: 20px;
    font-weight: bold;
    color: #D4AF37;
    font-size: 18px;
    font-family: 'Segoe UI', sans-serif;
}

/* TOP RIGHT EMPLOYEE BUTTON */
.employee-top-btn {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 10px 18px;
    background: #D4AF37;
    color: #000;
    text-decoration: none;
    font-weight: bold;
    border-radius: 4px;
}

.employee-top-btn:hover {
    background: #000;
    color: #D4AF37;
}

/* LOGIN BOX */
.login-box {
    background: #fff;
    width: 360px;
    padding: 35px;
    border-radius: 8px;
    box-shadow: 0 15px 40px rgba(0,0,0,.4);
    border-top: 6px solid #D4AF37;
}

/* TITLE */
.login-box h1 {
    text-align: center;
    color: #000;
    margin-bottom: 25px;
    font-weight: bold;
}

/* INPUTS */
.login-box input[type="text"],
.login-box input[type="password"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #000;
    border-radius: 4px;
    font-size: 14px;
}

.login-box input:focus {
    outline: none;
    border-color: #D4AF37;
    box-shadow: 0 0 5px rgba(212,175,55,.6);
}

/* SIGN IN BUTTON */
.login-box input[type="submit"] {
    width: 100%;
    padding: 12px;
    background: #000;
    color: #D4AF37;
    border: none;
    border-radius: 4px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

.login-box input[type="submit"]:hover {
    background: #D4AF37;
    color: #000;
}

/* FOOTER */
.login-footer {
    text-align: center;
    margin-top: 15px;
    font-size: 13px;
    color: #555;
}

.login-footer span {
    color: #D4AF37;
    font-weight: bold;
}
</style>
</head>

<body>

<!-- UPPER LEFT TITLE -->
<div class="top-left-title">
    The New Genius English Academy Crop.
</div>

<!-- EMPLOYEE LOGIN (TOP RIGHT) -->
<a href="employee_login.php" class="employee-top-btn">
    Employee Login
</a>

<?php
require_once "db.php";
session_start();

if (isset($_POST['username'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $connection->prepare(
        "SELECT * FROM user WHERE username = ? AND password = ?"
    );
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if ($adminResult->num_rows === 1) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    }

    echo "<script>alert('Invalid Username or Password');</script>";
}
?>

<div class="login-box">
    <form method="post">
        <h1>Admin Login</h1>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <input type="submit" value="Sign In">

        <div class="login-footer">
            <!-- &copy; <?php echo date("Y"); ?> -->
            <span>© 2026 Genius English Academy</span>
        </div>
    </form>
</div>

</body>
</html>
