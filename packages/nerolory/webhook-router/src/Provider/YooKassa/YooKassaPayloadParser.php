<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Provider\YooKassa;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentId;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\Contracts\PayloadParserInterface;
use nerolory\WebhookRouter\DTO\RawData;
use nerolory\WebhookRouter\DTO\WebhookPayload;
use nerolory\WebhookRouter\Exception\MalformedPayloadException;

final class YooKassaPayloadParser implements PayloadParserInterface
{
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

        if (!isset($data['event']) || !is_string($data['event'])) {
            throw MalformedPayloadException::missingField('event');
        }

        if (!isset($data['object']) || !is_array($data['object'])) {
            throw MalformedPayloadException::missingField('object');
        }

        $raw = new RawData($data);
        $object = $data['object'];

        $paymentId = isset($object['id']) && is_string($object['id'])
            ? new PaymentId($object['id'])
            : null;

        $orderId = $object['metadata']['order_id'] ?? null;
        $order = is_string($orderId) && $orderId !== ''
            ? new OrderReference($orderId)
            : null;

        return new WebhookPayload(
            eventType: $data['event'],
            status: $this->mapStatus($data['event']),
            order: $order,
            paymentId: $paymentId,
            raw: $raw,
        );
    }

    private function mapStatus(string $event): PaymentStatus
    {
        return match ($event) {
            'payment.succeeded' => PaymentStatus::SUCCEEDED,
            'payment.canceled' => PaymentStatus::CANCELED,
            default => PaymentStatus::PENDING,
        };
    }
}
