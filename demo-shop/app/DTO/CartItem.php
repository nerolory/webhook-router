<?php

declare(strict_types=1);

namespace App\DTO;

use App\ValueObjects\ProductSlug;
use nerolory\WebhookRouter\Acquiring\ValueObjects\Currency;
use nerolory\WebhookRouter\Acquiring\ValueObjects\Money;

/**
 * Позиция корзины — типизированный объект (не массив).
 */
final readonly class CartItem
{
    public function __construct(
        public ProductSlug $slug,
        public string $name,
        public Money $price,
        public int $quantity,
    ) {
    }

    /**
     * Возвращает новую позицию с указанным количеством.
     *
     * @param  int $quantity Новое количество.
     */
    public function withQuantity(int $quantity): self
    {
        return new self($this->slug, $this->name, $this->price, $quantity);
    }

    /**
     * Возвращает новую позицию с увеличенным количеством.
     *
     * @param  int $quantity Количество для добавления.
     */
    public function add(int $quantity): self
    {
        return $this->withQuantity($this->quantity + $quantity);
    }

    /**
     * Возвращает сумму позиции (цена × количество).
     *
     * @return Money
     */
    public function lineTotal(): Money
    {
        return new Money($this->price->amount() * $this->quantity, $this->price->currency());
    }

    /**
     * Примитивное представление для хранения в сессии (граница сериализации).
     *
     * @return array{slug: string, name: string, price: int, currency: string, quantity: int}
     */
    public function toPrimitives(): array
    {
        return [
            'slug' => $this->slug->value(),
            'name' => $this->name,
            'price' => $this->price->amount(),
            'currency' => $this->price->currency()->value,
            'quantity' => $this->quantity,
        ];
    }

    /**
     * @param array{slug: string, name: string, price: int, currency?: string, quantity: int} $data
     */
    public static function fromPrimitives(array $data): self
    {
        $currency = isset($data['currency']) ? Currency::from($data['currency']) : Currency::RUB;

        return new self(
            slug: new ProductSlug($data['slug']),
            name: $data['name'],
            price: new Money($data['price'], $currency),
            quantity: $data['quantity'],
        );
    }
}
