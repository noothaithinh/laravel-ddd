<?php

namespace Modules\Product\Domain\Repositories;

use Modules\Product\Domain\Aggregates\Product;
use Modules\Product\Domain\ValueObjects\ProductId;

interface ProductRepositoryInterface
{
    public function save(Product $product): void;

    public function findById(ProductId $id): ?Product;

    public function findAll(int $page = 1, int $perPage = 15): array;

    public function delete(ProductId $id): void;

    public function exists(ProductId $id): bool;
}
