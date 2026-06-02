<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Order;
use App\Models\PaymentMethod;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;

interface PaymentServiceContract
{
    /**
     * Инициирует платёж через выбранный способ оплаты (драйвер эквайринга).
     *
     * @param  Order             $order         Созданный заказ.
     * @param  PaymentMethod     $paymentMethod Способ оплаты (provider = имя драйвера).
     * @param  PaymentMethodType $method        Тип подтверждения (redirect/qr/card).
     */
    public function createPayment(Order $order, PaymentMethod $paymentMethod, PaymentMethodType $method): PaymentResult;
}
