<?php

namespace Modules\Order\Interface\GraphQL\Resolvers;

use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Application\Queries\GetOrderByIdQuery;
use Modules\Order\Application\Queries\GetOrdersByCustomerQuery;
use Modules\Order\Application\QueryHandlers\GetOrderByIdHandler;
use Modules\Order\Application\QueryHandlers\GetOrdersByCustomerHandler;
use TheCodingMachine\GraphQLite\Annotations\Query;

class OrderQueryResolver
{
    public function __construct(
        private GetOrderByIdHandler $getOrderByIdHandler,
        private GetOrdersByCustomerHandler $getOrdersByCustomerHandler
    ) {}

    #[Query]
    public function order(string $id): ?OrderDTO
    {
        $query = new GetOrderByIdQuery($id);
        return $this->getOrderByIdHandler->handle($query);
    }

    /**
     * @return OrderDTO[]
     */
    #[Query]
    public function ordersByCustomer(string $customerId): array
    {
        $query = new GetOrdersByCustomerQuery($customerId);
        return $this->getOrdersByCustomerHandler->handle($query);
    }
}
