<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\DTO\CheckoutResult;
use Illuminate\Contracts\Auth\Authenticatable;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;

interface CheckoutServiceContract
{
    /**
     * Создаёт заказ и инициирует платёж для аутентифицированного пользователя.
     *
     * @param  Authenticatable|null $user            Пользователь из Guard.
     * @param  string               $paymentProvider Идентификатор провайдера (драйвера).
     * @param  PaymentMethodType    $method          Тип подтверждения (redirect/qr).
     *
     * @throws \App\Exceptions\UnauthenticatedException      Если пользователь не аутентифицирован.
     * @throws \App\Exceptions\InvalidCartOperationException Если корзина пуста.
     */
    public function process(Authenticatable|null $user, string $paymentProvider, PaymentMethodType $method): CheckoutResult;
}
