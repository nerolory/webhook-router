<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Exception;

final class RateLimitExceededException extends WebhookException
{
    public function __construct(
        string $message,
        public readonly int $retryAfter,
    ) {
        parent::__construct($message);
    }

    public static function create(int $maxRequests, int $windowSeconds): self
    {
        return new self(
            sprintf('Rate limit exceeded: maximum %d requests per %d seconds.', $maxRequests, $windowSeconds),
            $windowSeconds,
        );
    }
}
