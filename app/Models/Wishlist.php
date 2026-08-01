<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cookie;

class Wishlist extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'session_id',
        'quantity'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function selectedOptions(): Collection
    {
        $optionIds = $this->variation?->variation_type_option_ids ?? [];

        if (empty($optionIds)) {
            return collect();
        }

        return VariationTypeOption::query()
            ->with('variationType')
            ->whereIn('id', $optionIds)
            ->get();
    }

    public function unitPrice(): float
    {
        // Product variation price
        if ($this->variation && $this->variation->price !== null) {
            return (float) $this->variation->price;
        }

        // Product discount
        if ($this->product && $this->product->hasDiscount()) {
            return (float) $this->product->offer_price;
        }

        // Normal product price
        if ($this->product) {
            return (float) $this->product->price;
        }

        // Card discount
        if ($this->card && $this->card->hasDiscount()) {
            return (float) $this->card->offer_price;
        }

        // Normal card price
        if ($this->card) {
            return (float) $this->card->price;
        }

        return 0;
    }
    public function totalPrice(): float
    {
        return round($this->unitPrice() * (int) $this->quantity, 2);
    }

    public function hasDiscount(): bool
    {
        if ($this->product) {
            return $this->product->hasDiscount();
        }

        if ($this->card) {
            return !is_null($this->card->offer_price);
        }

        return false;
    }

    public function scopeForCurrentCart(Builder $query): Builder
    {
        return $query->when(
            auth()->check(),
            fn (Builder $builder) => $builder
                ->where('user_id', auth()->id())
                ->orWhere('session_id', Cookie::get('wishlist_id')),

            fn (Builder $builder) => $builder
                ->where('session_id', Cookie::get('wishlist_id'))
        );
    }
}
