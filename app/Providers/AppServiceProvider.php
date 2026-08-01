<?php

namespace App\Providers;

use App\Models\CartItem;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\SettingService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(SettingService $settingService): void
    {
        View::share('settings', $settingService->getSettings());
        
        View::composer('*', function ($view) {

            static $wishlistCount = null;

            $service = app(CartService::class);
            $summary = $service->getSummary();

            $mainCartTotal = $summary['total'];

            if (Session::has('coupon')) {
                $coupon = Session::get('coupon');
                $mainCartTotal -= $coupon['discount'] ?? 0;
            }

            if ($wishlistCount === null) {
                $wishlistId = Cookie::get('wishlist_id');

                $wishlistCount = Wishlist::when(
                    Auth::check(),
                    function ($query) use ($wishlistId) {
                        $query->where('user_id', Auth::id());

                        if ($wishlistId) {
                            $query->orWhere('session_id', $wishlistId);
                        }
                    },
                    function ($query) use ($wishlistId) {
                        $query->where('session_id', $wishlistId);
                    }
                )->count();
            }

            $view->with([
                'cartItemCount' => $summary['count'],
                'cartTotalAmount' => $summary['total'],
                'mainCartTotal' => max(0, $mainCartTotal),
                'wishlistItemCount' => $wishlistCount,
            ]);
        });

    }
}
