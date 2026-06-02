<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Repositories\ProductRepositoryContract;
use App\Contracts\Services\CartServiceContract;
use App\Http\Resources\ProductResource;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Контроллер каталога товаров.
 */
class CatalogController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryContract $products,
        private readonly CartServiceContract $cart,
    ) {}

    /**
     * Возвращает страницу каталога товаров.
     *
     * @return Response
     */
    public function index(): Response
    {
        return Inertia::render('Catalog/Index', [
            'products' => ProductResource::collection($this->products->paginate())->resolve(),
            'cartMap'  => $this->cart->quantityMap()->all(),
        ]);
    }
}
