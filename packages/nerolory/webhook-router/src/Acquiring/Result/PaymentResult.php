<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Result;

use nerolory\WebhookRouter\Acquiring\Result\Confirmation\ConfirmationInterface;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentId;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;

/**
 * Результат создания платежа (выход слоя 1).
 */
final readonly class PaymentResult
{
    public function __construct(
        public PaymentId $id,
        public PaymentStatus $status,
        public ConfirmationInterface $confirmation,
    ) {
    }
}
