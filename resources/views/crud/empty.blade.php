<?php
session_start();
include "../config.php";

if (isset($_POST['confirm_empty'])) {
    // 1. التأكد أن الشخص مسجل دخول أصلاً
    if (!isset($_SESSION['user_id'])) {
        die("غير مسموح لك بالتواجد هنا");
    }

    $pass_input = $_POST['password'];
    $current_user_id = $_SESSION['user_id'];

    // 2. جلب باسورد الشخص ده من الداتا بيز
    $sql = "SELECT password FROM users WHERE id = '$current_user_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    // 3. التحقق
    if ($row && password_verify($pass_input, $row['password'])) {
        // لو صح.. امسح
        mysqli_query($conn, "TRUNCATE TABLE products");
        header("Location: read.php?msg=success");
    } else {
        // لو غلط.. ارجع مع تنبيه
        header("Location: read.php?msg=wrong_pass");
    }
    exit();
}