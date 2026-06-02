<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Contracts;

/**
 * Хранилище счётчиков rate-limit.
 *
 * Должно быть разделяемым между процессами (например, адаптер к PSR-16 / Redis),
 * чтобы лимит работал в многопроцессной среде (PHP-FPM, несколько воркеров).
 */
interface RateLimitStoreInterface
{
    /**
     * Регистрирует обращение по ключу и возвращает текущее число обращений
     * в пределах окна $ttlSeconds.
     */
    public function hit(string $key, int $ttlSeconds): int;
}
