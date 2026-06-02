<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Result\Confirmation;

/**
 * Отсутствие дополнительного подтверждения (платёж завершается сразу).
 */
final readonly class NoConfirmation implements ConfirmationInterface
{
    public function type(): string
    {
        return 'none';
    }
}
