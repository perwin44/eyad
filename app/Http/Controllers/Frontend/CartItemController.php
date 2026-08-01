<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Department;
use App\Models\Product;
use App\Models\ShippingRule;
use App\Services\CartService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;

class CartItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $departments = Department::where('active', 1)
            ->get();
        $parents = Category::whereNull('parent_id') // ONLY parents
            ->withCount('children') // count children (e.g. Sony Headsets)
            ->where('active', 1)
            ->get();

        $userId = auth()->id();
        $sessionId = session()->getId();

        // Get cart items
        $cartItems = CartItem::with('product.category','product.department','variation','card')
            ->when($userId, function ($query) use ($userId) {
                $query->where('user_id', $userId);
            }, function ($query) use ($sessionId) {
                $query->where('session_id', $sessionId);
            })
            ->get();

        // If empty
        if ($cartItems->count() === 0) {
            NotificationService::ERROR('Cart is empty');
            return redirect()->route('home');
        }

        // Calculate total
        $mainCartTotal = round($cartItems->sum(fn (CartItem $cartItem): float => $cartItem->totalPrice()), 2);

        // ✅ Clear coupon session if cart is empty
        $cartItems = CartItem::forCurrentCart()->get();

        if ($cartItems->isEmpty()) {
            session()->forget('coupon');
        }
        
        $shippingMethods = ShippingRule::where('status', 1)->get();

        return view('frontend.pages.cart',compact('departments','parents','cartItems','mainCartTotal','shippingMethods'));
    }
    
    public function store(Request $request, string $id): JsonResponse
    {

     // ✅ FIRST: check type
    if ($request->type === 'card') {

        $card = Card::findOrFail($id);

        if ($card->quantity < 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Out of stock'
            ], 422);
        }

        // ❗ IMPORTANT: your DB structure is product-based
        // so we store card separately (or fake product_id)

        CartItem::create([
            
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : session()->getId(),
            'quantity' => 1,
            'card_id' => $card->id, // 👈 ADD THIS COLUMN
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Card added to cart'
        ]);
    }

        
        $validated = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1'],
            'variation_option_ids' => ['nullable', 'array'],
            'variation_option_ids.*' => ['integer'],
        ]);

        $product = Product::query()
            ->with(['variations'])
            ->published()
            ->whereKey($id)
            ->first();

        if (! $product) {
            throw ValidationException::withMessages([
                'item' => 'Item not found or not approved.',
            ]);
        }

        $quantity = (int) ($validated['qty'] ?? 1);
        $optionIds = array_values(array_unique(array_map('intval', $validated['variation_option_ids'] ?? [])));
        $variation = null;


        if (!empty($optionIds)) {

            $optionIds = array_map('intval', $optionIds);
            sort($optionIds);

            $variation = $product->variations->first(function ($v) use ($optionIds) {

                $ids = $v->variation_type_option_ids;

                if (is_string($ids)) {
                    $ids = json_decode($ids, true) ?? [];
                }

                $ids = array_map('intval', (array) $ids);
                sort($ids);

                return $ids == $optionIds;
            });
        }

        $availableStock = $variation?->quantity ?? $product->quantity;
        if ($availableStock !== null && $availableStock < $quantity) {
            return response()->json([
                'status' => 'error',
                'message' => __('Not enough stock'),
            ], 422);
        }

        $existingItem = $this->cartItemsQuery()
            ->where('product_id', $product->id)
            ->where('product_variation_id', $variation?->id)
            ->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $quantity;

            if ($availableStock !== null && $newQuantity > $availableStock) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('Not enough stock'),
                ], 422);
            }

            $existingItem->update([
                'quantity' => $newQuantity,
            ]);
        } else {
            CartItem::query()->create([
                'product_id' => $product->id,
                'product_variation_id' => $variation?->id,
                'user_id' => auth()->id(),
                'session_id' => auth()->check() ? null : session()->getId(),
                'quantity' => $quantity,
            ]);
        }

        app(CartService::class)->clearCache();

        $summary = app(CartService::class)->getSummary();

        

        return response()->json([
            'status' => 'success',
            'message' => __('Item added to cart'),
            'cart_count' => $summary['count'],
            'cart_total' => $summary['total'],
        ]);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    function destroy(string $id)
    {
        $userId = auth()->id();
        $sessionId = session()->getId();

        if (!CartItem::where('id', $id)
            ->when($userId, fn($q) => $q->where('user_id', $userId),
                fn($q) => $q->where('session_id', session()->getId()))
            ->exists()) {

            return response()->json([
                'status' => 'error',
                'message' => __('Item not found in cart')
            ], 400);
        }

        CartItem::where('id', $id)
            ->when($userId, function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }, function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId);
            })
            ->delete();

        NotificationService::UPDATED('Item removed from cart');

        app(CartService::class)->clearCache();

        $summary = app(CartService::class)->getSummary();

        return response()->json([
            'status' => 'success',
            'message' => __('Item removed from cart'),
            'cart_count' => $summary['count'],
            'cart_total' => $summary['total'],
        ]);
    }

    /** Update product quantity */
    public function updateProductQty(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'rowId' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem = $this->cartItemsQuery()
            ->with(['product', 'variation'])
            ->whereKey($validated['rowId'])
            ->first();

        if (! $cartItem) {
            return response()->json([
                'status' => 'error',
                'message' => __('Cart item not found'),
            ], 404);
        }

        $quantity = (int) $validated['quantity'];
        $availableStock = $cartItem->variation?->quantity ?? $cartItem->product?->quantity;

        if ($availableStock !== null && $availableStock < $quantity) {
            return response()->json([
                'status' => 'error',
                'message' => __('Not enough stock'),
            ], 422);
        }

        $cartItem->update([
            'quantity' => $quantity,
        ]);

        app(CartService::class)->clearCache();

        $summary = app(CartService::class)->getSummary();

        return response()->json([
            'status' => 'success',
            'message' => __('Updated successfully'),
            'product_total' => (float) $cartItem->fresh()->totalPrice(),
            'cart_total' => (float) $summary['total'],
            'count' => $summary['count'], // ✅ ADD THIS
        ]);
    }

    private function cartItemsQuery(): Builder
    {
        return CartItem::query()->forCurrentCart();
    }

    private function cartSummary(): array
    {
        $cartItems = $this->cartItemsQuery()
            ->with(['product', 'variation'])
            ->get();

        return [
            'count' => $cartItems->sum('quantity'),
            'total' => round($cartItems->sum(fn (CartItem $cartItem): float => $cartItem->totalPrice()), 2),
        ];
    }



}


