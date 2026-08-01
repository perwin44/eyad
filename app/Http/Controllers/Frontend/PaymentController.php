<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Department;
use App\Models\ShippingRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{

    public function paymentSuccess()
    {
        $departments = Department::with([]) // add relations if needed
            ->where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id')
            ->with(['children']) // preload
            ->withCount('children')
            ->where('active', 1)
            ->get();
        return view('frontend.pages.payment-success',compact('departments','parents'));
    }
public function checkOutFormSubmit(Request $request)
{
    $request->validate([
        'first_name'         => ['required', 'string'],
        'last_name'          => ['required', 'string'],
        'address'            => ['required', 'string'],
        'city'               => ['required', 'string'],
        'country'            => ['required', 'string'],
        'mobile'             => ['required', 'string'],
        'email'              => ['required', 'email'],
        'shipping_method_id' => ['required', 'integer'],
        'payment_method'     => ['required', 'string'],
    ]);

    $cartItems = CartItem::forCurrentCart()
        ->with('product', 'variation')
        ->get();

    if ($cartItems->isEmpty()) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Cart is empty'
        ]);
    }

    // Stock validation before doing anything
    foreach ($cartItems as $item) {
        $available = $item->variation
            ? $item->variation->quantity
            : $item->product->quantity;

        if ($available < $item->quantity) {
            return response()->json([
                'status'  => 'error',
                'message' => "Not enough stock for \"{$item->product->title}\". Only {$available} left."
            ]);
        }
    }

    $shippingMethod = ShippingRule::findOrFail($request->shipping_method_id);

    $subtotal = $cartItems->sum(fn ($item) => $item->totalPrice());
    $coupon   = session('coupon');
    $discount = $coupon['discount'] ?? 0;
    $total    = $subtotal - $discount + $shippingMethod->cost;

    DB::beginTransaction();

    try {

        $order = Order::create([
            'invoice_id'     => 'INV-' . time() . '-' . strtoupper(Str::random(4)),
            'user_id'        => auth()->id(),
            'session_id'     => auth()->check() ? null : session()->getId(),
            'sub_total'      => $subtotal,
            'amount'         => $total,
            'product_qty'    => $cartItems->sum('quantity'),
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'order_status'   => 'pending',
            'shipping_method'=> $shippingMethod->name,
            'shipping_cost'  => $shippingMethod->cost,
            'first_name'     => $request->first_name,
            'last_name'      => $request->last_name,
            'email'          => $request->email,
            'mobile'         => $request->mobile,
            'country'        => $request->country,
            'city'           => $request->city,
            'address'        => $request->address,
        ]);

        foreach ($cartItems as $item) {

        $variants = [];

        if ($item->variation) {
            $variants = $item->selectedOptions()
                ->map(fn ($opt) => $opt->name)
                ->toArray();
        }

        OrderProduct::create([
            'order_id'     => $order->id,
            'product_id'   => $item->product_id,
            'product_name' => $item->product->title,
            'variants'     => !empty($variants) ? json_encode($variants) : null,
            'unit_price'   => $item->unitPrice(),
            'qty'          => $item->quantity,
            'total'        => $item->totalPrice(),
        ]);

        // Update stock — variation or product
        if ($item->variation) {
            $variation = $item->variation;
            $variation->quantity = $variation->quantity - $item->quantity;
            if (!$variation->save()) {
                Log::error('Variation quantity could not be updated', [
                    'variation' => $variation->toArray()
                ]);
                throw new \Exception('Variation quantity could not be updated');
            }
        } else {
            $product = $item->product;
            $product->quantity = $product->quantity - $item->quantity;
            if (!$product->save()) {
                Log::error('Product quantity could not be updated', [
                    'product' => $product->toArray()
                ]);
                throw new \Exception('Product quantity could not be updated');
            }
        }
    }
        // Create transaction record
        \App\Models\Transaction::create([
            'order_id'       => $order->id,
            'transaction_id' =>  'TRA-' . time() . '-' . strtoupper(Str::random(4)), 
            'payment_method' => $request->payment_method,
            'amount'         => $total,
        ]);

        CartItem::forCurrentCart()->delete();

        session()->forget(['coupon', 'shipping_method']);

        DB::commit();

        return response()->json([
            'status'       => 'success',
            'redirect_url' => route('payment.success', $order->id)
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage()
        ]);
    }
}



}