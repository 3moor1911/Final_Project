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
            <h2>Create Product</h2>
            <form action="{{ route('product.store') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Enter New Name">
                <input type="number" name="price" placeholder="Enter New Price">
                <input type="file" name="image">

                <div class="modal-btns">
                    <button type="submit" name="submit_create" class="btn-save">SAVE CHANGES</button>
                </div>

            </form>
        </div>
    </div>
</body>

</html>