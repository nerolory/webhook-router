<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Result\Confirmation;

use InvalidArgumentException;

/**
 * Подтверждение платежа через QR-код (например, СБП).
 *
 * $payload — строка, кодируемая в QR (платёжная ссылка/данные).
 * $imageUrl — опциональная готовая картинка QR от эквайринга.
 */
final readonly class QrConfirmation implements ConfirmationInterface
{
    private string $payload;
    private ?string $imageUrl;

    public function __construct(string $payload, ?string $imageUrl = null)
    {
        if (trim($payload) === '') {
            throw new InvalidArgumentException('QR payload cannot be empty.');
        }

        $this->payload = $payload;
        $this->imageUrl = $imageUrl;
    }

    public function type(): string
    {
        return 'qr';
    }

    public function payload(): string
    {
        return $this->payload;
    }

    public function imageUrl(): ?string
    {
        return $this->imageUrl;
    }
}
