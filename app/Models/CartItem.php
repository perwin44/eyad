<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

class CartItem extends Model
{
     protected $fillable = [
        'product_id',
        'product_variation_id',
        'user_id',
        'session_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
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

    public function variation(): BelongsTo
    {
        return $this->belongsTo(ProductVariation::class, 'product_variation_id');
    }

    public function scopeForCurrentCart(Builder $query): Builder
    {
        return $query->when(
            auth()->check(),
            fn (Builder $builder) => $builder->where('user_id', auth()->id()),
            fn (Builder $builder) => $builder->where('session_id', session()->getId()),
        );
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


}
