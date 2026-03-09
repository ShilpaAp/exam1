<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product',
        'category',
        'quantity',
        'price',
        'description',
        'discount',
        'gst'
    ];
}
