<?php

namespace App\Providers;

use App\Models\Partner;
use App\Models\Translation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Schema::defaultStringLength(191); // Set default string length for database columns
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Cashier::useCustomerModel(Partner::class);
        Cashier::calculateTaxes();

        View::composer('*', function ($view) {
            $cart = session()->get('cart', []);
            $totalQuantity = array_sum(array_column($cart, 'quantity'));
            $totalItems = count($cart);
            $view->with('cartTotalQuantity', $totalQuantity);
            $view->with('totalItems', $totalItems);

            $user = null;
            if (Auth::guard('web')->check()) {
                $user = Auth::guard('web')->user();
            } elseif (Auth::guard('clients')->check()) {
                $user = Auth::guard('clients')->user();
            } elseif (Auth::guard('partners')->check()) {
                $user = Auth::guard('partners')->user();
            }
            elseif( Auth::guard('managers')->check()) {
                $user = Auth::guard('managers')->user();
            }

            $view->with('authUser', $user);
        });

        Lang::macro('dynamic', function ($key, $replace = [], $locale = null) {
            [$group, $item] = explode('.', $key, 2);

            $value = Cache::remember("translation.{$locale}.{$group}.{$item}", 60, function () use ($group, $item, $locale) {
                return Translation::where('locale', $locale)
                    ->where('group', $group)
                    ->where('key', $item)
                    ->value('value');
            });

            return $value ?? trans($key, $replace, $locale);
        });
    }
}
