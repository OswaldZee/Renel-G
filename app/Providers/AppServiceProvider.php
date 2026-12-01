<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Setting;
use App\Models\Menu;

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

        Gate::before(fn (User $user, string $ability) => $user->hasPermission($ability) ? true : null);
        Gate::define('access-admin', fn (User $user): bool => $user->hasPermission('dashboard.view'));
        View::composer('*', function ($view): void {
            $view->with('siteSettings', Setting::where('is_public', true)->pluck('value', 'key'));
            $storedMenus = Menu::whereIn('name', ['primary', 'footer'])->get()->keyBy('name');
            $view->with('siteMenus', [
                'primary' => $storedMenus->get('primary')?->items ?: config('renel.menus.primary'),
                'footer' => $storedMenus->get('footer')?->items ?: config('renel.menus.footer'),
            ]);
            $route = request()->route();
            $seoRecord = $route?->parameter('page') ?? $route?->parameter('project') ?? $route?->parameter('post') ?? $route?->parameter('focusArea');
            $view->with('seoMetadata', $seoRecord && method_exists($seoRecord, 'seoMetadata') ? $seoRecord->seoMetadata : null);
        });
    }
}
