<?php

namespace Modules\Product\Infrastructure\EventHandlers;

use Modules\Product\Domain\Events\ProductCreated;
use Illuminate\Support\Facades\Log;

class ProductCreatedEventHandler
{
    public function handle(ProductCreated $event): void
    {
        // Log the event
        Log::info('Product created', [
            'product_id' => $event->productId,
            'name' => $event->name,
            'price' => $event->price,
            'currency' => $event->currency,
            'occurred_on' => $event->occurredOn()->format('Y-m-d H:i:s')
        ]);

        // Here you can add additional logic like:
        // - Send notification
        // - Update cache
        // - Sync with external systems
        // - Publish to message queue
    }
}
