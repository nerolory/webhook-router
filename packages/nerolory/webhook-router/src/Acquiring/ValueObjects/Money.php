<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\ValueObjects;

use InvalidArgumentException;

/**
 * Денежная сумма в минорных единицах (копейки/центы) + валюта.
 */
final readonly class Money
{
    public function __construct(
        private int $minorAmount,
        private Currency $currency,
    ) {
        if ($minorAmount < 0) {
            throw new InvalidArgumentException('Money amount cannot be negative.');
        }
    }

    public static function rub(int $minorAmount): self
    {
        return new self($minorAmount, Currency::RUB);
    }

    public function amount(): int
    {
        return $this->minorAmount;
    }

    public function currency(): Currency
    {
        return $this->currency;
    }

    /**
     * Сумма в основной валютной единице (рубли/доллары) с двумя знаками после запятой.
     */
    public function toDecimalString(): string
    {
        return number_format($this->minorAmount / 100, 2, '.', '');
    }

    public function equals(self $other): bool
    {
        return $this->minorAmount === $other->minorAmount
            && $this->currency === $other->currency;
    }
}
