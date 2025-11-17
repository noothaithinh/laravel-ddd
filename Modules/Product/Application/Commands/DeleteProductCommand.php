<?php

namespace Modules\Product\Application\Commands;

class DeleteProductCommand
{
    public function __construct(
        public readonly string $id
    ) {
    }
}
