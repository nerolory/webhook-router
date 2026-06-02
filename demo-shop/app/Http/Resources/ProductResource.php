<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON-ресурс товара.
 *
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * Преобразует модель в JSON-массив.
     *
     * @param  Request $request Входящий HTTP-запрос.
     *
     * @return array{id: int, name: string, slug: string, description: string, price: int, stock: int}
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,
        ];
    }
}
