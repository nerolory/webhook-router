<?php

declare(strict_types=1);

namespace App\Services\Webhook;

use App\Contracts\Services\OrderPaymentServiceContract;
use nerolory\WebhookRouter\Contracts\WebhookHandlerInterface;
use nerolory\WebhookRouter\Event\WebhookEvent;

/**
 * Обработчик события отмены платежа.
 *
 * Делегирует смену статуса доменному сервису (не работает с моделями напрямую).
 */
class PaymentCanceledHandler implements WebhookHandlerInterface
{
    public function __construct(
        private readonly OrderPaymentServiceContract $orderPayments,
    ) {}

    public function handle(WebhookEvent $event): void
    {
        $order = $event->getOrderReference();

        if ($order === null) {
            return;
        }

        $this->orderPayments->markCanceled($order);
    }
}
