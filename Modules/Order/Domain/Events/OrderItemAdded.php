<?php

namespace Modules\Order\Domain\Events;

class OrderItemAdded extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $productId,
        public readonly int $quantity
    ) {
        parent::__construct();
    }
}
