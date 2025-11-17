<?php

namespace Modules\Order\Interface\GraphQL\Types;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

#[Type(name: "ShippingAddress")]
class ShippingAddressType
{
    public function __construct(
        private array $address
    ) {}

    #[Field]
    public function street(): string
    {
        return $this->address['street'];
    }

    #[Field]
    public function city(): string
    {
        return $this->address['city'];
    }

    #[Field]
    public function state(): string
    {
        return $this->address['state'];
    }

    #[Field]
    public function zipCode(): string
    {
        return $this->address['zip_code'];
    }

    #[Field]
    public function country(): string
    {
        return $this->address['country'];
    }
}
