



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