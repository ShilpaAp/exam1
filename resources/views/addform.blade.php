<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="text-align:center">
    <h1>Add New Product</h1>
    <form action="{{ route('add') }}" method="POST">
        @csrf
        <label>Product Name:</label>
        <input type="text" name="product" /><br><br>
        <label>Category:</label>
        <input type="text" name="category" /><br><br>
        <label>Quantity:</label>
        <input type="text" name="quantity" /><br><br>
        <label>Price:</label>
        <input type="text" name="price" /><br><br>
        <label>Description:</label>
        <input type="text" name="description" /><br><br>
        <label>Discount:</label>
        <input type="text" name="discount" /><br><br>
        <label>Gst:</label>
        <input type="text" name="gst" /><br><br>
        <button type="submit">Add Product</button>
    </form>
</body>
</html>