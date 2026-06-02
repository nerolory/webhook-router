<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

/**
 * JSON-ресурс корзины.
 */
class CartResource extends JsonResource
{
    /**
     * Преобразует данные корзины в JSON-массив.
     *
     * @param  Request $request Входящий HTTP-запрос.
     *
     * @return array{items: array<int, array{product_id: string, name: string, price: int, quantity: int}>, total: int}
     */
    public function toArray(Request $request): array
    {
        /** @var Collection<int, array{product_id: string, name: string, price: int, quantity: int}> $items */
        $items = $this->resource['items'];

        return [
            'items' => $items->values(),
            'total' => (int) $this->resource['total'],
        ];
    }
}
