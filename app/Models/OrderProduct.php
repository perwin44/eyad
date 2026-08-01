<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    protected $fillable = [
    'order_id',
    'product_id',
    'product_name',
    'variants',
    'unit_price',
    'qty',
    'total',
];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function productVariations()
    {
        return $this->hasMany(ProductVariation::class, 'product_id', 'product_id');
    }
}
