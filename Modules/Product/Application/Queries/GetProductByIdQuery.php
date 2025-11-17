<?php

namespace Modules\Product\Application\Queries;

class GetProductByIdQuery
{
    public function __construct(
        public readonly string $id
    ) {
    }
}
