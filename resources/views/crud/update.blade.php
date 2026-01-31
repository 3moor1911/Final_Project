<?php
include '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $id = $_GET['id'];
    // $name = $_GET['name'];
    // $price = $_GET['price'];
    // $image = $_GET['image'];

    $sql = "SELECT * FROM products WHERE id= '$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $sData = mysqli_fetch_assoc($result);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $uId = $_POST['update-id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    // $image = $_POST['n-image'];

    $uSql = "UPDATE `products` SET `name`='$name',`price`='$price',`image`='$image' WHERE id ='$uId'";
    $result = mysqli_query($conn, $uSql);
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
                <input type="hidden" name="update-id" value="<?php echo $sData['id'] ?>">
                <input type="text" name="name" value="<?php echo $sData['name'] ?>" placeholder="Enter New Name">
                <input type="number" name="price" value="<?php echo $sData['price'] ?>" placeholder="Enter New Price">
                <input type="file" name="n-image">

                <div class="modal-btns">
                    <button type="submit" name="submit_update" class="btn-save">SAVE CHANGES</button>
                    <a href="read.php" class="btn-cancel">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</body>

</html>