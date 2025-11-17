<?php

namespace Modules\Order\Application\Commands;

class AddOrderItemCommand
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $productId,
        public readonly string $productName,
        public readonly float $price,
        public readonly string $currency,
        public readonly int $quantity
    ) {}
}
