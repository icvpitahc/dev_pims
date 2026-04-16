<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $latestYear = Cache::remember('css_latest_year', 1440, function () {
                return DB::table('v_css_responses_detailed')
                    ->selectRaw('YEAR(date_transacted) as year')
                    ->whereNotNull('date_transacted')
                    ->orderBy('year', 'desc')
                    ->limit(1)
                    ->value('year');
            });
            
            // Fallback to current year if no data exists
            $latestYear = $latestYear ?? date('Y');
            
            $view->with('latestCssYear', $latestYear);
        });
    }
}
