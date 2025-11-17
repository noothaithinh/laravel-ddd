<?php

namespace Modules\Order\Application\Commands;

class UpdateOrderStatusCommand
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $status // 'confirm', 'process', 'ship', 'deliver', 'cancel', 'refund'
    ) {}
}
