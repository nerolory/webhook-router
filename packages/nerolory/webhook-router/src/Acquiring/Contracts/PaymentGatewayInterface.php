<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Contracts;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;
use nerolory\WebhookRouter\Event\WebhookEvent;

/**
 * Публичный фасад acquiring-модуля (Layer 1).
 *
 * Единственная точка, через которую клиент (магазин) общается с эквайрингом.
 * Драйвер всегда выбирается явно по имени ('fake' | 'yookassa' | 'paypal').
 */
interface PaymentGatewayInterface
{
    /**
     * Создаёт платёж через указанный драйвер.
     */
    public function createPayment(string $driver, CreatePaymentRequest $request): PaymentResult;

    /**
     * Обрабатывает входящий webhook: проверяет подпись, нормализует payload,
     * строит событие и направляет его зарегистрированному обработчику.
     */
    public function handleWebhook(ServerRequestInterface $request, string $driver): WebhookEvent;
}
