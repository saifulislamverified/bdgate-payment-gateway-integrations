<?php

namespace BDGate\Laravel;

use Illuminate\Support\ServiceProvider;

class BDGateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/bdgate.php', 'bdgate');

        $this->app->singleton(BDGate::class, function ($app) {
            $apiKey = $app['config']->get('bdgate.api_key');
            if (empty($apiKey)) {
                throw new \RuntimeException('BDGate API key not set. Add BDGATE_API_KEY to your .env file.');
            }
            return new BDGate($apiKey);
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/bdgate.php' => config_path('bdgate.php'),
        ], 'bdgate-config');
    }
}
