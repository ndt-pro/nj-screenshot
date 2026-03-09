<?php

namespace Ndtpro\NjScreenshot;

use Illuminate\Support\ServiceProvider;

class NjScreenshotServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/nj-screenshot.php',
            'nj-screenshot'
        );

        $this->app->singleton(ScreenshotClient::class, function ($app) {
            return new ScreenshotClient(config('nj-screenshot', []));
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/nj-screenshot.php' => config_path('nj-screenshot.php'),
            ], 'nj-screenshot-config');
        }
    }
}
