<?php

namespace Modules\Order\Interface\API\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Order\Application\Commands\CreateOrderCommand;
use Modules\Order\Application\Commands\UpdateOrderStatusCommand;
use Modules\Order\Application\CommandHandlers\CreateOrderHandler;
use Modules\Order\Application\CommandHandlers\UpdateOrderStatusHandler;
use Modules\Order\Application\Queries\GetOrderByIdQuery;
use Modules\Order\Application\Queries\GetOrdersByCustomerQuery;
use Modules\Order\Application\QueryHandlers\GetOrderByIdHandler;
use Modules\Order\Application\QueryHandlers\GetOrdersByCustomerHandler;
use Modules\Order\Interface\API\Requests\CreateOrderRequest;
use Modules\Order\Interface\API\Requests\UpdateOrderStatusRequest;
use Modules\Order\Interface\API\Resources\OrderResource;

class OrderController extends Controller
{
    public function __construct(
        private GetOrderByIdHandler $getOrderByIdHandler,
        private GetOrdersByCustomerHandler $getOrdersByCustomerHandler,
        private CreateOrderHandler $createOrderHandler,
        private UpdateOrderStatusHandler $updateOrderStatusHandler
    ) {}

    /**
     * Get orders by customer ID
     */
    public function index(string $customerId): JsonResponse
    {
        $query = new GetOrdersByCustomerQuery($customerId);
        $orders = $this->getOrdersByCustomerHandler->handle($query);

        return response()->json([
            'data' => OrderResource::collection(collect($orders)),
            'meta' => [
                'total' => count($orders),
            ],
        ]);
    }

    /**
     * Get single order
     */
    public function show(string $id): JsonResponse
    {
        $query = new GetOrderByIdQuery($id);
        $order = $this->getOrderByIdHandler->handle($query);

        if (!$order) {
            return response()->json([
                'error' => 'Order not found',
            ], 404);
        }

        return response()->json([
            'data' => new OrderResource($order),
        ]);
    }

    /**
     * Create new order
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $command = new CreateOrderCommand(
            customerId: $validated['customer_id'],
            items: $validated['items'],
            street: $validated['shipping_address']['street'],
            city: $validated['shipping_address']['city'],
            state: $validated['shipping_address']['state'],
            zipCode: $validated['shipping_address']['zip_code'],
            country: $validated['shipping_address']['country']
        );

        $order = $this->createOrderHandler->handle($command);

        return response()->json([
            'data' => new OrderResource($order),
            'message' => 'Order created successfully',
        ], 201);
    }

    /**
     * Update order status
     */
    public function updateStatus(string $id, UpdateOrderStatusRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $command = new UpdateOrderStatusCommand(
            orderId: $id,
            status: $validated['status']
        );

        try {
            $order = $this->updateOrderStatusHandler->handle($command);

            return response()->json([
                'data' => new OrderResource($order),
                'message' => 'Order status updated successfully',
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Confirm order
     */
    public function confirm(string $id): JsonResponse
    {
        $command = new UpdateOrderStatusCommand($id, 'confirm');

        try {
            $order = $this->updateOrderStatusHandler->handle($command);

            return response()->json([
                'data' => new OrderResource($order),
                'message' => 'Order confirmed successfully',
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Cancel order
     */
    public function cancel(string $id): JsonResponse
    {
        $command = new UpdateOrderStatusCommand($id, 'cancel');

        try {
            $order = $this->updateOrderStatusHandler->handle($command);

            return response()->json([
                'data' => new OrderResource($order),
                'message' => 'Order cancelled successfully',
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Ship order
     */
    public function ship(string $id): JsonResponse
    {
        $command = new UpdateOrderStatusCommand($id, 'ship');

        try {
            $order = $this->updateOrderStatusHandler->handle($command);

            return response()->json([
                'data' => new OrderResource($order),
                'message' => 'Order marked as shipped',
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 422);
        }
    }
}
