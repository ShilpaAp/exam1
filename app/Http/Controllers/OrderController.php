<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function placeOrder($id)
    {
    $cart = Cart::findOrFail($id);

    Order::create([
        'user_id'    => $cart->user_id,
        'product_id' => $cart->product_id,
        'cart_id'    => $cart->id,
        'quantity'   => $cart->quantity,
        'total'      => $cart->total,
        'status'     => '0'
    ]);

    return redirect()->back()->with('success', 'Order placed');
    }

    public function confirm(Request $request,$id){
        $order = Order::findOrFail($id);
        $order->status = 1;   
        $order->save();

        $total_quantity = $order->product->quantity;
        $product_quantity = $order->quantity;
        $quantity = $total_quantity-$product_quantity;

        $order->product->quantity = $quantity;
        $order->product->save();

        return redirect()->route('superadmin')
                     ->with('success', 'Order confirmed successfully.');
    }
}

