<?php

namespace Modules\ModuleManager\App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The module namespace to assume it when generating URLs to actions.
     */
    protected string $moduleNamespace = 'Modules\ModuleManager\App\Http\Controllers';

    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern-based filters.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Define the routes for the application.
     */
    public function map(): void
    {
        $this->mapApiRoutes();
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     */
    protected function mapApiRoutes(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->moduleNamespace)
            ->group(module_path('ModuleManager', '/routes/api.php'));
    }

}
