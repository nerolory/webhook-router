<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\ValueObjects;

use InvalidArgumentException;

final readonly class WebhookEventId
{
    private string $value;

    public function __construct(string $value)
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException('Webhook event ID cannot be empty');
        }

        $this->value = $value;
    }

    public function getValue(): string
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
