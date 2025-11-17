<?php

namespace Modules\Order\Application\Commands;

class UpdateShippingAddressCommand
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $street,
        public readonly string $city,
        public readonly string $state,
        public readonly string $zipCode,
        public readonly string $country
    ) {}
}
