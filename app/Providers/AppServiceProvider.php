<?php

namespace App\Providers;

use App\Policies\ActivityPolicy;
use App\Policies\RolePolicy;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;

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
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Activity::class, ActivityPolicy::class);

        DatePicker::configureUsing(function (DatePicker $picker): void {
            $picker
                ->native(false)
                ->displayFormat('M j, Y');
        });

        DateTimePicker::configureUsing(function (DateTimePicker $picker): void {
            $picker
                ->native(false)
                ->seconds(false)
                ->displayFormat('M j, Y g:i A');
        });
    }
}
