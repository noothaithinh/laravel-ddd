<?php

namespace Modules\Product\Interface\API\Controllers;

use App\Contracts\CommandBus;
use App\Contracts\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Product\Application\Commands\CreateProductCommand;
use Modules\Product\Application\Commands\DeleteProductCommand;
use Modules\Product\Application\Commands\UpdateProductCommand;
use Modules\Product\Application\Commands\UpdateStockCommand;
use Modules\Product\Application\Queries\GetAllProductsQuery;
use Modules\Product\Application\Queries\GetProductByIdQuery;
use Modules\Product\Interface\API\Requests\CreateProductRequest;
use Modules\Product\Interface\API\Requests\UpdateProductRequest;
use Modules\Product\Interface\API\Requests\UpdateStockRequest;
use Modules\Product\Interface\API\Resources\ProductResource;

class ProductController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus
    ) {
    }

    /**
     * Get all products
     */
    public function index(): JsonResponse
    {
        $page = request()->input('page', 1);
        $perPage = request()->input('per_page', 15);

        $query = new GetAllProductsQuery((int)$page, (int)$perPage);
        $productsDTO = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => ProductResource::collection($productsDTO),
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Get a single product by ID
     */
    public function show(string $id): JsonResponse
    {
        $query = new GetProductByIdQuery($id);
        $productDTO = $this->queryBus->dispatch($query);

        if (!$productDTO) {
            return response()->json([
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'data' => new ProductResource($productDTO),
        ]);
    }

    /**
     * Create a new product
     */
    public function store(CreateProductRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $command = new CreateProductCommand(
            name: $validated['name'],
            description: $validated['description'] ?? null,
            price: $validated['price'],
            currency: $validated['currency'] ?? 'USD',
            stock: $validated['stock'] ?? 0
        );

        $productDTO = $this->commandBus->dispatch($command);

        return response()->json([
            'data' => new ProductResource($productDTO),
            'message' => 'Product created successfully',
        ], 201);
    }

    /**
     * Update an existing product
     */
    public function update(UpdateProductRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();

        $command = new UpdateProductCommand(
            id: $id,
            name: $validated['name'],
            description: $validated['description'] ?? null,
            price: $validated['price'],
            currency: $validated['currency'] ?? 'USD'
        );

        $productDTO = $this->commandBus->dispatch($command);

        return response()->json([
            'data' => new ProductResource($productDTO),
            'message' => 'Product updated successfully',
        ]);
    }

    /**
     * Delete a product
     */
    public function destroy(string $id): JsonResponse
    {
        $command = new DeleteProductCommand($id);
        $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }

    /**
     * Update product stock
     */
    public function updateStock(UpdateStockRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();

        $command = new UpdateStockCommand($id, $validated['stock']);
        $productDTO = $this->commandBus->dispatch($command);

        return response()->json([
            'data' => new ProductResource($productDTO),
            'message' => 'Product stock updated successfully',
        ]);
    }
}
