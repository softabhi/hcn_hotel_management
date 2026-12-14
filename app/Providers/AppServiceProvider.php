<?php

namespace App\Providers;

use App\Models\User;
use App\Services\ModuleManagerService;
use App\Support\LivewireToastHook;
use App\Support\ModuleAutoloader;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Livewire\ComponentHookRegistry;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        ModuleAutoloader::register();
        $this->app->singleton(ModuleManagerService::class);
        $this->app->make(ModuleManagerService::class)->registerPresentModules($this->app);
    }

    public function boot(): void
    {
        ComponentHookRegistry::register(LivewireToastHook::class);

        $this->app->booted(function (): void {
            if (! $this->app->routesAreCached()) {
                $this->app->make(ModuleManagerService::class)->registerFallbackRoutesIfMissing();
            }
        });

        Gate::before(function (User $user, string $ability, array $arguments = []) {
            if ($user->is_super_admin) {
                return true;
            }

            $propertyId = isset($arguments[0]) && is_numeric($arguments[0]) ? (int) $arguments[0] : null;
            if (str_contains($ability, '.')) {
                return $user->hasPermission($ability, $propertyId) ?: null;
            }

            return null;
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(10)->by(strtolower((string) $request->input('email')).'|'.$request->ip());
        });

        RateLimiter::for('public-booking', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip());
        });
    }
}
