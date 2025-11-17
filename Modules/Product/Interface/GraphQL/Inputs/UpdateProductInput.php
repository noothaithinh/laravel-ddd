<?php

namespace Modules\Product\Interface\GraphQL\Inputs;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Input;

#[Input]
class UpdateProductInput
{
    #[Field]
    public string $id;

    #[Field]
    public string $name;

    #[Field]
    public ?string $description = null;

    #[Field]
    public float $price;

    #[Field]
    public string $currency = 'USD';
}
