<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // App do associado: SGA real ou fictício (SGA_FAKE=true)
        $this->app->singleton(\App\Services\Sga\SgaGateway::class, function () {
            return config('sga.fake')
                ? new \App\Services\Sga\SgaFake()
                : new \App\Services\Sga\SgaClient();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
