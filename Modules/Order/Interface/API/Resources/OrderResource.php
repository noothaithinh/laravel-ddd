<?php

namespace Modules\Order\Interface\API\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Order\Application\DTOs\OrderDTO;

class OrderResource extends JsonResource
{
    /**
     * @param OrderDTO $resource
     */
    public function toArray($request): array
    {
        /** @var OrderDTO $order */
        $order = $this->resource;

        return [
            'id' => $order->id,
            'order_number' => $order->orderNumber,
            'customer_id' => $order->customerId,
            'status' => $order->status,
            'status_label' => $this->getStatusLabel($order->status),
            'shipping_address' => $order->shippingAddress,
            'items' => $order->items,
            'total_amount' => $order->totalAmount,
            'formatted_total' => $order->currency . ' ' . number_format($order->totalAmount, 2),
            'currency' => $order->currency,
            'total_items' => $order->totalItems,
            'is_active' => !in_array($order->status, ['cancelled', 'refunded', 'delivered']),
            'is_cancellable' => in_array($order->status, ['pending', 'confirmed', 'processing']),
            'confirmed_at' => $order->confirmedAt,
            'shipped_at' => $order->shippedAt,
            'delivered_at' => $order->deliveredAt,
            'cancelled_at' => $order->cancelledAt,
            'created_at' => $order->createdAt,
            'updated_at' => $order->updatedAt,
        ];
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
            default => $status,
        };
    }
}
