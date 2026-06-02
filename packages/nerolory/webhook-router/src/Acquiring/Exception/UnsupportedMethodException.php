<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Exception;

/**
 * Запрошен неизвестный драйвер или неподдерживаемый способ оплаты.
 */
final class UnsupportedMethodException extends AcquiringException
{
    public static function forDriver(string $driver): self
    {
        return new self(sprintf('Unsupported acquirer driver: %s', $driver));
    }

    public static function forMethod(string $driver, string $method): self
    {
        return new self(sprintf('Driver "%s" does not support payment method "%s".', $driver, $method));
    }
}
