

<?php
include '../config.php';
// Update Form
if (isset($_POST['submit_update'])) {
    $id = $_POST['update_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    // Image
    if (!empty($_FILES['new_image']['name'])) {
        $img = "../images/" . $_FILES['new_image']['name'];
        move_uploaded_file($_FILES['new_image']['tmp_name'], $img);
        $sql = "UPDATE products SET name='$name', price='$price', image='$img' WHERE id=$id";
    } else {
        $sql = "UPDATE products SET name='$name', price='$price' WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    header("Location: read.php");
    exit();
}

// Create Form
if (isset($_POST['submit_create'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    // Image
    if (!empty($_FILES['product_image']['name'])) {
        $img = "../images/" . $_FILES['product_image']['name'];
        move_uploaded_file($_FILES['product_image']['tmp_name'], $img);
        $sql = "INSERT INTO products(`name`, `price`, `image`) VALUES ('$name','$price','$img');";
    }
    mysqli_query($conn, $sql);
    header("Location: read.php");
    exit();
}

// Empty Form
if (isset($_POST['delete_all'])) {
    $sql = "TRUNCATE TABLE products";
    mysqli_query($conn, $sql);
    header("Location: read.php");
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
    <a href="../home.php">Back</a>
    <h1 style="text-align: center; color:aliceblue">Crud</h1>
    <div class="table-container">
        <div class="table-header">
            <h3>Products Details</h3>
            <a href="read.php?add_new=true" class="btn-add">
                <span>+</span> Add New Product
            </a>
            <a href="read.php?empty_new=true" class="btn-empty">
                <span>+</span> Empty Table
            </a>
        </div>
        <form method="get">

            <table>
                <tr>
                    <th class="h-id">id</th>
                    <th class="h-n">name</th>
                    <th class="h-p">price</th>
                    <th class="h-i">image</th>
                    <th class="action">Action</th>
                </tr>

                <?php

                include '../config.php';

                if ($_SERVER['REQUEST_METHOD'] == 'GET') {

                    $sql = "SELECT * FROM products;";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                            echo "<tr>
        <td class='id'>" . $data['id'] . "</td>
        <td class='name'>" . $data['name'] . "</td>
        <td class='price'>" . $data['price'] . "$" . "</td>
        <td class='image'>
            <img src='../../images/" . $data['image'] . "' width='60' style='border-radius: 5px;'>
        </td>
        <td class='btns'>
            <a href='read.php?edit_id=" . $data['id'] . "' class='btn-up'>Update</a>
            <a href='delete.php?id=" . $data['id'] . "' class='btn-del'>Delete</a>
        </td>
      </tr>";
                        }
                    }
                }


                ?>
            </table>
        </form>
</body>

</html>

<?php
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
?>
    <div class="modal-overlay">
        <div class="modal-content">
            <h2 style="color:white">Edit Product</h2>
            <form action="read.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                <input type="number" name="price" value="<?php echo $row['price']; ?>" required>
                <input type="file" name="new_image">
                <br><br>
                <div class="modal-btns">
                    <button type="submit" name="submit_update" class="btn-save">SAVE CHANGES</button>
                    <a href="read.php" class="btn-cancel">CANCEL</a>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<?php
// التحقق من وجود إشارة الإضافة في الرابط
if (isset($_GET['add_new'])) { ?>
    <div class="modal-overlay">
        <div class="modal-content">
            <h2 style="color:white">Add New Product</h2>
            <form action="read.php" method="POST" enctype="multipart/form-data">

                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" name="price" placeholder="Product Price" required>

                <label style="color: #ccc; font-size: 12px; display: block; margin-bottom: 5px;">Product Image:</label>
                <input type="file" name="product_image" required>

                <div class="modal-btns">
                    <button type="submit" name="submit_create" class="btn-save">ADD PRODUCT</button>
                    <a href="read.php" class="btn-cancel">CANCEL</a>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<?php if (isset($_GET['empty_new'])) { ?>
    <div class="modal-overlay">
        <div class="modal-content" style="text-align: center;">
            <h2 style="color:white">Are you sure?</h2>
            <p style="color: #ccc; margin-bottom: 20px;">This will delete all products permanently.</p>
            <form method="POST">
                <input type="password" name="password" style="width: 100%;padding: 12px;margin-bottom: 20px;border: 1px solid #444;border-radius: 8px;background: #1a1a1a;color: #fff;box-sizing: border-box;transition: 0.3s;" placeholder="Enter Password" required>
                <button type="submit" name="delete_all" class="btn-del" style="width: 100%;">
                    YES, DELETE EVERYTHING
                </button>
                <a href="read.php" class="btn-cancel" style="display: block; margin-top: 10px;">NO, GO BACK</a>
            </form>
        </div>
    </div>
<?php } ?>