<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepositoryContract;
use App\Exceptions\ProductNotFoundException;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Репозиторий товаров каталога.
 *
 * Реализация использует Eloquent ORM с кэшированием.
 */
class ProductRepository implements ProductRepositoryContract
{
    /**
     * Возвращает страницу товаров.
     *
     * @param  int $perPage Количество товаров на странице.
     *
     * @return Collection<int, Product>
     */
    public function paginate(int $perPage = 12): Collection
    {
        return Cache::remember('products:all', 3600, function () {
            /** @var Collection<int, Product> */
            return Product::orderBy('id')->get();
        });
    }

    /**
     * Находит товар по slug.
     *
     * @param  string $slug URL-идентификатор товара.
     *
     * @return Product
     *
     * @throws ProductNotFoundException Если товар не найден.
     */
    public function findBySlug(string $slug): Product
    {
        $product = Product::where('slug', $slug)->first();

        if ($product === null) {
            throw new ProductNotFoundException($slug);
        }

        return $product;
    }
}
