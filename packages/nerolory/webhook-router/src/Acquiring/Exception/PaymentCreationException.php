<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Exception;

/**
 * Ошибка при создании платежа на стороне эквайринга.
 */
final class PaymentCreationException extends AcquiringException
{
    public static function forDriver(string $driver, string $reason): self
    {
        return new self(sprintf('Payment creation failed for driver "%s": %s', $driver, $reason));
    }
}
