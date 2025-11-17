<?php

namespace Modules\Product\Application\CommandHandlers;

use Modules\Product\Application\Commands\CreateProductCommand;
use Modules\Product\Application\DTOs\ProductDTO;
use Modules\Product\Domain\Aggregates\Product;
use Modules\Product\Domain\Repositories\ProductRepositoryInterface;
use Modules\Product\Domain\ValueObjects\Money;
use Modules\Product\Domain\ValueObjects\ProductDescription;
use Modules\Product\Domain\ValueObjects\ProductName;

class CreateProductHandler
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    public function handle(CreateProductCommand $command): ProductDTO
    {
        $product = Product::create(
            new ProductName($command->name),
            new ProductDescription($command->description),
            new Money($command->price, $command->currency),
            $command->stock
        );

        $this->productRepository->save($product);

        // Dispatch domain events
        foreach ($product->pullDomainEvents() as $event) {
            event($event);
        }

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
