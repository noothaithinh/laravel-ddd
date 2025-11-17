<?php

namespace Modules\Product\Interface\GraphQL\Resolvers;

use Joselfonseca\LaravelTactician\CommandBusInterface;
use Modules\Product\Application\Commands\CreateProductCommand;
use Modules\Product\Application\Commands\DeleteProductCommand;
use Modules\Product\Application\Commands\UpdateProductCommand;
use Modules\Product\Application\Commands\UpdateStockCommand;
use Modules\Product\Application\DTOs\ProductDTO;
use Modules\Product\Interface\GraphQL\Inputs\CreateProductInput;
use Modules\Product\Interface\GraphQL\Inputs\UpdateProductInput;
use TheCodingMachine\GraphQLite\Annotations\Mutation;

class ProductMutationResolver
{
    public function __construct(
        private CommandBusInterface $commandBus
    ) {
    }

    /**
     * Create a new product
     */
    #[Mutation(name: 'createProduct')]
    public function createProduct(CreateProductInput $input): ProductDTO
    {
        $command = new CreateProductCommand(
            name: $input->name,
            description: $input->description,
            price: $input->price,
            currency: $input->currency,
            stock: $input->stock
        );

        return $this->commandBus->dispatch($command);
    }

    /**
     * Update an existing product
     */
    #[Mutation(name: 'updateProduct')]
    public function updateProduct(UpdateProductInput $input): ProductDTO
    {
        $command = new UpdateProductCommand(
            id: $input->id,
            name: $input->name,
            description: $input->description,
            price: $input->price,
            currency: $input->currency
        );

        return $this->commandBus->dispatch($command);
    }

    /**
     * Delete a product
     */
    #[Mutation(name: 'deleteProduct')]
    public function deleteProduct(string $id): bool
    {
        $command = new DeleteProductCommand($id);
        $this->commandBus->dispatch($command);

        return true;
    }

    /**
     * Update product stock
     */
    #[Mutation(name: 'updateProductStock')]
    public function updateStock(string $id, int $stock): ProductDTO
    {
        $command = new UpdateStockCommand($id, $stock);
        return $this->commandBus->dispatch($command);
    }
}
