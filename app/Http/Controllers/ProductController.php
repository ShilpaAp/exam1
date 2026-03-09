<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;

class ProductController extends Controller
{

    public function showadd(){
        return view('addform');
    }

    public function add(Request $request){
        $request->validate([
            'product' => 'required',
            'category' => 'required',
            'quantity' => 'required',
            'price' => 'required',
            'description' => 'required',
            'discount' => 'required',
            'gst' => 'required',
        ]);
        Product::create([
            'product' => $request->product,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'description' => $request->description,
            'discount' => $request->discount,
            'gst' => $request->gst,
        ]);
        return redirect()->route('adminindex')->with('success','Registation successful');
    }

    public function adminindex() {
        $products = Product::all();
        return view('admin_index',compact('products'));
    }

    public function superadmin() {
        $orders = Order::all();
        return view('spadmin_index',compact('orders'));
    }

    public function userindex() {
        $products = Product::all();
        return view('user_index',compact('products'));
    }

     public function edit($id){
        $product = Product::findOrFail($id);
        return view('edit', compact('product'));
    }

    public function update(Request $request, $id){
        $request->validate([
           'product' => 'required',
            'category' => 'required',
            'quantity' => 'required',
            'price' => 'required',
            'description' => 'required',
            'discount' => 'required',
            'gst' => 'required',
        ]);
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('adminindex')->with('success','product updated successfully. ');
    }

     public function delete(Request $request, $id){
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('adminindex')->with('success','product deleted successfully. ');
    }

    public function addcart(Request $request, $id)
    {
        $request->validate([
           'quantity' => 'required',
            'total' => 'required',
        ]);

        $products = Product::findOrFail($id);

        Cart::create([
        'user_id'    => session('loginId'),
        'product_id' => $products->id,
        'quantity'   => $request->quantity,
        'total'      => $request->total
    ]);

    return redirect()->route('addtocart')->with('success','product deleted successfully. ');
    }

   public function addtocart(Request $request)
    {
        $user_id = session('loginId');
        $carts = Cart::with('order')
            ->where('user_id', $user_id)
            ->get();
        return view('addcart', compact('carts'));
    }

    public function profile(Request $request)
    {
        $user_id = session('loginId');
        $carts = Cart::with('order')
            ->where('user_id', $user_id)
            ->get();
        return view('profile',compact('carts'));
    }

     public function deletecart(Request $request, $id){
        $cart = Cart::findOrFail($id);
        $cart->delete();
        return redirect()->route('profile')->with('success','product deleted successfully. ');
    }
    
}

?>