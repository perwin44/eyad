<?php

namespace App\Services;

use App\Models\CartItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

class CartService
{
    protected ?Collection $cart = null;

    public function getCart()
    {
        // ✅ Prevent duplicate calls in same request
        if ($this->cart !== null) {
            return $this->cart;
        }

        $this->cart = CartItem::query()
            ->forCurrentCart()
            ->with(['product', 'variation'])
            ->get();

        return $this->cart;
    }

    public function clearCache(): void
    {
        Cache::forget("cart_" . session()->getId());
    }

    public function getSummary(): array
    {
        $items = $this->getCart();

        return [
            'count' => $items->sum('quantity'),
            'total' => round(
                $items->sum(fn ($item) => $item->totalPrice()),
                2
            ),
        ];
    }
}