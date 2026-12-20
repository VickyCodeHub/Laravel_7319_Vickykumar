
<!DOCTYPE html>
<html>
<head>
    <title>Product Form</title>
</head>
<body>

    <h2>Add Product</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>Product Name:</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Category:</label><br>
        <input type="text" name="category" required>
        <br><br>

        <label>Price:</label><br>
        <input type="number" name="price" step="0.01" required>
        <br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" required>
        <br><br>

        <label>Description:</label><br>
        <textarea name="description"></textarea>
        <br><br>

        <button type="submit">Submit Product</button>

    </form>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

</body>
</html>
