<?php

namespace Modules\Product\Infrastructure\EventHandlers;

use Modules\Product\Domain\Events\ProductUpdated;
use Illuminate\Support\Facades\Log;

class ProductUpdatedEventHandler
{
    public function handle(ProductUpdated $event): void
    {
        // Log the event
        Log::info('Product updated', [
            'product_id' => $event->productId,
            'name' => $event->name,
            'price' => $event->price,
            'currency' => $event->currency,
            'occurred_on' => $event->occurredOn()->format('Y-m-d H:i:s')
        ]);

        // Here you can add additional logic like:
        // - Clear cache
        // - Update search index
        // - Notify subscribers
    }
}
