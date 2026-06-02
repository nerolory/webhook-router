<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTO\CartItem;
use App\Models\Product;
use App\ValueObjects\ProductSlug;
use Illuminate\Support\Collection;
use nerolory\WebhookRouter\Acquiring\ValueObjects\Money;

interface CartServiceContract
{
    /**
     * Возвращает текущие позиции корзины.
     *
     * @return Collection<int, CartItem>
     */
    public function items(): Collection;

    /**
     * Добавляет товар в корзину (увеличивает количество, если уже есть).
     */
    public function add(Product $product, int $quantity = 1): void;

    /**
     * Удаляет позицию из корзины.
     */
    public function remove(ProductSlug $slug): void;

    /**
     * Возвращает сумму корзины. Для пустой корзины — Money с нулём.
     */
    public function total(): Money;

    /**
     * Устанавливает количество товара. Если quantity <= 0 — удаляет позицию.
     */
    public function setQuantity(ProductSlug $slug, int $quantity): void;

    /**
     * Возвращает карту slug => quantity.
     *
     * @return Collection<string, int>
     */
    public function quantityMap(): Collection;

    /**
     * Очищает корзину.
     */
    public function clear(): void;
}
