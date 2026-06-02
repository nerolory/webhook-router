<?php

declare(strict_types=1);

namespace App\Services\Order;

use App\Contracts\Repositories\OrderRepositoryContract;
use App\Contracts\Services\OrderServiceContract;
use App\Exceptions\OrderAccessDeniedException;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Доменный сервис заказов пользователя.
 *
 * Инкапсулирует доступ к репозиторию и проверки принадлежности заказа;
 * контроллеры не работают с репозиторием или моделями напрямую.
 */
class OrderService implements OrderServiceContract
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
    ) {}

    /**
     * Возвращает заказы пользователя (новые сверху).
     *
     * @param  int $userId Идентификатор пользователя.
     *
     * @return Collection<int, Order>
     */
    public function getForUser(int $userId): Collection
    {
        return $this->orders->getByUserId($userId);
    }

    /**
     * Удаляет заказ, принадлежащий пользователю.
     *
     * @param  Order $order Модель заказа для удаления.
     * @param  User  $user  Пользователь, выполняющий удаление.
     *
     * @throws OrderAccessDeniedException Если заказ не принадлежит пользователю.
     */
    public function deleteForUser(Order $order, User $user): void
    {
        if ($order->user_id !== $user->id) {
            throw new OrderAccessDeniedException();
        }

        $order->delete();
    }
}
