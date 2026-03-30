<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\HealthMetric;
use App\Models\Invoice;
use App\Models\Program;
use App\Models\User;
use App\Observers\ModelObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Force HTTPS in production
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        // Audit logging observers
        User::observe(ModelObserver::class);
        Appointment::observe(ModelObserver::class);
        HealthMetric::observe(ModelObserver::class);
        Program::observe(ModelObserver::class);
        Invoice::observe(ModelObserver::class);
    }
}
