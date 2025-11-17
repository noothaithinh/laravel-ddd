<?php

namespace Modules\Order\Domain\Events;

class OrderCancelled extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $orderNumber
    ) {
        parent::__construct();
    }
}
