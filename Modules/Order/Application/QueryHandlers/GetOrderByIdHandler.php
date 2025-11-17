<?php

namespace Modules\Order\Application\QueryHandlers;

use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Application\Queries\GetOrderByIdQuery;
use Modules\Order\Domain\Aggregates\Order;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;
use Modules\Order\Domain\ValueObjects\OrderId;

class GetOrderByIdHandler
{
    public function __construct(
        private OrderRepositoryInterface $repository
    ) {}

    public function handle(GetOrderByIdQuery $query): ?OrderDTO
    {
        $orderId = OrderId::fromString($query->orderId);
        $order = $this->repository->findById($orderId);

        if (!$order) {
            return null;
        }

        return $this->mapToDTO($order);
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
