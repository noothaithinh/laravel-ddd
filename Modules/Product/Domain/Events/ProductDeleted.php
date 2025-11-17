<?php

namespace Modules\Product\Domain\Events;

class ProductDeleted extends DomainEvent
{
    public function __construct(
        public readonly string $productId
    ) {
        parent::__construct();
    }

    public function eventName(): string
    {
        return 'product.deleted';
    }
}
