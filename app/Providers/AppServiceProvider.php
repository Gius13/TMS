<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        $this->routes(function () {

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

        });
    }

    public static function redirectTo()
    {
        if (Auth::check()) {

            if (Auth::user()->hasRole('operaio')) {
                return route('produzioni.create');
            }

            if (Auth::user()->hasRole('admin')) {
                return route('dashboard');
            }

        }

        return '/';
    }
}
