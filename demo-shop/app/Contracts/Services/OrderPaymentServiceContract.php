<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;

/**
 * Доменный сервис изменения платёжного статуса заказа.
 *
 * Вызывается webhook-обработчиками (которые не работают с репозиториями напрямую).
 */
interface OrderPaymentServiceContract
{
    /**
     * Помечает заказ как оплаченный.
     *
     * @param  OrderReference $order Ссылка на заказ.
     */
    public function markPaid(OrderReference $order): void;

    /**
     * Помечает заказ как отменённый.
     *
     * @param  OrderReference $order Ссылка на заказ.
     */
    public function markCanceled(OrderReference $order): void;
}
