<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Gateway;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Acquiring\Contracts\PaymentGatewayInterface;
use nerolory\WebhookRouter\Acquiring\Driver\Registry\DriverRegistry;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;
use nerolory\WebhookRouter\Event\WebhookEvent;
use nerolory\WebhookRouter\WebhookProcessor;

/**
 * Реализация публичного фасада acquiring-модуля (Layer 1).
 *
 * Делегирует исходящие вызовы выбранному драйверу, а входящие webhook —
 * во входящий конвейер (WebhookProcessor) с тем же драйвером.
 */
final class AcquirerManager implements PaymentGatewayInterface
{
    public function __construct(
        private readonly DriverRegistry $drivers,
        private readonly WebhookProcessor $processor,
    ) {
    }

    public function createPayment(string $driver, CreatePaymentRequest $request): PaymentResult
    {
        return $this->drivers->get($driver)->createPayment($request);
    }

    public function handleWebhook(ServerRequestInterface $request, string $driver): WebhookEvent
    {
        return $this->processor->process($request, $this->drivers->get($driver));
    }
}
