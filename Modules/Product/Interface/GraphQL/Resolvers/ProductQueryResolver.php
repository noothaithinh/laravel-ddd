<?php

namespace Modules\Product\Interface\GraphQL\Resolvers;

use Modules\Product\Application\QueryHandlers\GetAllProductsHandler;
use Modules\Product\Application\QueryHandlers\GetProductByIdHandler;
use Modules\Product\Application\Queries\GetAllProductsQuery;
use Modules\Product\Application\Queries\GetProductByIdQuery;
use Modules\Product\Interface\GraphQL\Types\ProductType;
use TheCodingMachine\GraphQLite\Annotations\Query;

class ProductQueryResolver
{
    public function __construct(
        private GetProductByIdHandler $getProductByIdHandler,
        private GetAllProductsHandler $getAllProductsHandler
    ) {
    }

    /**
     * Get a product by ID
     */
    #[Query(name: 'product')]
    public function getProduct(string $id): ?ProductType
    {
        $query = new GetProductByIdQuery($id);
        $productDTO = $this->getProductByIdHandler->handle($query);

        if (!$productDTO) {
            return null;
        }

        return new ProductType(
            id: $productDTO->id,
            name: $productDTO->name,
            description: $productDTO->description,
            price: $productDTO->price,
            currency: $productDTO->currency,
            stock: $productDTO->stock,
            isActive: $productDTO->isActive,
            createdAt: $productDTO->createdAt,
            updatedAt: $productDTO->updatedAt
        );
    }

    /**
     * Get all products with pagination
     *
     * @return ProductType[]
     */
    #[Query(name: 'products')]
    public function getProducts(int $page = 1, int $perPage = 15): array
    {
        $query = new GetAllProductsQuery($page, $perPage);
        $productsDTO = $this->getAllProductsHandler->handle($query);

        return array_map(function ($productDTO) {
            return new ProductType(
                id: $productDTO->id,
                name: $productDTO->name,
                description: $productDTO->description,
                price: $productDTO->price,
                currency: $productDTO->currency,
                stock: $productDTO->stock,
                isActive: $productDTO->isActive,
                createdAt: $productDTO->createdAt,
                updatedAt: $productDTO->updatedAt
            );
        }, $productsDTO);
    }
}
