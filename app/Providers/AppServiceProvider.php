<?php

namespace App\Providers;

use App\Contracts\CommandBus;
use App\Contracts\QueryBus;
use Illuminate\Support\ServiceProvider;
use Joselfonseca\LaravelTactician\CommandBusInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Create wrapper instances that implement our semantic interfaces
        $this->app->singleton(QueryBus::class, function ($app) {
            return new class($app->make(CommandBusInterface::class)) implements QueryBus {
                public function __construct(private CommandBusInterface $bus) {}
                public function dispatch($query) {
                    return $this->bus->dispatch($query);
                }
            };
        });
        
        $this->app->singleton(CommandBus::class, function ($app) {
            return new class($app->make(CommandBusInterface::class)) implements CommandBus {
                public function __construct(private CommandBusInterface $bus) {}
                public function dispatch($command) {
                    return $this->bus->dispatch($command);
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
