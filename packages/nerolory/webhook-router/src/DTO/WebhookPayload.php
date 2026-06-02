<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\DTO;

use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentId;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;

/**
 * Нормализованный payload webhook, единый для всех эквайрингов.
 *
 * Парсер каждого провайдера приводит свой формат к этим типизированным полям,
 * чтобы клиентские хендлеры не зависели от формы исходного JSON.
 */
final readonly class WebhookPayload
{
    public function __construct(
        public string $eventType,
        public PaymentStatus $status,
        public ?OrderReference $order,
        public ?PaymentId $paymentId,
        public RawData $raw,
    ) {
    }
}
