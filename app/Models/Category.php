<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    public function parent(): BelongsTo
    {
        return $this->belongsTo(related: Category::class, foreignKey: 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

public function department(): BelongsTo
{
    return $this->belongsTo(Department::class);
}
}
