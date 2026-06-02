<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Статус заказа.
 */
enum OrderStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case CANCELED = 'canceled';
    case FAILED = 'failed';
}
