<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\ValueObjects;

/**
 * Поддерживаемые валюты платежей (ISO 4217).
 */
enum Currency: string
{
    case RUB = 'RUB';
    case USD = 'USD';
    case EUR = 'EUR';
}
