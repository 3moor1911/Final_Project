<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email';";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['userName'] = $user['userName'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['valid login'] = 'Login Successfully';

        header("Location: home.php");
        exit();
    } else {
        $_SESSION['invalid login'] = 'Email or Password is incorrect';

        header("Location: login.php");
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="../css/login.css" />
</head>

<body>
    <div class="login-container">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div style="color: #ffee00ff; background: #ffee001f; padding: 10px; margin: 10px 0; font-weight: bold;">
                <?php
                echo $_SESSION['success_message'];
                unset($_SESSION['success_message']);
                ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['valid login'])): ?>
            <div style="color: green; background: #d4edda; padding: 10px; margin: 10px 0;">
                <?php
                echo $_SESSION['valid login'];
                unset($_SESSION['valid login']); // حذف الرسالة حتى لا تظهر مرة أخرى عند عمل refresh
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['invalid login'])): ?>
            <div style="color: #ffee00ff; background: #ffee001f; padding: 10px; margin: 10px 0; font-weight: bold;">
                <?php
                echo $_SESSION['invalid login'];
                unset($_SESSION['invalid login']);
                ?>
            </div>
        <?php endif; ?>

        <h2>Login</h2>
        <form action="login.php" method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="login-btn">Sign In</button>
            <div class="switch-link">
                Don't have an account? <a href="signup.php">Create One</a>
            </div>
        </form>
    </div>
</body>

</html>