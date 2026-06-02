<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель заказа.
 *
 * @property string      $id
 * @property int         $user_id
 * @property int         $payment_method_id
 * @property string|null $payment_id
 * @property OrderStatus $status
 * @property int         $total
 */
class Order extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'payment_method_id',
        'payment_id',
        'status',
        'total',
    ];

    /**
     * Определяет привязку типов атрибутов.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total'  => 'integer',
            'status' => OrderStatus::class,
        ];
    }

    /**
     * Отношение к пользователю, сделавшему заказ.
     *
     * @return BelongsTo<User, self>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Отношение к способу оплаты.
     *
     * @return BelongsTo<PaymentMethod, self>
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Отношение к позициям заказа.
     *
     * @return HasMany<OrderItem>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
