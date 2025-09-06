<?php

namespace App\Providers;

use Illuminate\Auth\SessionGuard;
use Illuminate\Support\ServiceProvider;

class CustomAuthGuardServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app['auth']->extend('custom-session', function ($app, $name, array $config) {
            // Retrieve the session guard instance
            $guard = new SessionGuard($name, $this->app['auth']->createUserProvider($config['provider']), $this->app['session.store']);

            // Extend the session guard to include custom logic
            $guard->macro('addCustomAttributes', function () use ($guard) {
                // Get the authenticated user
                $siswa = $guard->user();

                // Add custom attributes to the session
                if ($siswa) {
                    $guard->getSession()->put('custom_attribute', $siswa->custom_attribute);
                }
            });

            return $guard;
        });
    }
}
