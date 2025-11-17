<?php

namespace Modules\Product\Application\DTOs;

class ProductDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
        public readonly string $currency,
        public readonly int $stock,
        public readonly bool $isActive,
        public readonly string $createdAt,
        public readonly string $updatedAt
    ) {
    }
}
