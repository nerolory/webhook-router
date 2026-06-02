<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\ValueObjects;

use InvalidArgumentException;

/**
 * Идентификатор платежа на стороне эквайринга.
 */
final readonly class PaymentId
{
    private string $value;

    public function __construct(string $value)
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            throw new InvalidArgumentException('Payment id cannot be empty.');
        }

        $this->value = $trimmed;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
