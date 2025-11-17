<?php

namespace Modules\Order\Interface\GraphQL\Resolvers;

use App\Contracts\QueryBus;
use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Application\Queries\GetOrderByIdQuery;
use Modules\Order\Application\Queries\GetOrdersByCustomerQuery;
use TheCodingMachine\GraphQLite\Annotations\Query;

class OrderQueryResolver
{
    public function __construct(
        private QueryBus $queryBus
    ) {}

    #[Query]
    public function order(string $id): ?OrderDTO
    {
        $query = new GetOrderByIdQuery($id);
        return $this->queryBus->dispatch($query);
    }

    /**
     * @return OrderDTO[]
     */
    #[Query]
    public function ordersByCustomer(string $customerId): array
    {
        $query = new GetOrdersByCustomerQuery($customerId);
        return $this->queryBus->dispatch($query);
    }
}
