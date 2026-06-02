<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Request;

use nerolory\WebhookRouter\Acquiring\ValueObjects\Money;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;

/**
 * Запрос на создание платежа (вход слоя 1).
 *
 * Полностью типизирован: эквайринг-агностичный контракт между клиентом и пакетом.
 */
final readonly class CreatePaymentRequest
{
    public function __construct(
        public Money $amount,
        public OrderReference $order,
        public string $description,
        public PaymentMethodType $method,
        public ?string $returnUrl = null,
    ) {
    }
}
