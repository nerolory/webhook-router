<?php

declare(strict_types=1);

namespace App\DTO;

use App\Models\Order;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;

/**
 * Результат оформления заказа: созданный заказ + результат инициации платежа.
 */
final readonly class CheckoutResult
{
    /**
     * @param  Order         $order   Созданный заказ.
     * @param  PaymentResult $payment Результат инициации платежа.
     */
    public function __construct(
        public Order $order,
        public PaymentResult $payment,
    ) {
    }
}
