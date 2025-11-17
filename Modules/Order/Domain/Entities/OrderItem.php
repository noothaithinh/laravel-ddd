<?php

namespace Modules\Order\Domain\Entities;

use Modules\Product\Domain\ValueObjects\Money;
use Modules\Product\Domain\ValueObjects\ProductId;

class OrderItem
{
    private function __construct(
        private ProductId $productId,
        private string $productName,
        private Money $unitPrice,
        private int $quantity
    ) {
        $this->validate();
    }

    public static function create(
        ProductId $productId,
        string $productName,
        Money $unitPrice,
        int $quantity
    ): self {
        return new self($productId, $productName, $unitPrice, $quantity);
    }

    private function validate(): void
    {
        if ($this->quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero');
        }

        if (empty($this->productName)) {
            throw new \InvalidArgumentException('Product name cannot be empty');
        }
    }

    public function productId(): ProductId
    {
        return $this->productId;
    }

    public function productName(): string
    {
        return $this->productName;
    }

    public function unitPrice(): Money
    {
        return $this->unitPrice;
    }

    public function quantity(): int
    {
        return $this->quantity;
    }

    public function updateQuantity(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero');
        }

        $this->quantity = $quantity;
    }

    public function subtotal(): Money
    {
        return new Money(
            $this->unitPrice->amount() * $this->quantity,
            $this->unitPrice->currency()
        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId->value(),
            'product_name' => $this->productName,
            'unit_price' => $this->unitPrice->amount(),
            'currency' => $this->unitPrice->currency(),
            'quantity' => $this->quantity,
            'subtotal' => $this->subtotal()->amount(),
        ];
    }
}
