<?php

namespace Modules\Product\Domain\Events;

class ProductUpdated extends DomainEvent
{
    public function __construct(
        public readonly string $productId,
        public readonly string $name,
        public readonly float $price,
        public readonly string $currency
    ) {
        parent::__construct();
    }

    public function eventName(): string
    {
        return 'product.updated';
    }
}
