<?php

namespace Modules\Order\Domain\Aggregates;

use Modules\Order\Domain\Entities\OrderItem;
use Modules\Order\Domain\Events\DomainEvent;
use Modules\Order\Domain\Events\OrderCancelled;
use Modules\Order\Domain\Events\OrderCreated;
use Modules\Order\Domain\Events\OrderItemAdded;
use Modules\Order\Domain\Events\OrderItemRemoved;
use Modules\Order\Domain\Events\OrderStatusChanged;
use Modules\Order\Domain\ValueObjects\CustomerId;
use Modules\Order\Domain\ValueObjects\OrderId;
use Modules\Order\Domain\ValueObjects\OrderNumber;
use Modules\Order\Domain\ValueObjects\OrderStatus;
use Modules\Order\Domain\ValueObjects\ShippingAddress;
use Modules\Product\Domain\ValueObjects\Money;
use Modules\Product\Domain\ValueObjects\ProductId;

class Order
{
    private OrderId $id;
    private OrderNumber $orderNumber;
    private CustomerId $customerId;
    private OrderStatus $status;
    private ShippingAddress $shippingAddress;
    
    /** @var OrderItem[] */
    private array $items = [];
    
    private ?\DateTimeImmutable $confirmedAt = null;
    private ?\DateTimeImmutable $shippedAt = null;
    private ?\DateTimeImmutable $deliveredAt = null;
    private ?\DateTimeImmutable $cancelledAt = null;
    
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;
    
    /** @var DomainEvent[] */
    private array $domainEvents = [];

    private function __construct(
        OrderId $id,
        OrderNumber $orderNumber,
        CustomerId $customerId,
        ShippingAddress $shippingAddress,
        OrderStatus $status
    ) {
        $this->id = $id;
        $this->orderNumber = $orderNumber;
        $this->customerId = $customerId;
        $this->shippingAddress = $shippingAddress;
        $this->status = $status;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public static function create(
        CustomerId $customerId,
        ShippingAddress $shippingAddress,
        array $items
    ): self {
        if (empty($items)) {
            throw new \DomainException('Order must contain at least one item');
        }

        $order = new self(
            OrderId::generate(),
            OrderNumber::generate(),
            $customerId,
            $shippingAddress,
            OrderStatus::PENDING
        );

        foreach ($items as $item) {
            $order->addItem($item);
        }

        $order->recordEvent(new OrderCreated(
            $order->id->value(),
            $order->orderNumber->value(),
            $order->customerId->value(),
            $order->calculateTotal()->amount()
        ));

        return $order;
    }

    public static function reconstitute(
        OrderId $id,
        OrderNumber $orderNumber,
        CustomerId $customerId,
        ShippingAddress $shippingAddress,
        OrderStatus $status,
        array $items,
        ?\DateTimeImmutable $confirmedAt,
        ?\DateTimeImmutable $shippedAt,
        ?\DateTimeImmutable $deliveredAt,
        ?\DateTimeImmutable $cancelledAt,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt
    ): self {
        $order = new self($id, $orderNumber, $customerId, $shippingAddress, $status);
        $order->items = $items;
        $order->confirmedAt = $confirmedAt;
        $order->shippedAt = $shippedAt;
        $order->deliveredAt = $deliveredAt;
        $order->cancelledAt = $cancelledAt;
        $order->createdAt = $createdAt;
        $order->updatedAt = $updatedAt;
        return $order;
    }

    public function addItem(OrderItem $item): void
    {
        if (!$this->status->isActive()) {
            throw new \DomainException('Cannot add items to inactive order');
        }

        // Check if product already exists, update quantity instead
        $existingItem = $this->findItemByProductId($item->productId());
        if ($existingItem) {
            $existingItem->updateQuantity($existingItem->quantity() + $item->quantity());
        } else {
            $this->items[] = $item;
        }

        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new OrderItemAdded(
            $this->id->value(),
            $item->productId()->value(),
            $item->quantity()
        ));
    }

    public function removeItem(ProductId $productId): void
    {
        if (!$this->status->isActive()) {
            throw new \DomainException('Cannot remove items from inactive order');
        }

        $this->items = array_filter(
            $this->items,
            fn($item) => !$item->productId()->equals($productId)
        );

        if (empty($this->items)) {
            throw new \DomainException('Order must contain at least one item');
        }

        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new OrderItemRemoved(
            $this->id->value(),
            $productId->value()
        ));
    }

    public function updateItemQuantity(ProductId $productId, int $quantity): void
    {
        if (!$this->status->isActive()) {
            throw new \DomainException('Cannot update items in inactive order');
        }

        $item = $this->findItemByProductId($productId);
        if (!$item) {
            throw new \DomainException('Product not found in order');
        }

        $item->updateQuantity($quantity);
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function confirm(): void
    {
        $this->changeStatus(OrderStatus::CONFIRMED);
        $this->confirmedAt = new \DateTimeImmutable();
    }

    public function startProcessing(): void
    {
        $this->changeStatus(OrderStatus::PROCESSING);
    }

    public function ship(): void
    {
        $this->changeStatus(OrderStatus::SHIPPED);
        $this->shippedAt = new \DateTimeImmutable();
    }

    public function deliver(): void
    {
        $this->changeStatus(OrderStatus::DELIVERED);
        $this->deliveredAt = new \DateTimeImmutable();
    }

    public function cancel(): void
    {
        if (!$this->status->isCancellable()) {
            throw new \DomainException("Order cannot be cancelled in {$this->status->label()} status");
        }

        $this->changeStatus(OrderStatus::CANCELLED);
        $this->cancelledAt = new \DateTimeImmutable();

        $this->recordEvent(new OrderCancelled(
            $this->id->value(),
            $this->orderNumber->value()
        ));
    }

    public function refund(): void
    {
        if ($this->status !== OrderStatus::DELIVERED) {
            throw new \DomainException('Only delivered orders can be refunded');
        }

        $this->changeStatus(OrderStatus::REFUNDED);
    }

    private function changeStatus(OrderStatus $newStatus): void
    {
        if (!$this->status->canTransitionTo($newStatus)) {
            throw new \DomainException(
                "Invalid status transition from {$this->status->label()} to {$newStatus->label()}"
            );
        }

        $oldStatus = $this->status;
        $this->status = $newStatus;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new OrderStatusChanged(
            $this->id->value(),
            $oldStatus->value,
            $newStatus->value
        ));
    }

    public function updateShippingAddress(ShippingAddress $address): void
    {
        if (!in_array($this->status, [OrderStatus::PENDING, OrderStatus::CONFIRMED])) {
            throw new \DomainException('Cannot update shipping address after processing');
        }

        $this->shippingAddress = $address;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function calculateTotal(): Money
    {
        if (empty($this->items)) {
            return new Money(0, 'USD');
        }

        $total = 0;
        $currency = $this->items[0]->unitPrice()->currency();

        foreach ($this->items as $item) {
            $total += $item->subtotal()->amount();
        }

        return new Money($total, $currency);
    }

    public function totalItems(): int
    {
        return array_reduce(
            $this->items,
            fn($sum, $item) => $sum + $item->quantity(),
            0
        );
    }

    private function findItemByProductId(ProductId $productId): ?OrderItem
    {
        foreach ($this->items as $item) {
            if ($item->productId()->equals($productId)) {
                return $item;
            }
        }
        return null;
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
    public function id(): OrderId
    {
        return $this->id;
    }

    public function orderNumber(): OrderNumber
    {
        return $this->orderNumber;
    }

    public function customerId(): CustomerId
    {
        return $this->customerId;
    }

    public function status(): OrderStatus
    {
        return $this->status;
    }

    public function shippingAddress(): ShippingAddress
    {
        return $this->shippingAddress;
    }

    /**
     * @return OrderItem[]
     */
    public function items(): array
    {
        return $this->items;
    }

    public function confirmedAt(): ?\DateTimeImmutable
    {
        return $this->confirmedAt;
    }

    public function shippedAt(): ?\DateTimeImmutable
    {
        return $this->shippedAt;
    }

    public function deliveredAt(): ?\DateTimeImmutable
    {
        return $this->deliveredAt;
    }

    public function cancelledAt(): ?\DateTimeImmutable
    {
        return $this->cancelledAt;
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
