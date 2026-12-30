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
