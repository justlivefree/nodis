<?php

namespace App\Providers;

use App\Services\Auth\TokenGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class TokenAuthProvider extends ServiceProvider
{
    public function boot()
    {
        Auth::extend('token', function ($app, $name, array $config) {
            return new TokenGuard(
                $app['request'],
                Auth::createUserProvider($config['provider'])
            );
        });
    }
}
