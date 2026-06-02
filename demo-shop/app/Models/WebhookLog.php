<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Лог входящего webhook-события.
 *
 * @property int    $id
 * @property string $provider  Провайдер (stripe, yookassa и др.).
 * @property string $event     Тип события.
 * @property array<string, mixed> $payload  Тело запроса.
 * @property string $status    Статус обработки (pending, processed, failed).
 */
class WebhookLog extends Model
{
    protected $fillable = [
        'provider',
        'event',
        'payload',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
