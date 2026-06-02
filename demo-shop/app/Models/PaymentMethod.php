<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель способа оплаты.
 *
 * @property int    $id
 * @property string $provider   Идентификатор провайдера (stripe, yookassa и др.).
 * @property string $label      Отображаемое название.
 * @property bool   $is_active  Флаг активности.
 * @property array<string, mixed> $config  Специфичные настройки провайдера.
 */
class PaymentMethod extends Model
{
    protected $fillable = [
        'provider',
        'label',
        'is_active',
        'config',
    ];

    /**
     * Определяет привязку типов атрибутов.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'config'    => 'array',
        ];
    }

    /**
     * Отношение к заказам, оплаченным этим способом.
     *
     * @return HasMany<Order>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
