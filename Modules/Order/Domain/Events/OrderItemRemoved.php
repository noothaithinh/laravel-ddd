<?php

namespace Modules\Order\Domain\Events;

class OrderItemRemoved extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $productId
    ) {
        parent::__construct();
    }
}
