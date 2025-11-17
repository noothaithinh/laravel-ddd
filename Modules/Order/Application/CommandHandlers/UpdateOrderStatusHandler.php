<?php

namespace Modules\Order\Application\CommandHandlers;

use Modules\Order\Application\Commands\UpdateOrderStatusCommand;
use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Domain\Aggregates\Order;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;
use Modules\Order\Domain\ValueObjects\OrderId;

class UpdateOrderStatusHandler
{
    public function __construct(
        private OrderRepositoryInterface $repository
    ) {}

    public function handle(UpdateOrderStatusCommand $command): OrderDTO
    {
        $orderId = OrderId::fromString($command->orderId);
        $order = $this->repository->findById($orderId);

        if (!$order) {
            throw new \DomainException('Order not found');
        }

        match ($command->status) {
            'confirm' => $order->confirm(),
            'process' => $order->startProcessing(),
            'ship' => $order->ship(),
            'deliver' => $order->deliver(),
            'cancel' => $order->cancel(),
            'refund' => $order->refund(),
            default => throw new \InvalidArgumentException("Invalid status: {$command->status}")
        };

        $this->repository->save($order);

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
