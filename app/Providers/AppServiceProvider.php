<?php

namespace App\Providers;

use App\Core\KTBootstrap;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;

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
        // if ($this->app->environment('local', 'testing')) {
        //     $this->app->register(\Laravel\Dusk\DuskServiceProvider::class);
        // }
        $this->app->register(\Laravel\Dusk\DuskServiceProvider::class);
        $this->app->singleton(\App\Services\FlightDataService::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Update defaultStringLength
        Builder::defaultStringLength(191);
        KTBootstrap::init();
        Paginator::useBootstrapFive();
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super admin') ? true : null;
        });
        /*DB::listen(function (QueryExecuted $query) {
            if (strpos($query->sql, 'insert') === 0 || strpos($query->sql, 'update') === 0) {
                $caller = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['file'];
                Log::info('Query executed from ' . $caller, ['sql' => $query->sql, 'bindings' => $query->bindings, 'time' => $query->time]);
            }
        });*/
    }
}
