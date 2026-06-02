<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Driver\YooKassa;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Acquiring\Driver\Config\DriverConfig;
use nerolory\WebhookRouter\Acquiring\Driver\Contracts\AcquirerDriverInterface;
use nerolory\WebhookRouter\Acquiring\Http\HeaderBag;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\ConfirmationInterface;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\QrConfirmation;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\RedirectConfirmation;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentId;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\DTO\WebhookPayload;
use nerolory\WebhookRouter\Provider\YooKassa\YooKassaPayloadParser;
use nerolory\WebhookRouter\Provider\YooKassa\YooKassaSignatureVerifier;

/**
 * Драйвер ЮKassa (СКЕЛЕТ).
 *
 * Структура соответствует боевой интеграции, но createPayment не делает
 * реальный HTTP-вызов к API ЮKassa (нет боевых ключей). Чтобы включить
 * боевой режим, реализуйте HTTP-запрос в createPayment (см. @todo) — слой 1
 * и клиентский код при этом не меняются.
 *
 * Поддерживает подтверждение redirect и QR (СБП).
 */
final class YooKassaDriver implements AcquirerDriverInterface
{
    public function __construct(
        private readonly DriverConfig $config,
        private readonly YooKassaSignatureVerifier $verifier = new YooKassaSignatureVerifier(checkIp: false),
        private readonly YooKassaPayloadParser $parser = new YooKassaPayloadParser(),
    ) {
    }

    public function name(): string
    {
        return 'yookassa';
    }

    public function createPayment(CreatePaymentRequest $request): PaymentResult
    {
        // @todo Реальная интеграция: POST {baseUrl}/v3/payments с Idempotence-Key,
        //       Basic Auth (shopId:secret), телом { amount, confirmation, metadata }.
        //       Вернуть confirmation_url / confirmation_data из ответа API.
        $paymentId = new PaymentId(uniqid('yoo_payment_', true));

        return new PaymentResult(
            id: $paymentId,
            status: PaymentStatus::PENDING,
            confirmation: $this->buildConfirmation($request, $paymentId),
        );
    }

    public function verify(ServerRequestInterface $request): void
    {
        $this->verifier->verify($request, $this->config->secret);
    }

    public function parse(ServerRequestInterface $request): WebhookPayload
    {
        return $this->parser->parse($request);
    }

    public function sign(string $payload): HeaderBag
    {
        $credentials = base64_encode(sprintf(':%s', $this->config->secret));

        return (new HeaderBag())->set('Authorization', sprintf('Basic %s', $credentials));
    }

    private function buildConfirmation(CreatePaymentRequest $request, PaymentId $paymentId): ConfirmationInterface
    {
        $base = rtrim($this->config->baseUrl, '/');

        if ($request->method === PaymentMethodType::QR) {
            return new QrConfirmation(sprintf('%s/sbp/%s', $base, $paymentId->value()));
        }

        return new RedirectConfirmation(sprintf('%s/checkout/%s', $base, $paymentId->value()));
    }
}
