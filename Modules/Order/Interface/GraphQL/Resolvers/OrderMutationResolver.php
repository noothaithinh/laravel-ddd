<?php

namespace Modules\Order\Interface\GraphQL\Resolvers;

use Modules\Order\Application\Commands\CreateOrderCommand;
use Modules\Order\Application\Commands\UpdateOrderStatusCommand;
use Modules\Order\Application\CommandHandlers\CreateOrderHandler;
use Modules\Order\Application\CommandHandlers\UpdateOrderStatusHandler;
use Modules\Order\Application\DTOs\OrderDTO;
use Modules\Order\Interface\GraphQL\Inputs\CreateOrderInput;
use Modules\Order\Interface\GraphQL\Inputs\UpdateOrderStatusInput;
use TheCodingMachine\GraphQLite\Annotations\Mutation;

class OrderMutationResolver
{
    public function __construct(
        private CreateOrderHandler $createOrderHandler,
        private UpdateOrderStatusHandler $updateOrderStatusHandler
    ) {}

    #[Mutation]
    public function createOrder(CreateOrderInput $input): OrderDTO
    {
        $items = array_map(function ($item) {
            return [
                'product_id' => $item->productId,
                'product_name' => $item->productName,
                'price' => $item->price,
                'currency' => $item->currency,
                'quantity' => $item->quantity,
            ];
        }, $input->items);

        $command = new CreateOrderCommand(
            customerId: $input->customerId,
            items: $items,
            street: $input->street,
            city: $input->city,
            state: $input->state,
            zipCode: $input->zipCode,
            country: $input->country
        );

        return $this->createOrderHandler->handle($command);
    }

    #[Mutation]
    public function updateOrderStatus(UpdateOrderStatusInput $input): OrderDTO
    {
        $command = new UpdateOrderStatusCommand(
            orderId: $input->orderId,
            status: $input->status
        );

        return $this->updateOrderStatusHandler->handle($command);
    }

    #[Mutation]
    public function confirmOrder(string $orderId): OrderDTO
    {
        $command = new UpdateOrderStatusCommand($orderId, 'confirm');
        return $this->updateOrderStatusHandler->handle($command);
    }

    #[Mutation]
    public function cancelOrder(string $orderId): OrderDTO
    {
        $command = new UpdateOrderStatusCommand($orderId, 'cancel');
        return $this->updateOrderStatusHandler->handle($command);
    }

    #[Mutation]
    public function shipOrder(string $orderId): OrderDTO
    {
        $command = new UpdateOrderStatusCommand($orderId, 'ship');
        return $this->updateOrderStatusHandler->handle($command);
    }
}
