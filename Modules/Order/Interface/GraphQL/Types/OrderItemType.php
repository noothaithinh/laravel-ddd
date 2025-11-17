<?php

namespace Modules\Order\Interface\GraphQL\Types;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

#[Type(name: "OrderItem")]
class OrderItemType
{
    public function __construct(
        private array $item
    ) {}

    #[Field]
    public function productId(): string
    {
        return $this->item['product_id'];
    }

    #[Field]
    public function productName(): string
    {
        return $this->item['product_name'];
    }

    #[Field]
    public function unitPrice(): float
    {
        return $this->item['unit_price'];
    }

    #[Field]
    public function currency(): string
    {
        return $this->item['currency'];
    }

    #[Field]
    public function quantity(): int
    {
        return $this->item['quantity'];
    }

    #[Field]
    public function subtotal(): float
    {
        return $this->item['subtotal'];
    }
}
