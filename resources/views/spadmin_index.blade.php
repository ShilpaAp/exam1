<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="text-align:center">
    <h1>Super Admin Dashboard</h1>
    <center><table border="2" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>User Id</th>
        <th>Product Id</th>
        <th>Cart Id</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    @foreach($orders as $order)
    @if($order->status == 0)
    <tr>
        <td>{{ $order->id }}</td>
        <td>{{ $order->user_id }}</td>
        <td>{{ $order->product_id }}</td>
        <td>{{ $order->cart_id }}</td>
        <td>{{ $order->status }}</td>
        <td>
            <form action="{{ route('confirm', $order->id) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="btn btn-success">Confirm Order</button>
            </form>
        </td>
    </tr>
    @endif
    @endforeach
</table>
<a href="{{ route('logout') }}">Logout</a>
</center>
</body>
</html>