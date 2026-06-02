<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\ValueObjects;

use InvalidArgumentException;

/**
 * Ссылка на заказ на стороне клиента (магазина).
 *
 * Эквайринг получает её при создании платежа и возвращает в webhook,
 * что позволяет клиенту сопоставить платёж со своим заказом.
 */
final readonly class OrderReference
{
    private string $value;

    public function __construct(string $value)
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            throw new InvalidArgumentException('Order reference cannot be empty.');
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
