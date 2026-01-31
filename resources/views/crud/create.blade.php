<?php

include '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $sql = "INSERT INTO products(`name`, `price`, `image`) VALUES ('$name','$price','$image');";
    $result = mysqli_query($conn, $sql);
    header('location:read.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/crud.css">
</head>

<body>
    <div class="modal-overlay">
        <div class="modal-content">
            <h2>Edit Product</h2>
            <form action="read.php" method="post" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Enter New Name">
                <input type="number" name="price" placeholder="Enter New Price">
                <input type="file" name="image">

                <div class="modal-btns">
                    <button type="submit" name="submit_create" class="btn-save">SAVE CHANGES</button>
                    <a href="read.php" class="btn-cancel">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</body>

</html>