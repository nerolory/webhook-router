<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Exception;

final class IpNotAllowedException extends WebhookException
{
    public static function forIp(string $ip): self
    {
        return new self(sprintf('IP address "%s" is not in the whitelist', $ip));
    }
}
