<?php

namespace Modules\Product\Infrastructure\EventHandlers;

use Modules\Product\Domain\Events\ProductDeleted;
use Illuminate\Support\Facades\Log;

class ProductDeletedEventHandler
{
    public function handle(ProductDeleted $event): void
    {
        // Log the event
        Log::info('Product deleted', [
            'product_id' => $event->productId,
            'occurred_on' => $event->occurredOn()->format('Y-m-d H:i:s')
        ]);

        // Here you can add additional logic like:
        // - Remove from cache
        // - Remove from search index
        // - Archive data
    }
}
