<?php

namespace Modules\Product\Domain\ValueObjects;

use InvalidArgumentException;

class ProductName
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        
        if (empty($value)) {
            throw new InvalidArgumentException('Product name cannot be empty');
        }

        if (strlen($value) < 3) {
            throw new InvalidArgumentException('Product name must be at least 3 characters');
        }

        if (strlen($value) > 255) {
            throw new InvalidArgumentException('Product name cannot exceed 255 characters');
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
