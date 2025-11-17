<?php

namespace Modules\Product\Application\QueryHandlers;

use Modules\Product\Application\DTOs\ProductDTO;
use Modules\Product\Application\Queries\GetProductByIdQuery;
use Modules\Product\Domain\Repositories\ProductRepositoryInterface;
use Modules\Product\Domain\ValueObjects\ProductId;

class GetProductByIdHandler
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    public function handle(GetProductByIdQuery $query): ?ProductDTO
    {
        $productId = ProductId::fromString($query->id);
        $product = $this->productRepository->findById($productId);

        if (!$product) {
            return null;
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
