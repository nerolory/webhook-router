<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Позиция заказа.
 *
 * @property int    $id
 * @property int    $order_id
 * @property string $product_id
 * @property string $name
 * @property int    $price
 * @property int    $quantity
 */
class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'name',
        'price',
        'quantity',
    ];

    /**
     * Определяет привязку типов атрибутов.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price'    => 'integer',
            'quantity' => 'integer',
        ];
    }

    /**
     * Отношение к заказу.
     *
     * @return BelongsTo<Order, self>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
