<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="text-align:center">
    <h1>Edit Product</h1>
    <form action="{{ route('update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Product Name:</label>
        <input type="text" name="product" value="{{ $product->product }}" /><br><br>
        <label>Category:</label>
        <input type="text" name="category" value="{{ $product->category }}" /><br><br>
        <label>Quantity:</label>
        <input type="text" name="quantity" value="{{ $product->quantity }}" /><br><br>
        <label>Price:</label>
        <input type="text" name="price" value="{{ $product->price }}" /><br><br>
        <label>Description:</label>
        <input type="text" name="description" value="{{ $product->description }}" /><br><br>
        <label>Discount:</label>
        <input type="text" name="discount" value="{{ $product->discount }}" /><br><br>
        <label>Gst:</label>
        <input type="text" name="gst"  value="{{ $product->gst }}" /><br><br>
        <button type="submit">Update Product</button>
    </form>
</body>
</html>