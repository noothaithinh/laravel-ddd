<?php

namespace Modules\Product\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Joselfonseca\LaravelTactician\CommandBusInterface;
use Modules\Product\Application\CommandHandlers\CreateProductHandler;
use Modules\Product\Application\CommandHandlers\DeleteProductHandler;
use Modules\Product\Application\CommandHandlers\UpdateProductHandler;
use Modules\Product\Application\CommandHandlers\UpdateStockHandler;
use Modules\Product\Application\Commands\CreateProductCommand;
use Modules\Product\Application\Commands\DeleteProductCommand;
use Modules\Product\Application\Commands\UpdateProductCommand;
use Modules\Product\Application\Commands\UpdateStockCommand;
use Modules\Product\Application\QueryHandlers\GetAllProductsHandler;
use Modules\Product\Application\QueryHandlers\GetProductByIdHandler;
use Modules\Product\Application\Queries\GetAllProductsQuery;
use Modules\Product\Application\Queries\GetProductByIdQuery;
use Modules\Product\Domain\Events\ProductCreated;
use Modules\Product\Domain\Events\ProductDeleted;
use Modules\Product\Domain\Events\ProductUpdated;
use Modules\Product\Domain\Repositories\ProductRepositoryInterface;
use Modules\Product\Infrastructure\EventHandlers\ProductCreatedEventHandler;
use Modules\Product\Infrastructure\EventHandlers\ProductDeletedEventHandler;
use Modules\Product\Infrastructure\EventHandlers\ProductUpdatedEventHandler;
use Modules\Product\Infrastructure\Repositories\EloquentProductRepository;

class ProductServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        // Register repository binding
        $this->app->bind(
            ProductRepositoryInterface::class,
            EloquentProductRepository::class
        );

        // Register command handlers
        $this->app->singleton(CreateProductHandler::class);
        $this->app->singleton(UpdateProductHandler::class);
        $this->app->singleton(DeleteProductHandler::class);
        $this->app->singleton(UpdateStockHandler::class);

        // Register query handlers
        $this->app->singleton(GetProductByIdHandler::class);
        $this->app->singleton(GetAllProductsHandler::class);

        // Register command handlers with Tactician
        $this->app->resolving(CommandBusInterface::class, function (CommandBusInterface $bus) {
            // Command handlers
            $bus->addHandler(CreateProductCommand::class, CreateProductHandler::class);
            $bus->addHandler(UpdateProductCommand::class, UpdateProductHandler::class);
            $bus->addHandler(DeleteProductCommand::class, DeleteProductHandler::class);
            $bus->addHandler(UpdateStockCommand::class, UpdateStockHandler::class);

            // Query handlers
            $bus->addHandler(GetProductByIdQuery::class, GetProductByIdHandler::class);
            $bus->addHandler(GetAllProductsQuery::class, GetAllProductsHandler::class);
        });
    }

    /**
     * Bootstrap the application events.
     */
    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');

        // Register event listeners
        Event::listen(ProductCreated::class, [ProductCreatedEventHandler::class, 'handle']);
        Event::listen(ProductUpdated::class, [ProductUpdatedEventHandler::class, 'handle']);
        Event::listen(ProductDeleted::class, [ProductDeletedEventHandler::class, 'handle']);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            ProductRepositoryInterface::class,
            CreateProductHandler::class,
            UpdateProductHandler::class,
            DeleteProductHandler::class,
            UpdateStockHandler::class,
            GetProductByIdHandler::class,
            GetAllProductsHandler::class,
        ];
    }
}
