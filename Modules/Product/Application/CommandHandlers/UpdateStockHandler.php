<?php

namespace Modules\Product\Application\CommandHandlers;

use Modules\Product\Application\Commands\UpdateStockCommand;
use Modules\Product\Application\DTOs\ProductDTO;
use Modules\Product\Domain\Repositories\ProductRepositoryInterface;
use Modules\Product\Domain\ValueObjects\ProductId;

class UpdateStockHandler
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    public function handle(UpdateStockCommand $command): ProductDTO
    {
        $productId = ProductId::fromString($command->id);
        $product = $this->productRepository->findById($productId);

        if (!$product) {
            throw new \DomainException("Product not found with ID: {$command->id}");
        }

        $product->updateStock($command->stock);
        $this->productRepository->save($product);

        return new ProductDTO(
            id: $product->id()->value(),
            name: $product->name()->value(),
            description: $product->description()->value(),
            price: $product->price()->amount(),
            currency: $product->price()->currency(),
            stock: $product->stock(),
            isActive: $product->isActive(),
            createdAt: $product->createdAt()->format('Y-m-d H:i:s'),
            updatedAt: $product->updatedAt()->format('Y-m-d H:i:s')
        );
    }
}
