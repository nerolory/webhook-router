<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Repositories\ProductRepositoryContract;
use App\Contracts\Services\CartServiceContract;
use App\DTO\CartItem;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\AdjustCartRequest;
use App\Services\Logging\LoggingService;
use App\Support\ApiResponse;
use App\ValueObjects\ProductSlug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Контроллер корзины покупок. Товар адресуется по slug.
 */
class CartController extends Controller
{
    public function __construct(
        private readonly CartServiceContract $cart,
        private readonly ProductRepositoryContract $products,
        private readonly LoggingService $logger,
    ) {}

    /**
     * Возвращает страницу корзины с текущими позициями и суммой.
     *
     * @return Response
     */
    public function index(): Response
    {
        $this->logger->info('CartController: viewing cart page');

        return Inertia::render('Cart/Index', [
            'items' => $this->cart->items()->map($this->presentItem(...))->all(),
            'total' => $this->cart->total()->amount(),
        ]);
    }

    /**
     * Добавляет товар в корзину.
     *
     * @param  AddToCartRequest $request Валидированный запрос с product_slug и quantity.
     *
     * @return RedirectResponse
     */
    public function store(AddToCartRequest $request): RedirectResponse
    {
        $slug = (string) $request->validated('product_slug');
        $quantity = (int) $request->validated('quantity');

        $this->logger->info('CartController: adding product to cart', [
            'product_slug' => $slug,
            'quantity' => $quantity,
        ]);

        try {
            $product = $this->products->findBySlug($slug);
            $this->cart->add($product, $quantity);

            $this->logger->debug('CartController: product added successfully', [
                'product_slug' => $slug,
                'quantity' => $quantity,
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('CartController: failed to add product to cart', [
                'product_slug' => $slug,
                'quantity' => $quantity,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }

        return back();
    }

    /**
     * Изменяет количество товара в корзине на delta (+1 / -1).
     * Возвращает единый JSON-конверт; не использует Inertia для точечных запросов.
     *
     * @param  AdjustCartRequest $request Валидированный запрос с product_slug и delta.
     *
     * @return JsonResponse
     */
    public function adjust(AdjustCartRequest $request): JsonResponse
    {
        $slug = new ProductSlug((string) $request->validated('product_slug'));
        $delta = (int) $request->validated('delta');

        $this->logger->info('CartController: adjusting cart quantity', [
            'product_slug' => $slug->value(),
            'delta' => $delta,
        ]);

        try {
            $current = (int) $this->cart->quantityMap()->get($slug->value(), 0);
            $next = max(0, $current + $delta);

            if ($next === 0) {
                $this->cart->remove($slug);
                $this->logger->debug('CartController: product removed from cart', ['product_slug' => $slug->value()]);
            } elseif ($current === 0 && $delta === 1) {
                $this->cart->add($this->products->findBySlug($slug->value()), 1);
                $this->logger->debug('CartController: product added to cart', ['product_slug' => $slug->value()]);
            } else {
                $this->cart->setQuantity($slug, $next);
                $this->logger->debug('CartController: quantity updated', [
                    'product_slug' => $slug->value(),
                    'old_quantity' => $current,
                    'new_quantity' => $next,
                ]);
            }

            return ApiResponse::ok([
                'product_slug' => $slug->value(),
                'quantity'     => $next,
                'total'        => $this->cart->total()->amount(),
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('CartController: failed to adjust cart quantity', [
                'product_slug' => $slug->value(),
                'delta' => $delta,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Удаляет товар из корзины по его slug.
     *
     * @param  string $slug Slug товара для удаления.
     *
     * @return RedirectResponse
     */
    public function destroy(string $slug): RedirectResponse
    {
        $this->logger->info('CartController: removing product from cart', ['product_slug' => $slug]);

        try {
            $this->cart->remove(new ProductSlug($slug));
            $this->logger->debug('CartController: product removed successfully', ['product_slug' => $slug]);
        } catch (\Throwable $e) {
            $this->logger->error('CartController: failed to remove product from cart', [
                'product_slug' => $slug,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }

        return back();
    }

    /**
     * Преобразует CartItem в массив для передачи во фронтенд.
     *
     * @param  CartItem $item Позиция корзины.
     *
     * @return array{slug: string, name: string, price: int, quantity: int, line_total: int}
     */
    private function presentItem(CartItem $item): array
    {
        return [
            'slug'       => $item->slug->value(),
            'name'       => $item->name,
            'price'      => $item->price->amount(),
            'quantity'   => $item->quantity,
            'line_total' => $item->lineTotal()->amount(),
        ];
    }
}
