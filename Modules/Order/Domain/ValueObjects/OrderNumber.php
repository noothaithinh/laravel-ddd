<?php

namespace Modules\Order\Domain\ValueObjects;

class OrderNumber
{
    private string $value;

    private function __construct(string $value)
    {
        if (empty($value)) {
            throw new \InvalidArgumentException('Order number cannot be empty');
        }

        if (!preg_match('/^ORD-\d{8}-\d{4}$/', $value)) {
            throw new \InvalidArgumentException('Invalid order number format. Expected: ORD-YYYYMMDD-XXXX');
        }

        $this->value = $value;
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public static function generate(): self
    {
        $date = date('Ymd');
        $random = str_pad((string)rand(0, 9999), 4, '0', STR_PAD_LEFT);
        return new self("ORD-{$date}-{$random}");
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
