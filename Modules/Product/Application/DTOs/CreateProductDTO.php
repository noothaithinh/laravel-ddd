<?php

namespace Modules\Product\Application\DTOs;

class CreateProductDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
        public readonly string $currency,
        public readonly int $stock
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            price: $data['price'],
            currency: $data['currency'] ?? 'USD',
            stock: $data['stock'] ?? 0
        );
    }
}
