<?php

namespace App\Providers;

// use Illuminate\Support\ServiceProvider;
// use App\Models\Book;
// use App\Models\User;
// use App\Policies\BookPolicy;
// use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Policies\UserPolicy;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }
    protected $policies = [
        User::class => UserPolicy::class,
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {  
        $this->registerPolicies();

        Gate::define('is_manager', function ($user) {
            return $user->UserType == 3;
        });
        
        Gate::define('is_hr', function ($user) {
            return $user->UserType == 2;
        }); 
    }
}
