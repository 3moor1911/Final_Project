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
            <a href="{{ route('product.create') }}" class="btn-add">
                <span>+</span> Add New Product
            </a>
            <a href="{{ route('product.truncate') }}" class="btn-empty">
                <span>+</span> Empty Table
            </a>
        </div>


        <form method="get">

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td><img src="{{ asset('storage/' . $product->image) }}" width="60"></td>
                        <td>
                            <form action="{{ route('product.store', $product->id) }}" method="POST">
                                @csrf
                                <a href="{{ route('product.delete', $product->id) }}" class="btn-cancel">Delete</a>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </form>


        @if(request()->has('edit_id'))
        <div class="modal-overlay" style="display: block;">
            <div class="modal-content">
                <h2 style="color:white">Edit Product</h2>
                <form action="{{ route('product.update', request('edit_id')) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" placeholder="Name" required>
                    <input type="number" name="price" placeholder="Price" required>
                    <input type="file" name="image">
                    <div class="modal-btns">
                        <button type="submit" class="btn-save">SAVE CHANGES</button>
                        <a href="{{ route('product.read') }}" class="btn-cancel">CANCEL</a>
                    </div>
                </form>
            </div>
        </div>
        @endif


        @if(request()->has('empty_new'))
        <div class="modal-overlay" style="display: block;">
            <div class="modal-content" style="text-align: center;">
                <h2 style="color:white">Are you sure?</h2>
                <p style="color: #ccc;">This will delete all products permanently.</p>
                <form action="{{ route('product.store') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-del" style="width: 100%;">YES, DELETE EVERYTHING</button>
                    <a href="{{ route('product.delete') }}" class="btn-cancel" style="display: block; margin-top: 10px;">NO, GO BACK</a>
                </form>
            </div>
        </div>
        @endif
    </div>
</body>

</html>