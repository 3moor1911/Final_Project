<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userName = $_POST['userName'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check_sql = "SELECT * FROM users WHERE email ='$email'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error_message'] = "Sorry, this email already exists.";
        header("Location: signup.php");
        exit();
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (userName, email, password) VALUES ('$userName', '$email', '$hash')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['success_message'] = "User Registered Successfully";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Database Error, please try again.";
            header("Location: signup.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Signup</title>
    <link rel="stylesheet" href="../css/signup.css" />

</head>

<body>
    <div class="login-container">

        <?php if (isset($_SESSION['error_message'])): ?>
            <div style="color: #ffee00ff; background: #ffee001f; padding: 10px; margin: 10px 0; font-weight: bold;">
                <?php
                echo $_SESSION['error_message'];
                unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success_message'])): ?>
            <div style="color: #ffee00ff; background: #ffee001f; padding: 10px; margin: 10px 0; font-weight: bold;">
                <?php
                echo $_SESSION['success_message'];
                unset($_SESSION['success_message']);
                ?>
            </div>
        <?php endif; ?>

        <h2>Create Account</h2>
        <form action="signup.php" method="POST">
            <div class="input-group">
                <input type="text" name="userName" placeholder="Full Name" required>
            </div>
            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="login-btn">Register Now</button>
            <div class="switch-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </form>
    </div>
</body>

</html>