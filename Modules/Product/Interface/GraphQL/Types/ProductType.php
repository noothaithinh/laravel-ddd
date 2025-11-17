<?php

namespace Modules\Product\Interface\GraphQL\Types;

use Modules\Product\Application\DTOs\ProductDTO;
use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

#[Type(class: ProductDTO::class, name: "Product")]
class ProductType
{
    #[Field]
    public function id(ProductDTO $product): string
    {
        return $product->id;
    }

    #[Field]
    public function name(ProductDTO $product): string
    {
        return $product->name;
    }

    #[Field]
    public function description(ProductDTO $product): ?string
    {
        return $product->description;
    }

    #[Field]
    public function price(ProductDTO $product): float
    {
        return $product->price;
    }

    #[Field]
    public function currency(ProductDTO $product): string
    {
        return $product->currency;
    }

    #[Field]
    public function stock(ProductDTO $product): int
    {
        return $product->stock;
    }

    #[Field]
    public function isActive(ProductDTO $product): bool
    {
        return $product->isActive;
    }

    #[Field]
    public function createdAt(ProductDTO $product): string
    {
        return $product->createdAt;
    }

    #[Field]
    public function updatedAt(ProductDTO $product): string
    {
        return $product->updatedAt;
    }

    #[Field]
    public function formattedPrice(ProductDTO $product): string
    {
        return sprintf('%s %.2f', $product->currency, $product->price);
    }

    #[Field]
    public function isInStock(ProductDTO $product): bool
    {
        return $product->stock > 0;
    }
}
