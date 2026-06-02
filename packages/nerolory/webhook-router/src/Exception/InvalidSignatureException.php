<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Exception;

final class InvalidSignatureException extends WebhookException
{
    public static function missing(): self
    {
        return new self('Webhook signature is missing from the request');
    }

    public static function invalid(): self
    {
        return new self('Webhook signature verification failed');
    }

    public static function replayAttack(): self
    {
        return new self('Webhook timestamp is outside the tolerance window (possible replay attack)');
    }
}
