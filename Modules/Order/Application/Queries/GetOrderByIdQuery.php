<?php

namespace Modules\Order\Application\Queries;

class GetOrderByIdQuery
{
    public function __construct(
        public readonly string $orderId
    ) {}
}
