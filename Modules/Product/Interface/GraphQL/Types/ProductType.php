<?php

namespace Modules\Product\Interface\GraphQL\Types;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

#[Type(name:"Product")]
class ProductType
{
    public function __construct(
        private string $id,
        private string $name,
        private ?string $description,
        private float $price,
        private string $currency,
        private int $stock,
        private bool $isActive,
        private string $createdAt,
        private string $updatedAt
    ) {
    }

    #[Field]
    public function getId(): string
    {
        return $this->id;
    }

    #[Field]
    public function getName(): string
    {
        return $this->name;
    }

    #[Field]
    public function getDescription(): ?string
    {
        return $this->description;
    }

    #[Field]
    public function getPrice(): float
    {
        return $this->price;
    }

    #[Field]
    public function getCurrency(): string
    {
        return $this->currency;
    }

    #[Field]
    public function getStock(): int
    {
        return $this->stock;
    }

    #[Field]
    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    #[Field]
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    #[Field]
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }

    #[Field(name: "formattedPrice")]
    public function getFormattedPrice(): string
    {
        return sprintf('%s %.2f', $this->currency, $this->price);
    }

    #[Field(name: "isInStock")]
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}
