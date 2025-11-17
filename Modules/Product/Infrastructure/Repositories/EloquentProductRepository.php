<?php

namespace Modules\Product\Infrastructure\Repositories;

use Modules\Product\Domain\Aggregates\Product;
use Modules\Product\Domain\Repositories\ProductRepositoryInterface;
use Modules\Product\Domain\ValueObjects\Money;
use Modules\Product\Domain\ValueObjects\ProductDescription;
use Modules\Product\Domain\ValueObjects\ProductId;
use Modules\Product\Domain\ValueObjects\ProductName;
use Modules\Product\Infrastructure\Models\ProductModel;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function save(Product $product): void
    {
        ProductModel::updateOrCreate(
            ['id' => $product->id()->value()],
            [
                'name' => $product->name()->value(),
                'description' => $product->description()->value(),
                'price' => $product->price()->amount(),
                'currency' => $product->price()->currency(),
                'stock' => $product->stock(),
                'is_active' => $product->isActive(),
            ]
        );
    }

    public function findById(ProductId $id): ?Product
    {
        $model = ProductModel::find($id->value());

        if (!$model) {
            return null;
        }

        return $this->toDomain($model);
    }

    public function findAll(int $page = 1, int $perPage = 15): array
    {
        $models = ProductModel::orderBy('created_at', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return $models->map(fn($model) => $this->toDomain($model))->all();
    }

    public function delete(ProductId $id): void
    {
        ProductModel::where('id', $id->value())->delete();
    }

    public function exists(ProductId $id): bool
    {
        return ProductModel::where('id', $id->value())->exists();
    }

    private function toDomain(ProductModel $model): Product
    {
        return Product::reconstitute(
            ProductId::fromString($model->id),
            new ProductName($model->name),
            new ProductDescription($model->description),
            new Money($model->price, $model->currency),
            $model->stock,
            $model->is_active,
            new \DateTimeImmutable($model->created_at->toDateTimeString()),
            new \DateTimeImmutable($model->updated_at->toDateTimeString())
        );
    }
}
