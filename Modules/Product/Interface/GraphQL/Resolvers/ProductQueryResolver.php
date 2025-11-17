<?php

namespace Modules\Product\Interface\GraphQL\Resolvers;

use Joselfonseca\LaravelTactician\CommandBusInterface;
use Modules\Product\Application\DTOs\ProductDTO;
use Modules\Product\Application\Queries\GetAllProductsQuery;
use Modules\Product\Application\Queries\GetProductByIdQuery;
use TheCodingMachine\GraphQLite\Annotations\Query;

class ProductQueryResolver
{
    public function __construct(
        private CommandBusInterface $commandBus
    ) {
    }

    /**
     * Get a product by ID
     */
    #[Query(name: 'product')]
    public function getProduct(string $id): ?ProductDTO
    {
        $query = new GetProductByIdQuery($id);
        return $this->commandBus->dispatch($query);
    }

    /**
     * Get all products with pagination
     *
     * @return ProductDTO[]
     */
    #[Query(name: 'products')]
    public function getProducts(int $page = 1, int $perPage = 15): array
    {
        $query = new GetAllProductsQuery($page, $perPage);
        return $this->commandBus->dispatch($query);
    }
}
