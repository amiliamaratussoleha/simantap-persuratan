<?php

namespace App\Providers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Role;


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
        Gate::define('kelolaAdmin', fn (User $user): bool => $user->hasRole(Role::Admin));
        Gate::define('kelolaMahasiswa', fn (User $user): bool => $user->hasRole(Role::Mahasiswa));
        Gate::define('kirimEmail', function (User $user): bool {return true;
        });
       
    }
}
