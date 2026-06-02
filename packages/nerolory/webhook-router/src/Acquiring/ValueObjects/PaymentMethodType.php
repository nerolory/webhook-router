<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\ValueObjects;

/**
 * Тип способа подтверждения платежа, запрашиваемый клиентом.
 */
enum PaymentMethodType: string
{
    case REDIRECT = 'redirect';
    case QR = 'qr';
    case CARD = 'card';
}
