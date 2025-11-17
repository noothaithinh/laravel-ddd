<?php

namespace Modules\Product\Application\Commands;

class UpdateProductCommand
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
        public readonly string $currency
    ) {
    }
}
