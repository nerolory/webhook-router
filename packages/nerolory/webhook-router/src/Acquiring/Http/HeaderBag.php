<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Http;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Типизированная, неизменяемая коллекция HTTP-заголовков.
 *
 * Инкапсулирует внутренний массив: наружу — только строго типизированные методы.
 * Используется драйверами в методе sign() для формирования подписи запроса.
 *
 * @implements IteratorAggregate<string, string>
 */
final class HeaderBag implements IteratorAggregate
{
    /**
     * @var array<string, string>
     */
    private array $headers = [];

    public function set(string $name, string $value): self
    {
        $clone = clone $this;
        $clone->headers[$name] = $value;

        return $clone;
    }

    public function get(string $name): ?string
    {
        return $this->headers[$name] ?? null;
    }

    public function has(string $name): bool
    {
        return isset($this->headers[$name]);
    }

    /**
     * Представление для передачи в PSR-7 (граница сериализации).
     *
     * @return array<string, string>
     */
    public function toPsrHeaders(): array
    {
        return $this->headers;
    }

    /**
     * @return Traversable<string, string>
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->headers);
    }
}
