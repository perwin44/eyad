<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Department;
use App\Models\ShippingRule;
use App\Models\Wishlist;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class WishlistController extends Controller
{
    /**
     * Get or create persistent wishlist ID from cookie
     */
    private function getWishlistId()
    {
        $wishlistId = Cookie::get('wishlist_id');

        if (! $wishlistId) {
            $wishlistId = (string) Str::uuid();

            // store cookie for 1 year
            Cookie::queue('wishlist_id', $wishlistId, 60 * 24 * 365);
        }

        return $wishlistId;
    }

    /**
     * Wishlist page
     */
    public function index()
    {
        $departments = Department::where('active', 1)->get();

        $parents = Category::whereNull('parent_id')
            ->with(['children'])
            ->withCount('children')
            ->where('active', 1)
            ->get();

        $wishlistId = $this->getWishlistId();

        $wishlistProducts = Wishlist::with([
                'product.department',
                'product.category',
            ])
            ->when(Auth::check(), function ($query) use ($wishlistId) {
                $query->where('user_id', Auth::id())
                    ->orWhere('session_id', $wishlistId);
            }, function ($query) use ($wishlistId) {
                $query->where('session_id', $wishlistId);
            })
            ->forCurrentCart()
            ->orderByDesc('id')
            ->get();

             // Calculate total
        $wishlistTotal = round(
            $wishlistProducts->sum(fn (Wishlist $item): float => $item->totalPrice()),
            2
        );

        // ✅ Clear coupon session if cart is empty
        $wishlistProducts = Wishlist::forCurrentCart()->get();

        if ($wishlistProducts->isEmpty()) {
            session()->forget('coupon');
        }

            $shippingMethods = ShippingRule::where('status', 1)->get();

        return view('frontend.pages.wishlist', compact(
            'wishlistProducts',
            'departments',
            'parents',
            'shippingMethods',
            'wishlistTotal'
        ));
    }

    /**
     * Add product to wishlist
     */
    public function addToWishlist(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
        ]);

        $wishlistId = $this->getWishlistId();

        $exists = Wishlist::where('product_id', $request->id)
            ->when(Auth::check(), function ($query) use ($wishlistId) {
                $query->where('user_id', Auth::id())
                    ->orWhere('session_id', $wishlistId);
            }, function ($query) use ($wishlistId) {
                $query->where('session_id', $wishlistId);
            })
            ->exists();

        if ($exists) {
            return response([
                'status' => 'error',
                'message' => 'The product is already in wishlist!',
            ]);
        }

        Wishlist::create([
            'product_id' => $request->id,
            'user_id'    => Auth::check() ? Auth::id() : null,
            'session_id' => Auth::check() ? null : $wishlistId,
            'quantity' => 1,
        ]);

        $count = Wishlist::when(Auth::check(), function ($query) use ($wishlistId) {
                $query->where('user_id', Auth::id())
                    ->orWhere('session_id', $wishlistId);
            }, function ($query) use ($wishlistId) {
                $query->where('session_id', $wishlistId);
            })
            ->count();

        return response([
            'status'  => 'success',
            'message' => 'Product added into the wishlist!',
            'count'   => $count,
        ]);
    }

    /**
     * Remove wishlist item
     */
    public function destory(string $id)
    {
        $wishlistId = $this->getWishlistId();

        $wishlistProduct = Wishlist::where('id', $id)
            ->when(Auth::check(), function ($query) use ($wishlistId) {
                $query->where('user_id', Auth::id())
                    ->orWhere('session_id', $wishlistId);
            }, function ($query) use ($wishlistId) {
                $query->where('session_id', $wishlistId);
            })
            ->firstOrFail();

        $wishlistProduct->delete();

        NotificationService::DELETED();

        return redirect()->back();
    }

    public function moveToCart()
    {
        $wishlists = Wishlist::forCurrentCart()->get();

        if ($wishlists->isEmpty()) {
            return redirect()->back()->with('error', 'Wishlist is empty');
        }

        foreach ($wishlists as $wishlist) {
            $existingCartItem = CartItem::forCurrentCart()
                ->where('product_id', $wishlist->product_id)
                ->where('product_variation_id', $wishlist->product_variation_id)
                ->first();

            if ($existingCartItem) {
                $existingCartItem->increment('quantity', $wishlist->quantity);
            } else {
                CartItem::create([
                    'product_id' => $wishlist->product_id,
                    'product_variation_id' => $wishlist->product_variation_id,
                    'user_id' => auth()->id(),
                    'session_id' => auth()->check() ? null : session()->getId(),
                    'quantity' => $wishlist->quantity,
                ]);
            }
        }

        Wishlist::forCurrentCart()->delete();

        return redirect()->route('cart.index')
            ->with('success', 'All items moved to cart successfully');
    }
}