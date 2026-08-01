<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_cart_total',
        'usage_limit',
        'used_count',
        'expires_at',
        'is_active',
    ];

 // ─── Relationships ───────────────────────────────────────
    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    // ─── Validation ──────────────────────────────────────────
    public function isValid(float $cartTotal): bool
    {
        if (!$this->is_active) return false;
        if ($this->expires_at && now()->gt($this->expires_at)) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($this->min_cart_total && $cartTotal < $this->min_cart_total) return false;

        return true;
    }

    // ─── Check if already used by this user/session ──────────
    public function hasBeenUsedBy(?int $userId, ?string $sessionId): bool
    {
        return $this->usages()
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->exists();
    }

    // ─── Discount Calculation ────────────────────────────────
    public function calculateDiscount(float $cartTotal): float
    {
        if ($this->type === 'fixed') {
            return min($this->value, $cartTotal);
        }

        return round(($cartTotal * $this->value) / 100, 2);
    }
}
