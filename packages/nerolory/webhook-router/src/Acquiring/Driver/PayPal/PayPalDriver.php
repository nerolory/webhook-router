<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Driver\PayPal;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Acquiring\Driver\Config\DriverConfig;
use nerolory\WebhookRouter\Acquiring\Driver\Contracts\AcquirerDriverInterface;
use nerolory\WebhookRouter\Acquiring\Exception\UnsupportedMethodException;
use nerolory\WebhookRouter\Acquiring\Http\HeaderBag;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\RedirectConfirmation;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentId;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\DTO\RawData;
use nerolory\WebhookRouter\DTO\WebhookPayload;
use nerolory\WebhookRouter\Exception\InvalidSignatureException;
use nerolory\WebhookRouter\Exception\MalformedPayloadException;

/**
 * Драйвер PayPal (СКЕЛЕТ).
 *
 * Демонстрирует драйвер с подтверждением только через redirect (approve URL).
 * QR не поддерживается — запрос QR приводит к UnsupportedMethodException,
 * что показывает корректную обработку возможностей разных эквайрингов.
 *
 * Боевая проверка подписи PayPal использует верификацию сертификата вебхука;
 * здесь для демонстрации применяется HMAC-заглушка в заголовке Paypal-Transmission-Sig.
 */
final class PayPalDriver implements AcquirerDriverInterface
{
    private const SIGNATURE_HEADER = 'Paypal-Transmission-Sig';

    public function __construct(
        private readonly DriverConfig $config,
    ) {
    }

    public function name(): string
    {
        return 'paypal';
    }

    public function createPayment(CreatePaymentRequest $request): PaymentResult
    {
        if ($request->method === PaymentMethodType::QR) {
            throw UnsupportedMethodException::forMethod($this->name(), $request->method->value);
        }

        // @todo Реальная интеграция: POST {baseUrl}/v2/checkout/orders, вернуть approve-ссылку.
        $paymentId = new PaymentId(uniqid('pp_order_', true));
        $base = rtrim($this->config->baseUrl, '/');

        return new PaymentResult(
            id: $paymentId,
            status: PaymentStatus::PENDING,
            confirmation: new RedirectConfirmation(sprintf('%s/checkoutnow?token=%s', $base, $paymentId->value())),
        );
    }

    public function verify(ServerRequestInterface $request): void
    {
        $provided = $request->getHeaderLine(self::SIGNATURE_HEADER);

        if ($provided === '') {
            throw InvalidSignatureException::missing();
        }

        $expected = $this->computeSignature((string) $request->getBody());

        if (!hash_equals($expected, $provided)) {
            throw InvalidSignatureException::invalid();
        }
    }

    public function parse(ServerRequestInterface $request): WebhookPayload
    {
        $rawBody = (string) $request->getBody();

        if ($rawBody === '') {
            throw MalformedPayloadException::invalidStructure();
        }

        $data = json_decode($rawBody, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw MalformedPayloadException::invalidJson(json_last_error_msg());
        }

        if (!is_array($data)) {
            throw MalformedPayloadException::invalidStructure();
        }

        if (!isset($data['event_type']) || !is_string($data['event_type'])) {
            throw MalformedPayloadException::missingField('event_type');
        }

        $resource = is_array($data['resource'] ?? null) ? $data['resource'] : [];

        $paymentId = $resource['id'] ?? null;
        $orderId = $resource['custom_id'] ?? null;

        return new WebhookPayload(
            eventType: $data['event_type'],
            status: $this->mapStatus($data['event_type']),
            order: is_string($orderId) && $orderId !== '' ? new OrderReference($orderId) : null,
            paymentId: is_string($paymentId) && $paymentId !== '' ? new PaymentId($paymentId) : null,
            raw: new RawData($data),
        );
    }

    public function sign(string $payload): HeaderBag
    {
        return (new HeaderBag())->set(self::SIGNATURE_HEADER, $this->computeSignature($payload));
    }

    private function computeSignature(string $payload): string
    {
        return hash_hmac('sha256', $payload, $this->config->secret);
    }

    private function mapStatus(string $eventType): PaymentStatus
    {
        return match ($eventType) {
            'PAYMENT.CAPTURE.COMPLETED' => PaymentStatus::SUCCEEDED,
            'PAYMENT.CAPTURE.DENIED' => PaymentStatus::FAILED,
            'PAYMENT.CAPTURE.REFUNDED', 'CHECKOUT.ORDER.VOIDED' => PaymentStatus::CANCELED,
            default => PaymentStatus::PENDING,
        };
    }
}
