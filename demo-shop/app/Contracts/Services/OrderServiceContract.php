<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Доменный сервис заказов пользователя (чтение и удаление).
 *
 * Контроллеры работают с заказами исключительно через этот сервис,
 * не обращаясь к репозиторию или моделям напрямую.
 */
interface OrderServiceContract
{
    /**
     * Возвращает заказы пользователя (новые сверху).
     *
     * @param  int $userId Идентификатор пользователя.
     *
     * @return Collection<int, Order>
     */
    public function getForUser(int $userId): Collection;

    /**
     * Удаляет заказ, принадлежащий пользователю.
     *
     * @param  Order $order Модель заказа для удаления.
     * @param  User  $user  Пользователь, выполняющий удаление.
     *
     * @throws \App\Exceptions\OrderAccessDeniedException Если заказ не принадлежит пользователю.
     */
    public function deleteForUser(Order $order, User $user): void;
}
