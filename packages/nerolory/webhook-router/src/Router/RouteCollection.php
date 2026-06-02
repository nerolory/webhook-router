<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Router;

use nerolory\WebhookRouter\Contracts\WebhookHandlerInterface;

final class RouteCollection
{
    /**
     * @var array<string, WebhookHandlerInterface>
     */
    private array $routes = [];

    public function add(string $eventType, WebhookHandlerInterface $handler): void
    {
        $this->routes[$eventType] = $handler;
    }

    public function has(string $eventType): bool
    {
        return isset($this->routes[$eventType]);
    }

    public function get(string $eventType): ?WebhookHandlerInterface
    {
        return $this->routes[$eventType] ?? null;
    }

    /**
     * @return array<string, WebhookHandlerInterface>
     */
    public function all(): array
    {
        return $this->routes;
    }
}
