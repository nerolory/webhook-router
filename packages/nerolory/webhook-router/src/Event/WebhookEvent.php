<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Event;

use DateTimeImmutable;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentId;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\Contracts\WebhookEventInterface;
use nerolory\WebhookRouter\DTO\RawData;
use nerolory\WebhookRouter\ValueObjects\WebhookEventId;

final readonly class WebhookEvent implements WebhookEventInterface
{
    public function __construct(
        private WebhookEventId $id,
        private string $type,
        private string $provider,
        private PaymentStatus $status,
        private ?OrderReference $order,
        private ?PaymentId $paymentId,
        private RawData $raw,
        private DateTimeImmutable $timestamp,
    ) {
    }

    public function getId(): WebhookEventId
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function getStatus(): PaymentStatus
    {
        return $this->status;
    }

    public function getOrderReference(): ?OrderReference
    {
        return $this->order;
    }

    public function getPaymentId(): ?PaymentId
    {
        return $this->paymentId;
    }

    public function getRaw(): RawData
    {
        return $this->raw;
    }

    public function getTimestamp(): DateTimeImmutable
    {
        return $this->timestamp;
    }
}
