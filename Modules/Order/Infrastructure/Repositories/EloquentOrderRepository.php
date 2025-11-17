<?php

namespace Modules\Order\Infrastructure\Repositories;

use Modules\Order\Domain\Aggregates\Order;
use Modules\Order\Domain\Entities\OrderItem;
use Modules\Order\Domain\Repositories\OrderRepositoryInterface;
use Modules\Order\Domain\ValueObjects\CustomerId;
use Modules\Order\Domain\ValueObjects\OrderId;
use Modules\Order\Domain\ValueObjects\OrderNumber;
use Modules\Order\Domain\ValueObjects\OrderStatus;
use Modules\Order\Domain\ValueObjects\ShippingAddress;
use Modules\Order\Infrastructure\Models\OrderItemModel;
use Modules\Order\Infrastructure\Models\OrderModel;
use Modules\Product\Domain\ValueObjects\Money;
use Modules\Product\Domain\ValueObjects\ProductId;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function save(Order $order): void
    {
        $model = OrderModel::findOrNew($order->id()->value());
        
        $model->fill([
            'id' => $order->id()->value(),
            'order_number' => $order->orderNumber()->value(),
            'customer_id' => $order->customerId()->value(),
            'status' => $order->status()->value,
            'shipping_street' => $order->shippingAddress()->street(),
            'shipping_city' => $order->shippingAddress()->city(),
            'shipping_state' => $order->shippingAddress()->state(),
            'shipping_zip_code' => $order->shippingAddress()->zipCode(),
            'shipping_country' => $order->shippingAddress()->country(),
            'total_amount' => $order->calculateTotal()->amount(),
            'currency' => $order->calculateTotal()->currency(),
            'confirmed_at' => $order->confirmedAt(),
            'shipped_at' => $order->shippedAt(),
            'delivered_at' => $order->deliveredAt(),
            'cancelled_at' => $order->cancelledAt(),
        ]);

        $model->save();

        // Delete existing items and recreate
        OrderItemModel::where('order_id', $order->id()->value())->delete();

        foreach ($order->items() as $item) {
            OrderItemModel::create([
                'order_id' => $order->id()->value(),
                'product_id' => $item->productId()->value(),
                'product_name' => $item->productName(),
                'unit_price' => $item->unitPrice()->amount(),
                'currency' => $item->unitPrice()->currency(),
                'quantity' => $item->quantity(),
                'subtotal' => $item->subtotal()->amount(),
            ]);
        }
    }

    public function findById(OrderId $id): ?Order
    {
        $model = OrderModel::with('items')->find($id->value());

        if (!$model) {
            return null;
        }

        return $this->toDomain($model);
    }

    public function findByOrderNumber(OrderNumber $orderNumber): ?Order
    {
        $model = OrderModel::with('items')
            ->where('order_number', $orderNumber->value())
            ->first();

        if (!$model) {
            return null;
        }

        return $this->toDomain($model);
    }

    public function findByCustomerId(CustomerId $customerId): array
    {
        $models = OrderModel::with('items')
            ->where('customer_id', $customerId->value())
            ->orderBy('created_at', 'desc')
            ->get();

        return $models->map(fn($model) => $this->toDomain($model))->all();
    }

    public function delete(OrderId $id): void
    {
        OrderItemModel::where('order_id', $id->value())->delete();
        OrderModel::destroy($id->value());
    }

    public function nextIdentity(): OrderId
    {
        return OrderId::generate();
    }

    private function toDomain(OrderModel $model): Order
    {
        $items = $model->items->map(function ($itemModel) {
            return OrderItem::create(
                ProductId::fromString($itemModel->product_id),
                $itemModel->product_name,
                new Money($itemModel->unit_price, $itemModel->currency),
                $itemModel->quantity
            );
        })->all();

        return Order::reconstitute(
            OrderId::fromString($model->id),
            OrderNumber::fromString($model->order_number),
            CustomerId::fromString($model->customer_id),
            ShippingAddress::create(
                $model->shipping_street,
                $model->shipping_city,
                $model->shipping_state,
                $model->shipping_zip_code,
                $model->shipping_country
            ),
            OrderStatus::from($model->status),
            $items,
            $model->confirmed_at ? new \DateTimeImmutable($model->confirmed_at->toDateTimeString()) : null,
            $model->shipped_at ? new \DateTimeImmutable($model->shipped_at->toDateTimeString()) : null,
            $model->delivered_at ? new \DateTimeImmutable($model->delivered_at->toDateTimeString()) : null,
            $model->cancelled_at ? new \DateTimeImmutable($model->cancelled_at->toDateTimeString()) : null,
            new \DateTimeImmutable($model->created_at->toDateTimeString()),
            new \DateTimeImmutable($model->updated_at->toDateTimeString())
        );
    }
}
