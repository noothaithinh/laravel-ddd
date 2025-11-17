<?php

namespace Modules\Product\Application\CommandHandlers;

use Modules\Product\Application\Commands\DeleteProductCommand;
use Modules\Product\Domain\Repositories\ProductRepositoryInterface;
use Modules\Product\Domain\ValueObjects\ProductId;

class DeleteProductHandler
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    public function handle(DeleteProductCommand $command): void
    {
        $productId = ProductId::fromString($command->id);
        $product = $this->productRepository->findById($productId);

        if (!$product) {
            throw new \DomainException("Product not found with ID: {$command->id}");
        }

        $product->delete();

        // Dispatch domain events
        foreach ($product->pullDomainEvents() as $event) {
            event($event);
        }

        $this->productRepository->delete($productId);
    }
}
