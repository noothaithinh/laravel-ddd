<?php

namespace Modules\Order\Interface\GraphQL\Types;

use Modules\Order\Application\DTOs\OrderDTO;
use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

#[Type(class: OrderDTO::class, name: "OrderType")]
class OrderType
{
    #[Field]
    public function id(OrderDTO $order): string
    {
        return $order->id;
    }

    #[Field]
    public function orderNumber(OrderDTO $order): string
    {
        return $order->orderNumber;
    }

    #[Field]
    public function customerId(OrderDTO $order): string
    {
        return $order->customerId;
    }

    #[Field]
    public function status(OrderDTO $order): string
    {
        return $order->status;
    }

    #[Field]
    public function statusLabel(OrderDTO $order): string
    {
        return match ($order->status) {
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
            default => $order->status,
        };
    }

    #[Field]
    public function shippingAddress(OrderDTO $order): ShippingAddressType
    {
        return new ShippingAddressType($order->shippingAddress);
    }

    /**
     * @return OrderItemType[]
     */
    #[Field]
    public function items(OrderDTO $order): array
    {
        return array_map(
            fn(array $item) => new OrderItemType($item),
            $order->items
        );
    }

    #[Field]
    public function totalAmount(OrderDTO $order): float
    {
        return $order->totalAmount;
    }

    #[Field]
    public function formattedTotal(OrderDTO $order): string
    {
        return $order->currency . ' ' . number_format($order->totalAmount, 2);
    }

    #[Field]
    public function currency(OrderDTO $order): string
    {
        return $order->currency;
    }

    #[Field]
    public function totalItems(OrderDTO $order): int
    {
        return $order->totalItems;
    }

    #[Field]
    public function confirmedAt(OrderDTO $order): ?string
    {
        return $order->confirmedAt;
    }

    #[Field]
    public function shippedAt(OrderDTO $order): ?string
    {
        return $order->shippedAt;
    }

    #[Field]
    public function deliveredAt(OrderDTO $order): ?string
    {
        return $order->deliveredAt;
    }

    #[Field]
    public function cancelledAt(OrderDTO $order): ?string
    {
        return $order->cancelledAt;
    }

    #[Field]
    public function createdAt(OrderDTO $order): string
    {
        return $order->createdAt;
    }

    #[Field]
    public function updatedAt(OrderDTO $order): string
    {
        return $order->updatedAt;
    }

    #[Field]
    public function isActive(OrderDTO $order): bool
    {
        return !in_array($order->status, ['cancelled', 'refunded', 'delivered']);
    }

    #[Field]
    public function isCancellable(OrderDTO $order): bool
    {
        return in_array($order->status, ['pending', 'confirmed', 'processing']);
    }
}
