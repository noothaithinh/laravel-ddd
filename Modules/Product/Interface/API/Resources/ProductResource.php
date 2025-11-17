<?php

namespace Modules\Product\Interface\API\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Application\DTOs\ProductDTO;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        /** @var ProductDTO $product */
        $product = $this->resource;

        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'currency' => $product->currency,
            'formatted_price' => "{$product->currency} {$product->price}",
            'stock' => $product->stock,
            'is_in_stock' => $product->stock > 0,
            'is_active' => $product->isActive,
            'created_at' => $product->createdAt,
            'updated_at' => $product->updatedAt,
        ];
    }
}
