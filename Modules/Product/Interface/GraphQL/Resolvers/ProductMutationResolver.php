<?php

namespace Modules\Product\Interface\GraphQL\Resolvers;

use Modules\Product\Application\Commands\CreateProductCommand;
use Modules\Product\Application\Commands\DeleteProductCommand;
use Modules\Product\Application\Commands\UpdateProductCommand;
use Modules\Product\Application\Commands\UpdateStockCommand;
use Modules\Product\Application\CommandHandlers\CreateProductHandler;
use Modules\Product\Application\CommandHandlers\DeleteProductHandler;
use Modules\Product\Application\CommandHandlers\UpdateProductHandler;
use Modules\Product\Application\CommandHandlers\UpdateStockHandler;
use Modules\Product\Interface\GraphQL\Inputs\CreateProductInput;
use Modules\Product\Interface\GraphQL\Inputs\UpdateProductInput;
use Modules\Product\Interface\GraphQL\Types\ProductType;
use TheCodingMachine\GraphQLite\Annotations\Mutation;

class ProductMutationResolver
{
    public function __construct(
        private CreateProductHandler $createProductHandler,
        private UpdateProductHandler $updateProductHandler,
        private DeleteProductHandler $deleteProductHandler,
        private UpdateStockHandler $updateStockHandler
    ) {
    }

    /**
     * Create a new product
     */
    #[Mutation(name: 'createProduct')]
    public function createProduct(CreateProductInput $input): ProductType
    {
        // Convert GraphQL Input directly to Command
        $command = new CreateProductCommand(
            name: $input->name,
            description: $input->description,
            price: $input->price,
            currency: $input->currency,
            stock: $input->stock
        );

        $productDTO = $this->createProductHandler->handle($command);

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
     * Update an existing product
     */
    #[Mutation(name: 'updateProduct')]
    public function updateProduct(UpdateProductInput $input): ProductType
    {
        // Convert GraphQL Input directly to Command
        $command = new UpdateProductCommand(
            id: $input->id,
            name: $input->name,
            description: $input->description,
            price: $input->price,
            currency: $input->currency
        );

        $productDTO = $this->updateProductHandler->handle($command);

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
     * Delete a product
     */
    #[Mutation(name: 'deleteProduct')]
    public function deleteProduct(string $id): bool
    {
        $command = new DeleteProductCommand($id);
        $this->deleteProductHandler->handle($command);

        return true;
    }

    /**
     * Update product stock
     */
    #[Mutation(name: 'updateProductStock')]
    public function updateStock(string $id, int $stock): ProductType
    {
        $command = new UpdateStockCommand($id, $stock);
        $productDTO = $this->updateStockHandler->handle($command);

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
}
