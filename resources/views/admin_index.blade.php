<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body style="text-align:center">
    <h1>Admin Dashboard</h1>
    <button><a href=" {{ route('showadd') }} ">Add Product</a></button><br><br>
    <center><table class=" table-bordered" border="2" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Description</th>
        <th>Discount</th>
        <th>GST</th>
        <th>Action</th>
    </tr>
    @foreach($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->product }}</td>
        <td>{{ $product->category }}</td>
        <td>
        @if($product->quantity==0)
            <span class="text-danger fw-bold">Out Of Stock</span>
        @elseif($product->quantity<=5)
            <span class="text-warning fw-bold">Low Stock</span>
            {{ $product->quantity }}
        @else
            {{ $product->quantity }}
        @endif
        </td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->description }}</td>
        <td>{{ $product->discount }}</td>
        <td>{{ $product->gst }}</td>
        <td>
            <a href="{{ route('edit', $product->id) }}">Edit</a>
            <form action="{{ route('delete',$product->id) }}" method="POST" style="display:inline;">
                @csrf 
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
<a href="{{ route('logout') }}">Logout</a>
</center>
</body>
</html>