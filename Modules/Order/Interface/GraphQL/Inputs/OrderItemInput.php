<?php

namespace Modules\Order\Interface\GraphQL\Inputs;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Input;

#[Input]
class OrderItemInput
{
    #[Field]
    public string $productId;

    #[Field]
    public string $productName;

    #[Field]
    public float $price;

    #[Field]
    public string $currency = 'USD';

    #[Field]
    public int $quantity;
}
