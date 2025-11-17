<?php

namespace Modules\Order\Providers;

use Illuminate\Support\ServiceProvider;
use Joselfonseca\LaravelTactician\CommandBusInterface;
use Modules\Order\Application\CommandHandlers\CreateOrderHandler;
use Modules\Order\Application\CommandHandlers\UpdateOrderStatusHandler;
use Modules\Order\Application\Commands\CreateOrderCommand;
use Modules\Order\Application\Commands\UpdateOrderStatusCommand;
use Modules\Order\Application\QueryHandlers\GetOrderByIdHandler;
use Modules\Order\Application\QueryHandlers\GetOrdersByCustomerHandler;
use Modules\Order\Application\Queries\GetOrderByIdQuery;
use Modules\Order\Application\Queries\GetOrdersByCustomerQuery;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;
use Modules\Order\Infrastructure\Repositories\EloquentOrderRepository;

class OrderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repository binding
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);

        // Command Handlers
        $this->app->singleton(CreateOrderHandler::class);
        $this->app->singleton(UpdateOrderStatusHandler::class);

        // Query Handlers
        $this->app->singleton(GetOrderByIdHandler::class);
        $this->app->singleton(GetOrdersByCustomerHandler::class);

        // Register command/query handlers with Tactician
        $this->app->resolving(CommandBusInterface::class, function (CommandBusInterface $bus) {
            // Command handlers
            $bus->addHandler(CreateOrderCommand::class, CreateOrderHandler::class);
            $bus->addHandler(UpdateOrderStatusCommand::class, UpdateOrderStatusHandler::class);

            // Query handlers
            $bus->addHandler(GetOrderByIdQuery::class, GetOrderByIdHandler::class);
            $bus->addHandler(GetOrdersByCustomerQuery::class, GetOrdersByCustomerHandler::class);
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
