<?php
include '../config.php';

if($_SERVER['REQUEST_METHOD'] == 'GET'){

    $id =$_GET['id'];
    $delSql = "DELETE  FROM products WHERE id = '$id'";
    mysqli_query($conn,$delSql);
    header('Location: read.php');
    exit();
}
?>