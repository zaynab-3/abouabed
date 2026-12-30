<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\View::composer('layout', function ($view) {
            $view->with('counts', in_array(auth()->user()?->role, ['owner','ops_admin']) ? [
                'orders' => \App\Models\Order::whereStatus('new')->count(),
                'messages' => \App\Models\ContactMessage::whereStatus('new')->count(),
            ] : []);
        });
        $invalidate = fn () => \Illuminate\Support\Facades\DB::afterCommit(
            fn () => \Illuminate\Support\Facades\Cache::forget('menu.version')
        );
        foreach ([\App\Models\Branch::class, \App\Models\Category::class, \App\Models\Item::class,
            \App\Models\Setting::class, \App\Models\SocialLink::class] as $model) {
            $model::saved($invalidate);
            $model::deleted($invalidate);
        }
    }
}
