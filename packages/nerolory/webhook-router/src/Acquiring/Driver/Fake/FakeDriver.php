<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Driver\Fake;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Acquiring\Driver\Config\DriverConfig;
use nerolory\WebhookRouter\Acquiring\Driver\Contracts\AcquirerDriverInterface;
use nerolory\WebhookRouter\Acquiring\Http\HeaderBag;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\ConfirmationInterface;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\QrConfirmation;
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
 * Эмулятор эквайринга: полностью рабочий драйвер для демонстрации без боевых ключей.
 *
 * Подпись webhook — HMAC-SHA256 в заголовке X-Fake-Signature (sign() и verify()
 * используют один и тот же алгоритм, поэтому эмулятор может сам себя проверить).
 */
final class FakeDriver implements AcquirerDriverInterface
{
    private const SIGNATURE_HEADER = 'X-Fake-Signature';

    public function __construct(
        private readonly DriverConfig $config,
    ) {
    }

    public function name(): string
    {
        return 'fake';
    }

    public function createPayment(CreatePaymentRequest $request): PaymentResult
    {
        $paymentId = new PaymentId(uniqid('fake_payment_', true));

        return new PaymentResult(
            id: $paymentId,
            status: PaymentStatus::PENDING,
            confirmation: $this->buildConfirmation($request, $paymentId),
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

        if (!isset($data['type']) || !is_string($data['type'])) {
            throw MalformedPayloadException::missingField('type');
        }

        $orderId = $data['order_id'] ?? null;
        $paymentId = $data['payment_id'] ?? null;

        return new WebhookPayload(
            eventType: $data['type'],
            status: $this->mapStatus($data['type']),
            order: is_string($orderId) && $orderId !== '' ? new OrderReference($orderId) : null,
            paymentId: is_string($paymentId) && $paymentId !== '' ? new PaymentId($paymentId) : null,
            raw: new RawData($data),
        );
    }

    public function sign(string $payload): HeaderBag
    {
        return (new HeaderBag())->set(self::SIGNATURE_HEADER, $this->computeSignature($payload));
    }

    private function buildConfirmation(CreatePaymentRequest $request, PaymentId $paymentId): ConfirmationInterface
    {
        $base = rtrim($this->config->baseUrl, '/');

        if ($request->method === PaymentMethodType::QR) {
            return new QrConfirmation(sprintf('%s/qr/%s', $base, $paymentId->value()));
        }

        return new RedirectConfirmation(sprintf('%s/pay/%s', $base, $paymentId->value()));
    }

    private function computeSignature(string $payload): string
    {
        return hash_hmac('sha256', $payload, $this->config->secret);
    }

    private function mapStatus(string $type): PaymentStatus
    {
        return match ($type) {
            'payment.succeeded' => PaymentStatus::SUCCEEDED,
            'payment.canceled' => PaymentStatus::CANCELED,
            'payment.failed' => PaymentStatus::FAILED,
            default => PaymentStatus::PENDING,
        };
    }
}
