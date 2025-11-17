<?php

namespace Modules\Product\Domain\Aggregates;

use Modules\Product\Domain\Events\DomainEvent;
use Modules\Product\Domain\Events\ProductCreated;
use Modules\Product\Domain\Events\ProductDeleted;
use Modules\Product\Domain\Events\ProductUpdated;
use Modules\Product\Domain\ValueObjects\Money;
use Modules\Product\Domain\ValueObjects\ProductDescription;
use Modules\Product\Domain\ValueObjects\ProductId;
use Modules\Product\Domain\ValueObjects\ProductName;

class Product
{
    private ProductId $id;
    private ProductName $name;
    private ProductDescription $description;
    private Money $price;
    private int $stock;
    private bool $isActive;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;
    
    /** @var DomainEvent[] */
    private array $domainEvents = [];

    private function __construct(
        ProductId $id,
        ProductName $name,
        ProductDescription $description,
        Money $price,
        int $stock,
        bool $isActive
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->stock = $stock;
        $this->isActive = $isActive;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public static function create(
        ProductName $name,
        ProductDescription $description,
        Money $price,
        int $stock = 0
    ): self {
        $product = new self(
            ProductId::generate(),
            $name,
            $description,
            $price,
            $stock,
            true
        );

        $product->recordEvent(new ProductCreated(
            $product->id->value(),
            $product->name->value(),
            $product->price->amount(),
            $product->price->currency()
        ));

        return $product;
    }

    public static function reconstitute(
        ProductId $id,
        ProductName $name,
        ProductDescription $description,
        Money $price,
        int $stock,
        bool $isActive,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt
    ): self {
        $product = new self($id, $name, $description, $price, $stock, $isActive);
        $product->createdAt = $createdAt;
        $product->updatedAt = $updatedAt;
        return $product;
    }

    public function updateDetails(
        ProductName $name,
        ProductDescription $description,
        Money $price
    ): void {
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new ProductUpdated(
            $this->id->value(),
            $this->name->value(),
            $this->price->amount(),
            $this->price->currency()
        ));
    }

    public function updateStock(int $stock): void
    {
        if ($stock < 0) {
            throw new \InvalidArgumentException('Stock cannot be negative');
        }

        $this->stock = $stock;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function increaseStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive');
        }

        $this->stock += $quantity;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function decreaseStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive');
        }

        if ($this->stock < $quantity) {
            throw new \DomainException('Insufficient stock');
        }

        $this->stock -= $quantity;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function activate(): void
    {
        $this->isActive = true;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function deactivate(): void
    {
        $this->isActive = false;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function delete(): void
    {
        $this->recordEvent(new ProductDeleted($this->id->value()));
    }

    private function recordEvent(DomainEvent $event): void
    {
        $this->domainEvents[] = $event;
    }

    /**
     * @return DomainEvent[]
     */
    public function pullDomainEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }

    // Getters
    public function id(): ProductId
    {
        return $this->id;
    }

    public function name(): ProductName
    {
        return $this->name;
    }

    public function description(): ProductDescription
    {
        return $this->description;
    }

    public function price(): Money
    {
        return $this->price;
    }

    public function stock(): int
    {
        return $this->stock;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
