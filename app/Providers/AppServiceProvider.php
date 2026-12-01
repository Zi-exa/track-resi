<?php

namespace App\Providers;

use App\Enums\ReturnStatus;
use App\Models\ReturnRecord;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        // Di balik reverse proxy (mis. port publish Instabox), request tiba
        // dengan Host 127.0.0.1 sehingga redirect/form action ikut menunjuk
        // ke localhost dan gagal dibuka browser. Paksa root URL produksi
        // mengikuti APP_URL agar semua URL yang dihasilkan memakai domain
        // publik + https.
        if ($this->app->environment('production') && config('app.url')) {
            URL::forceRootUrl(config('app.url'));
            URL::forceScheme('https');
        }

        View::composer('components.layout', function ($view): void {
            $physical = ReturnRecord::query()->where('requires_physical_return', true);

            $view->with('navReturnCount', (clone $physical)->count());
            $view->with('navAttentionCount', (clone $physical)->whereIn('status', [
                ReturnStatus::LATE,
                ReturnStatus::NEEDS_INSPECTION,
                ReturnStatus::NEEDS_REPORTING,
            ])->count());
        });
    }
}
