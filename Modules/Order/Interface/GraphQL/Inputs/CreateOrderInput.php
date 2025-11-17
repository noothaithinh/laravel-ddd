<?php

namespace Modules\Order\Interface\GraphQL\Inputs;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Input;

#[Input]
class CreateOrderInput
{
    #[Field]
    public string $customerId;

    /** @var OrderItemInput[] */
    #[Field]
    public array $items;

    #[Field]
    public string $street;

    #[Field]
    public string $city;

    #[Field]
    public string $state;

    #[Field]
    public string $zipCode;

    #[Field]
    public string $country;
}
