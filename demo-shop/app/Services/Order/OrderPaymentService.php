<?php

declare(strict_types=1);

namespace App\Services\Order;

use App\Contracts\Repositories\OrderRepositoryContract;
use App\Contracts\Services\OrderPaymentServiceContract;
use App\Enums\OrderStatus;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;

/**
 * Доменный сервис управления платёжным статусом заказа.
 *
 * Единственное место бизнес-логики смены статуса; webhook-обработчики
 * обращаются сюда, а не к репозиториям напрямую.
 */
class OrderPaymentService implements OrderPaymentServiceContract
{
    public function __construct(
        private readonly OrderRepositoryContract $orders,
    ) {}

    /**
     * Помечает заказ как оплаченный.
     *
     * @param  OrderReference $order Ссылка на заказ.
     */
    public function markPaid(OrderReference $order): void
    {
        $this->orders->updateStatus($order, OrderStatus::PAID);
    }

    /**
     * Помечает заказ как отменённый.
     *
     * @param  OrderReference $order Ссылка на заказ.
     */
    public function markCanceled(OrderReference $order): void
    {
        $this->orders->updateStatus($order, OrderStatus::CANCELED);
    }
}
