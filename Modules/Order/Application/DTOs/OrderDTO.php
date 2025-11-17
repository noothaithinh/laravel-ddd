<?php

namespace Modules\Order\Application\DTOs;

class OrderDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $orderNumber,
        public readonly string $customerId,
        public readonly string $status,
        public readonly array $shippingAddress,
        public readonly array $items,
        public readonly float $totalAmount,
        public readonly string $currency,
        public readonly int $totalItems,
        public readonly ?string $confirmedAt,
        public readonly ?string $shippedAt,
        public readonly ?string $deliveredAt,
        public readonly ?string $cancelledAt,
        public readonly string $createdAt,
        public readonly string $updatedAt
    ) {}
}
