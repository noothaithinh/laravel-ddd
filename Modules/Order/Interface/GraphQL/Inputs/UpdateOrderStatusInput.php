<?php

namespace Modules\Order\Interface\GraphQL\Inputs;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Input;

#[Input]
class UpdateOrderStatusInput
{
    #[Field]
    public string $orderId;

    #[Field]
    public string $status; // 'confirm', 'process', 'ship', 'deliver', 'cancel', 'refund'
}
