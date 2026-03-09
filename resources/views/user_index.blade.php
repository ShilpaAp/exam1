<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('table tr').forEach(row => {

        const qty = row.querySelector('.quantity');
        const price = row.querySelector('.price');
        const discount = row.querySelector('.discount');
        const gst = row.querySelector('.gst');
        const total = row.querySelector('.total');

        if (qty) {

            function calculateTotal() {

                let q = parseInt(qty.value) || 1;
                let p = parseFloat(price.textContent) || 0;
                let d = parseFloat(discount.textContent) || 0;
                let g = parseFloat(gst.textContent) || 0;

                let subtotal = q * p;
                let discountAmount = subtotal * (d / 100);
                let afterDiscount = subtotal - discountAmount;
                let gstAmount = afterDiscount * (g / 100);
                let finalTotal = afterDiscount + gstAmount;

                total.textContent = finalTotal.toFixed(2);
            }

            qty.addEventListener('input', calculateTotal);
            calculateTotal();
        }

        // BEFORE FORM SUBMIT → copy values
        const form = row.querySelector('form');

        if (form) {
            form.addEventListener('submit', function () {

                form.querySelector('.qty-hidden').value =
                    row.querySelector('.quantity').value;

                form.querySelector('.total-hidden').value =
                    row.querySelector('.total').textContent;
            });
        }

    });

});
</script>
<body style="text-align:center">
    <h1>User Dashboard</h1>
    <button><a href=" {{ route('profile') }} ">Profile</a></button><br><br>
    <center><table border="2" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Category</th>
        <th>Price</th>
        <th>Description</th>
        <th>Stock</th>
        <th>Discount</th>
        <th>GST</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    @foreach($products as $product)
    <tr>
    <td>{{ $product->id }}</td>
    <td>{{ $product->product }}</td>
    <td>{{ $product->category }}</td>
    <td class="price">{{ $product->price }}</td>
    <td>{{ $product->description }}</td>
    <td>
    @if($product->quantity==0)
    <span class="text-danger fw-bold">Out Of Stock</span>
    @else
    {{ $product->quantity }}
    @endif
    </td>
    <td class="discount">{{ $product->discount }}%</td>
    <td class="gst">{{ $product->gst }}%</td>

    <td>
        <input type="number" class="form-control quantity"
               value="0" min="0" max="{{ $product->quantity }}">
    </td>

    <td class="total">{{ $product->price }}</td>

    <td>
        <form action="{{ route('addcart', $product->id) }}" method="POST">
            @csrf

            <!-- hidden values sent to controller -->
            <input type="hidden" name="quantity" class="qty-hidden">
            <input type="hidden" name="total" class="total-hidden">

            <button type="submit" class="btn btn-success btn-sm">
                Add to Cart
            </button>
        </form>
    </td>
    </tr>
    @endforeach
</table>
<a href="{{ route('logout') }}">Logout</a>
</center>
</body>
</html>