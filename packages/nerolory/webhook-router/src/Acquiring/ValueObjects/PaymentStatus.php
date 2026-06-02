<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\ValueObjects;

/**
 * Нормализованный статус платежа, единый для всех эквайрингов.
 */
enum PaymentStatus: string
{
    case PENDING = 'pending';
    case SUCCEEDED = 'succeeded';
    case CANCELED = 'canceled';
    case FAILED = 'failed';
}
