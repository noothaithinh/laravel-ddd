<?php

namespace Modules\Order\Application\Commands;

class CreateOrderCommand
{
    public function __construct(
        public readonly string $customerId,
        public readonly array $items, // [{product_id, product_name, price, currency, quantity}]
        public readonly string $street,
        public readonly string $city,
        public readonly string $state,
        public readonly string $zipCode,
        public readonly string $country
    ) {}
}
