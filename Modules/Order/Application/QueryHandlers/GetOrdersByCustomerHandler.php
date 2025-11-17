<?php

namespace Modules\Order\Application\QueryHandlers;

use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Application\Queries\GetOrdersByCustomerQuery;
use Modules\Order\Domain\Aggregates\Order;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;
use Modules\Order\Domain\ValueObjects\CustomerId;

class GetOrdersByCustomerHandler
{
    public function __construct(
        private OrderRepositoryInterface $repository
    ) {}

    public function handle(GetOrdersByCustomerQuery $query): array
    {
        $customerId = CustomerId::fromString($query->customerId);
        $orders = $this->repository->findByCustomerId($customerId);

        return array_map(
            fn(Order $order) => $this->mapToDTO($order),
            $orders
        );
    }

    private function mapToDTO(Order $order): OrderDTO
    {
        return new OrderDTO(
            id: $order->id()->value(),
            orderNumber: $order->orderNumber()->value(),
            customerId: $order->customerId()->value(),
            status: $order->status()->value,
            shippingAddress: $order->shippingAddress()->toArray(),
            items: array_map(fn($item) => $item->toArray(), $order->items()),
            totalAmount: $order->calculateTotal()->amount(),
            currency: $order->calculateTotal()->currency(),
            totalItems: $order->totalItems(),
            confirmedAt: $order->confirmedAt()?->format('Y-m-d H:i:s'),
            shippedAt: $order->shippedAt()?->format('Y-m-d H:i:s'),
            deliveredAt: $order->deliveredAt()?->format('Y-m-d H:i:s'),
            cancelledAt: $order->cancelledAt()?->format('Y-m-d H:i:s'),
            createdAt: $order->createdAt()->format('Y-m-d H:i:s'),
            updatedAt: $order->updatedAt()->format('Y-m-d H:i:s')
        );
    }
}
