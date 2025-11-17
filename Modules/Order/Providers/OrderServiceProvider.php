<?php

namespace Modules\Order\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Order\Application\CommandHandlers\CreateOrderHandler;
use Modules\Order\Application\CommandHandlers\UpdateOrderStatusHandler;
use Modules\Order\Application\QueryHandlers\GetOrderByIdHandler;
use Modules\Order\Application\QueryHandlers\GetOrdersByCustomerHandler;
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
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
