<?php

namespace App\Providers;

use App\Models\User;
use App\Services\OffertePricingService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            OffertePricingService::class,
            fn (): OffertePricingService => new OffertePricingService(config('offerte')),
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-accounts', fn (User $user): bool => $user->is_manager);
    }
}
