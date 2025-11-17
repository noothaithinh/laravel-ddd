<?php

namespace Modules\Order\Application\Queries;

class GetOrdersByCustomerQuery
{
    public function __construct(
        public readonly string $customerId
    ) {}
}
