<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\Leave;
use App\Models\User;
use App\Models\Suggestion;

use App\Policies\LeavePolicy;
use App\Policies\StaffPolicy;
use App\Policies\SuggestionPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Leave::class => LeavePolicy::class,
        User::class => StaffPolicy::class,
        Suggestion::class => SuggestionPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Optional gate for manager-only actions (not used for staff page view)
        Gate::define('manage-staff', function ($user) {
            return $user->role && $user->role->name === 'Manager';
        });
    }
}
