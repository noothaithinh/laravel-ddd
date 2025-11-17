<?php

namespace Modules\Product\Application\DTOs;

class UpdateProductDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly float $price,
        public readonly string $currency
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            description: $data['description'] ?? null,
            price: $data['price'],
            currency: $data['currency'] ?? 'USD'
        );
    }
}
