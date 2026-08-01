<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Department;
use App\Models\ShippingRule;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $departments = Department::where('active', 1)->get();

        $parents = Category::whereNull('parent_id')
            ->withCount('children')
            ->where('active', 1)
            ->get();

        // ✅ user may be null (guest allowed)
        $user = auth()->user();

        $cartItems = CartItem::forCurrentCart()
            ->with('product.category', 'product.department', 'variation')
            ->get();

        if ($cartItems->count() === 0) {
            NotificationService::ERROR('Cart is empty');
            return redirect()->route('home');
        }

        $cartSubtotal = round($cartItems->sum(fn ($item) => $item->totalPrice()), 2);

        $shippingMethods = ShippingRule::where('status', 1)->get();

        // ✅ SESSION SHIPPING (works for guest + auth)
        $sessionShipping = session('shipping_method');

        $selectedShippingId = $sessionShipping['id'] ?? null;
        $shippingCost = (float) ($sessionShipping['cost'] ?? 0);

        // ✅ COUPON SESSION
        $coupon = session('coupon');
        $couponDiscount = $coupon ? (float) $coupon['discount'] : 0;

        $mainCartTotal = $cartSubtotal;

        $cartTotal = round($cartSubtotal - $couponDiscount + $shippingCost, 2);

        return view('frontend.pages.checkout', compact(
            'departments',
            'parents',
            'cartItems',
            'shippingMethods',
            'cartSubtotal',
            'shippingCost',
            'cartTotal',
            'mainCartTotal',
            'user',
            'selectedShippingId',
            'couponDiscount'
        ));
    }
    
    public function checkOutFormSubmit(Request $request)
    {
    $request->validate([
        'shipping_method_id' => ['required', 'integer'],
    ]);

    $shippingMethod = ShippingRule::findOrFail($request->shipping_method_id);
    if($shippingMethod){
        Session::put('shipping_method', [
                'id' => $shippingMethod->id,
                'name' => $shippingMethod->name,
                'type' => $shippingMethod->type,
                'cost' => $shippingMethod->cost
        ]);
    }
    

    return response(['status' => 'success', 'redirect_url' => route('checkout.index')]);
    }
}
