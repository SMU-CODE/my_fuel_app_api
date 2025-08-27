<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Vehicle;
use App\Policies\UserPolicy;
use App\Policies\VehiclePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as MyServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends MyServiceProvider
{
    protected $policies = [
     //TODO   User::class => UserPolicy::class,
      //TODO    Vehicle::class => VehiclePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }
        });

        // تعريف الصلاحيات الديناميكية
        Gate::define('manage-own-content', function (User $user, $model) {
            return $user->id === $model->user_id;
        });
    }
}
