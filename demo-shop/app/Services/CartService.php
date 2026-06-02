<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\CartServiceContract;
use App\DTO\CartItem;
use App\Models\Product;
use App\Services\Logging\LoggingService;
use App\ValueObjects\ProductSlug;
use Illuminate\Session\SessionManager;
use Illuminate\Support\Collection;
use nerolory\WebhookRouter\Acquiring\ValueObjects\Money;

/**
 * Сервис корзины покупок.
 *
 * Работает с типизированными объектами CartItem; в сессии хранит их
 * примитивное представление. Товар адресуется по slug.
 */
class CartService implements CartServiceContract
{
    private const SESSION_KEY = 'cart';

    public function __construct(
        private readonly SessionManager $session,
        private readonly LoggingService $logger,
    ) {}

    /**
     * Возвращает текущие позиции корзины.
     *
     * @return Collection<int, CartItem>
     */
    public function items(): Collection
    {
        return $this->readItems();
    }

    /**
     * Добавляет товар в корзину (увеличивает количество, если уже есть).
     *
     * @param  Product $product  Модель товара.
     * @param  int     $quantity Количество для добавления.
     */
    public function add(Product $product, int $quantity = 1): void
    {
        $slug = (string) $product->slug;
        $this->logger->debug('CartService: adding product', ['slug' => $slug, 'quantity' => $quantity]);

        $items = $this->readItems();

        $found = false;
        $items = $items->map(function (CartItem $item) use ($slug, $quantity, &$found): CartItem {
            if ($item->slug->value() === $slug) {
                $found = true;

                return $item->add($quantity);
            }

            return $item;
        });

        if (!$found) {
            $items->push(new CartItem(
                slug: new ProductSlug($slug),
                name: (string) $product->name,
                price: Money::rub((int) $product->price),
                quantity: $quantity,
            ));
        }

        $this->writeItems($items);
        $this->logger->debug('CartService: product added', ['slug' => $slug, 'found' => $found]);
    }

    /**
     * Удаляет позицию из корзины.
     *
     * @param  ProductSlug $slug Slug товара для удаления.
     */
    public function remove(ProductSlug $slug): void
    {
        $this->logger->debug('CartService: removing product', ['slug' => $slug->value()]);

        $items = $this->readItems()
            ->reject(fn (CartItem $item): bool => $item->slug->equals($slug))
            ->values();

        $this->writeItems($items);
    }

    /**
     * Возвращает сумму корзины. Для пустой корзины — Money с нулём.
     *
     * @return Money
     */
    public function total(): Money
    {
        $sum = $this->readItems()->reduce(
            fn (int $carry, CartItem $item): int => $carry + $item->lineTotal()->amount(),
            0,
        );

        return Money::rub($sum);
    }

    /**
     * Устанавливает количество товара. Если quantity <= 0 — удаляет позицию.
     *
     * @param  ProductSlug $slug     Slug товара.
     * @param  int         $quantity Новое количество.
     */
    public function setQuantity(ProductSlug $slug, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($slug);

            return;
        }

        $items = $this->readItems()->map(
            fn (CartItem $item): CartItem => $item->slug->equals($slug)
                ? $item->withQuantity($quantity)
                : $item,
        );

        $this->writeItems($items);
    }

    /**
     * Возвращает карту slug => quantity.
     *
     * @return Collection<string, int>
     */
    public function quantityMap(): Collection
    {
        return $this->readItems()->mapWithKeys(
            fn (CartItem $item): array => [$item->slug->value() => $item->quantity],
        );
    }

    /**
     * Очищает корзину.
     */
    public function clear(): void
    {
        $this->logger->info('CartService: clearing cart');
        $this->session->forget(self::SESSION_KEY);
    }

    /**
     * Читает позиции корзины из сессии.
     *
     * @return Collection<int, CartItem>
     */
    private function readItems(): Collection
    {
        /** @var mixed $raw */
        $raw = $this->session->get(self::SESSION_KEY, []);

        return Collection::make(is_array($raw) ? $raw : [])
            ->map(fn (array $row): CartItem => CartItem::fromPrimitives($row))
            ->values();
    }

    /**
     * Записывает позиции корзины в сессию.
     *
     * @param  Collection<int, CartItem> $items Позиции для записи.
     */
    private function writeItems(Collection $items): void
    {
        $this->session->put(
            self::SESSION_KEY,
            $items->values()->map(fn (CartItem $item): array => $item->toPrimitives())->all(),
        );
    }
}
