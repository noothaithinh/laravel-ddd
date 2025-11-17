<?php

namespace Modules\Order\Application\CommandHandlers;

use Modules\Order\Application\Commands\CreateOrderCommand;
use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Domain\Aggregates\Order;
use Modules\Order\Domain\Entities\OrderItem;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;
use Modules\Order\Domain\ValueObjects\CustomerId;
use Modules\Order\Domain\ValueObjects\ShippingAddress;
use Modules\Product\Domain\ValueObjects\Money;
use Modules\Product\Domain\ValueObjects\ProductId;

class CreateOrderHandler
{
    public function __construct(
        private OrderRepositoryInterface $repository
    ) {}

    public function handle(CreateOrderCommand $command): OrderDTO
    {
        $customerId = CustomerId::fromString($command->customerId);
        
        $shippingAddress = ShippingAddress::create(
            $command->street,
            $command->city,
            $command->state,
            $command->zipCode,
            $command->country
        );

        $items = [];
        foreach ($command->items as $itemData) {
            $items[] = OrderItem::create(
                ProductId::fromString($itemData['product_id']),
                $itemData['product_name'],
                new Money($itemData['price'], $itemData['currency']),
                $itemData['quantity']
            );
        }

        $order = Order::create($customerId, $shippingAddress, $items);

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
