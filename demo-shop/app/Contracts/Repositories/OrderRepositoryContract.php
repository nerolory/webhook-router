<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;

interface OrderRepositoryContract
{
    /**
     * Создаёт запись заказа.
     *
     * @param  User          $user          Аутентифицированный пользователь.
     * @param  PaymentMethod $paymentMethod Выбранный способ оплаты.
     * @param  int           $total         Сумма заказа в копейках.
     *
     * @return Order
     */
    public function create(User $user, PaymentMethod $paymentMethod, int $total): Order;

    /**
     * Обновляет статус заказа по его ссылке.
     *
     * @param  OrderReference $order Ссылка на заказ.
     * @param  OrderStatus    $status Новый статус.
     */
    public function updateStatus(OrderReference $order, OrderStatus $status): void;

    /**
     * Возвращает все заказы.
     *
     * @return Collection<int, Order>
     */
    public function all(): Collection;

    /**
     * Возвращает заказы конкретного пользователя.
     *
     * @param  int $userId Идентификатор пользователя.
     *
     * @return Collection<int, Order>
     */
    public function getByUserId(int $userId): Collection;
}
