<!DOCTYPE html>
<html>
<head>
    <title>cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2>Profile</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Discount</th>
                <th>GST</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
                <th>-</th>
            </tr>
        </thead>
        <tbody>
        @foreach($carts as $cart)
        <tr>
            <td>{{ $cart->id }}</td>
            <td>{{ $cart->product->product }}</td>
            <td>{{ $cart->product->category }}</td>
            <td>{{ $cart->product->price }}</td>
            <td>{{ $cart->product->discount }}%</td>
            <td>{{ $cart->product->gst }}%</td>
            <td>{{ $cart->quantity }}
            <td>{{ $cart->total }}</td>
           <td>
            
           @if($cart->order)
            @if($cart->order->status == 0)
                <span class="text-warning fw-bold">Waiting</span>
            @elseif($cart->order->status == 1)
                <span class="text-success fw-bold">Confirmed</span>
            @endif
            @else
            <form action="{{ route('place.order', $cart->id) }}" method="POST">
            @csrf
                <button type="submit" class="btn btn-success btn-sm">
                    Place Order
                </button>
            </form>
            @endif
             @if(!$cart->order)
            <td>
            <form action="{{ route('deletecart',$cart->id) }}" method="POST" style="display:inline;">
                @csrf 
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete?')">Delete</button>
            </form>
            </td>
            @endif
        </td>
        </tr>
        @endforeach
    </tbody>
    <a href="{{ route('logout') }}">Logout</a>
</table>
</div>
</body>
</html>