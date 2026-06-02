<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\RateLimit;

use Psr\Clock\ClockInterface;
use nerolory\WebhookRouter\Contracts\RateLimitStoreInterface;

/**
 * In-memory реализация хранилища rate-limit.
 *
 * @internal Предназначена ТОЛЬКО для тестов и однопроцессных сценариев.
 *           В продакшене используйте разделяемое хранилище (Redis/PSR-16).
 */
final class InMemoryRateLimitStore implements RateLimitStoreInterface
{
    /**
     * @var array<string, array{count: int, resetAt: int}>
     */
    private array $buckets = [];

    public function __construct(
        private readonly ClockInterface $clock,
    ) {
    }

    public function hit(string $key, int $ttlSeconds): int
    {
        $now = $this->clock->now()->getTimestamp();

        if (!isset($this->buckets[$key]) || $now >= $this->buckets[$key]['resetAt']) {
            $this->buckets[$key] = ['count' => 0, 'resetAt' => $now + $ttlSeconds];
        }

        return ++$this->buckets[$key]['count'];
    }
}
