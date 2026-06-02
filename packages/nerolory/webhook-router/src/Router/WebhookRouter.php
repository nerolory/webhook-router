<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Router;

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use nerolory\WebhookRouter\Contracts\WebhookHandlerInterface;
use nerolory\WebhookRouter\Event\WebhookEvent;

final class WebhookRouter
{
    private RouteCollection $routes;

    public function __construct(
        private readonly LoggerInterface $logger = new NullLogger(),
    ) {
        $this->routes = new RouteCollection();
    }

    public function on(string $eventType, WebhookHandlerInterface $handler): self
    {
        $this->routes->add($eventType, $handler);
        return $this;
    }

    public function dispatch(WebhookEvent $event): void
    {
        $eventType = $event->getType();

        if (!$this->routes->has($eventType)) {
            $this->logger->warning('No handler registered for webhook event type', [
                'event_type' => $eventType,
                'provider' => $event->getProvider(),
                'event_id' => (string) $event->getId(),
            ]);
            return;
        }

        $handler = $this->routes->get($eventType);

        if ($handler === null) {
            return;
        }

        $this->logger->info('Dispatching webhook event to handler', [
            'event_type' => $eventType,
            'provider' => $event->getProvider(),
            'event_id' => (string) $event->getId(),
            'handler' => get_class($handler),
        ]);

        $handler->handle($event);
    }

    public function getRoutes(): RouteCollection
    {
        return $this->routes;
    }
}
