<?php

namespace App\Providers;

use App\Models\Item;
use App\Models\User;
use App\Policies\ItemPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();
        Gate::policy(Item::class, ItemPolicy::class);

        Gate::before(function (User $user): ?bool {
            return $user->hasRole('Super Admin') ? true : null;
        });

        Gate::define('access-dashboard', function (User $user): bool {
            return $user->hasAnyPermission(['view-dashboard', 'manage-inventory', 'manage-orders', 'manage-customers']);
        });

        Gate::define('access-inventory', function (User $user): bool {
            return $user->checkPermissionTo('manage-inventory');
        });

        Gate::define('access-operations', function (User $user): bool {
            return $user->hasAnyPermission(['manage-inventory', 'manage-orders']);
        });

        Gate::define('access-clients', function (User $user): bool {
            return $user->hasAnyPermission(['manage-customers', 'manage-inventory', 'manage-orders']);
        });

        Gate::define('manage-users', function (User $user): bool {
            return $user->hasAnyPermission(['manage-roles-permissions', 'manage-settings']);
        });

        Gate::define('manage-settings', function (User $user): bool {
            return $user->checkPermissionTo('manage-settings');
        });

        Gate::define('view-activity-log', function (User $user): bool {
            return $user->checkPermissionTo('view-activity-log');
        });
    }
}
