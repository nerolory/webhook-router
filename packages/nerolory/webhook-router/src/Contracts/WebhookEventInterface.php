<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Contracts;

use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentId;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\DTO\RawData;
use nerolory\WebhookRouter\ValueObjects\WebhookEventId;

interface WebhookEventInterface
{
    /**
     * Get the unique event ID.
     */
    public function getId(): WebhookEventId;

    /**
     * Get the event type (e.g., 'payment.succeeded').
     */
    public function getType(): string;

    /**
     * Get the provider name (e.g., 'fake', 'yookassa', 'paypal').
     */
    public function getProvider(): string;

    /**
     * Get the normalized payment status.
     */
    public function getStatus(): PaymentStatus;

    /**
     * Get the client order reference, if present in the payload.
     */
    public function getOrderReference(): ?OrderReference;

    /**
     * Get the acquirer payment id, if present in the payload.
     */
    public function getPaymentId(): ?PaymentId;

    /**
     * Get the raw decoded payload (encapsulated array access).
     */
    public function getRaw(): RawData;

    /**
     * Get the event timestamp.
     */
    public function getTimestamp(): \DateTimeImmutable;
}
