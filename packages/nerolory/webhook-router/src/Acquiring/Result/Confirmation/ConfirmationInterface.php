<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Result\Confirmation;

/**
 * Способ, которым покупатель завершает платёж.
 *
 * Реализации полиморфны: redirect (ссылка), QR (СБП), либо отсутствие
 * подтверждения. Клиентский фронтенд выбирает отображение по типу.
 */
interface ConfirmationInterface
{
    /**
     * Машиночитаемый тип подтверждения: 'redirect' | 'qr' | 'none'.
     */
    public function type(): string;
}
