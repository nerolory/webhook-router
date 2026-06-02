<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON-ресурс заказа.
 *
 * @mixin Order
 */
class OrderResource extends JsonResource
{
    /**
     * Преобразует модель в JSON-массив.
     *
     * @param  Request $request Входящий HTTP-запрос.
     *
     * @return array{id: string, status: string, total: int, payment_method_id: int}
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'status'            => $this->status,
            'total'             => $this->total,
            'payment_method_id' => $this->payment_method_id,
            'created_at'        => $this->created_at?->toIso8601String(),
        ];
    }
}
