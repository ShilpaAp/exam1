<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $fillable = [
        'user_id',
        'product_id',
        'cart_id',
        'quantity',
        'total',
        'status',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);   
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
