<?php

namespace Modules\Product\Application\Commands;

class UpdateStockCommand
{
    public function __construct(
        public readonly string $id,
        public readonly int $stock
    ) {
    }
}
