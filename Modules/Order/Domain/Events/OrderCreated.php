<?php

namespace Modules\Order\Domain\Events;

class OrderCreated extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $orderNumber,
        public readonly string $customerId,
        public readonly float $totalAmount
    ) {
        parent::__construct();
    }
}
