<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariation extends Model
{
    protected $casts = [
        'variation_type_option_ids' => 'array',
    ];

    // ProductVariation.php
public function product(): BelongsTo
{
    return $this->belongsTo(Product::class);
}

public function options()
{
    return $this->belongsToMany(
        VariationTypeOption::class,
        'product_variation_option'
    );
}
}
