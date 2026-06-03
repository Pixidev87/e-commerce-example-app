<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Product;
use App\Policies\ProductPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*Gate::define('view-dashboard', function ($user) {
            return $user->hasRole('admin') || $user->hasPermission('view-dashboard');
        });

        if(Gate::allow('view-dashboard')) {
            // Logic to execute if the user can view the dashboard
        } else {
            // Logic to execute if the user cannot view the dashboard
        }

        if(Gate::denies('view-dashboard')) {
            // Logic to execute if the user cannot view the dashboard
        } else {
            // Logic to execute if the user can view the dashboard
        }*/

        /*Gate::define('update-product', function ($user, Product $product) {
            return $user->id === $product->user_id;
        });*/

        Gate::policy(Product::class, ProductPolicy::class);
    }
}
