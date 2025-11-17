<?php

namespace Modules\Order\Interface\GraphQL\Resolvers;

use Joselfonseca\LaravelTactician\CommandBusInterface;
use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Application\Queries\GetOrderByIdQuery;
use Modules\Order\Application\Queries\GetOrdersByCustomerQuery;
use TheCodingMachine\GraphQLite\Annotations\Query;

class OrderQueryResolver
{
    public function __construct(
        private CommandBusInterface $commandBus
    ) {}

    #[Query]
    public function order(string $id): ?OrderDTO
    {
        $query = new GetOrderByIdQuery($id);
        return $this->commandBus->dispatch($query);
    }

    /**
     * @return OrderDTO[]
     */
    #[Query]
    public function ordersByCustomer(string $customerId): array
    {
        $query = new GetOrdersByCustomerQuery($customerId);
        return $this->commandBus->dispatch($query);
    }
}
