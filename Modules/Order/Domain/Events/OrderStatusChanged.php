<?php

namespace Modules\Order\Domain\Events;

class OrderStatusChanged extends DomainEvent
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $oldStatus,
        public readonly string $newStatus
    ) {
        parent::__construct();
    }
}
