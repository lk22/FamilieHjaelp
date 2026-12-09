<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $defer = false;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        app()->bind(\App\Contracts\OnboardingServiceContract::class, \App\Services\OnboardingService::class);
        app()->bind(\App\Contracts\FamilyServiceContract::class, \App\Services\FamilyService::class);
        app()->bind(\App\Contracts\FamilyRepositoryContract::class, \App\Repositories\FamilyRepository::class);
        app()->bind(\App\Contracts\OnboardingSessionRepositoryContract::class, \App\Repositories\OnboardingSessionRepository::class);
        
        // Calendar Event Bindings
        app()->bind(\App\Contracts\CalendarEventServiceContract::class, \App\Services\CalendarEventService::class);
        app()->bind(\App\Contracts\CalendarEventRepositoryContract::class, \App\Repositories\CalendarEventRepository::class);
        app()->bind(\App\Contracts\FamilyAssignmentServiceContract::class, \App\Services\FamilyAssignmentService::class);
        app()->bind(\App\Contracts\FamilyAssignmentRepositoryContract::class, \App\Repositories\FamilyAssignmentRepository::class);

        Model::preventLazyLoading(! app()->isProduction());
        Model::shouldBeStrict(! app()->isProduction());
        // allow HTTPS on all environments, since the app is behind a reverse proxy that handles SSL termination

        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        if ($this->app->environment('local') && isset($_SERVER['HTTP_HOST'])) {
            URL::forceRootUrl('http://'.$_SERVER['HTTP_HOST']);
        }
    }
}
