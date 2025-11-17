<?php

namespace Modules\Product\Domain\ValueObjects;

use InvalidArgumentException;

class ProductDescription
{
    private ?string $value;

    public function __construct(?string $value)
    {
        if ($value !== null && strlen($value) > 5000) {
            throw new InvalidArgumentException('Product description cannot exceed 5000 characters');
        }

        $this->value = $value;
    }

    public function value(): ?string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value ?? '';
    }
}
