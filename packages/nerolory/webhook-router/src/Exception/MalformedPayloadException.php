<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Exception;

final class MalformedPayloadException extends WebhookException
{
    public static function invalidJson(string $error): self
    {
        return new self(sprintf('Invalid JSON payload: %s', $error));
    }

    public static function missingField(string $field): self
    {
        return new self(sprintf('Required field "%s" is missing from payload', $field));
    }

    public static function invalidStructure(): self
    {
        return new self('Payload structure does not match expected format');
    }
}
