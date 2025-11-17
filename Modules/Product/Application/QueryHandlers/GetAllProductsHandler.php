<?php

namespace Modules\Product\Application\QueryHandlers;

use Modules\Product\Application\DTOs\ProductDTO;
use Modules\Product\Application\Queries\GetAllProductsQuery;
use Modules\Product\Domain\Repositories\ProductRepositoryInterface;

class GetAllProductsHandler
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    /**
     * @return ProductDTO[]
     */
    public function handle(GetAllProductsQuery $query): array
    {
        $products = $this->productRepository->findAll($query->page, $query->perPage);

        return array_map(function ($product) {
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
        }, $products);
    }
}
