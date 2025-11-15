<?php

namespace App\Providers;

// use Illuminate\Auth\Access\Gate;
// use Illuminate\Support\ServiceProvider;

use Illuminate\Auth\Access\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate as FacadesGate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        FacadesGate::define('comments-delete', function ($user, $comment){
            return $user->id == $comment->user_id;
        });
    }
}
