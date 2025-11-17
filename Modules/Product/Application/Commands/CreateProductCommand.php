<?php

namespace Modules\Product\Application\Commands;

class CreateProductCommand
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
        public readonly string $currency,
        public readonly int $stock
    ) {
    }
}
