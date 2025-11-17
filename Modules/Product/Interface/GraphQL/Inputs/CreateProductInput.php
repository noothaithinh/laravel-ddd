<?php

namespace Modules\Product\Interface\GraphQL\Inputs;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Input;

#[Input]
class CreateProductInput
{
    #[Field]
    public string $name;

    #[Field]
    public ?string $description = null;

    #[Field]
    public float $price;

    #[Field]
    public string $currency = 'USD';

    #[Field]
    public int $stock = 0;
}
