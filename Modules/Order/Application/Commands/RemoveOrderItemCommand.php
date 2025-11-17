<?php

namespace Modules\Order\Application\Commands;

class RemoveOrderItemCommand
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $productId
    ) {}
}
