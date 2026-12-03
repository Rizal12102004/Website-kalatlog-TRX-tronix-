<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Order extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'product_id',
        'quantity',
        'custom_description',
        'status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}