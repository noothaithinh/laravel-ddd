<?php

namespace Modules\Product\Application\Queries;

class GetAllProductsQuery
{
    public function __construct(
        public readonly int $page = 1,
        public readonly int $perPage = 15
    ) {
    }
}
