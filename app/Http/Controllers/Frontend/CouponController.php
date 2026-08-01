<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $cartTotal = CartItem::forCurrentCart()
            ->get()
            ->sum(fn ($item) => $item->totalPrice());

        $coupon = Coupon::where('code', $request->code)->first();

        if (!$coupon) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid coupon'
            ], 404);
        }

        if (!$coupon->isValid($cartTotal)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Coupon is not valid'
            ], 422);
        }

        // ✅ Block double usage
        $userId    = auth()->id();
        $sessionId = session()->getId();

        if ($coupon->hasBeenUsedBy($userId, $sessionId)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You have already used this coupon'
            ], 422);
        }

        $discount = $coupon->calculateDiscount($cartTotal);

        // ✅ Record usage (user or guest session)
        CouponUsage::create([
            'coupon_id'  => $coupon->id,
            'user_id'    => $userId,
            'session_id' => $sessionId,
        ]);

        // ✅ Increment global used_count
        $coupon->increment('used_count');

        session([
            'coupon' => [
                'id'       => $coupon->id,
                'code'     => $coupon->code,
                'discount' => $discount,
            ]
        ]);

        return response()->json([
            'status'   => 'success',
            'discount' => $discount,
            'code'     => $coupon->code,
        ]);
    }

    public function remove(Request $request)
    {
        session()->forget('coupon');

        return response()->json([
            'status'  => 'success',
            'message' => 'Coupon removed',
        ]);
    }
}