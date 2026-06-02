<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryContract
{
    /**
     * Возвращает страницу товаров.
     *
     * @param  int $perPage Количество товаров на странице.
     *
     * @return Collection<int, Product>
     */
    public function paginate(int $perPage = 12): Collection;

    /**
     * Находит товар по его публичному идентификатору (slug).
     *
     * @param  string $slug URL-идентификатор товара.
     *
     * @return Product
     *
     * @throws \App\Exceptions\ProductNotFoundException Если товар не найден.
     */
    public function findBySlug(string $slug): Product;
}
