<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter;

use DateTimeImmutable;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use nerolory\WebhookRouter\Acquiring\Driver\Contracts\AcquirerDriverInterface;
use nerolory\WebhookRouter\DTO\WebhookPayload;
use nerolory\WebhookRouter\Event\WebhookEvent;
use nerolory\WebhookRouter\Router\WebhookRouter;
use nerolory\WebhookRouter\ValueObjects\WebhookEventId;

/**
 * Низкоуровневый входящий конвейер: verify → parse → build event → dispatch.
 *
 * Работает с любым драйвером эквайринга. Используется AcquirerManager.
 */
final class WebhookProcessor
{
    public function __construct(
        private readonly WebhookRouter $router,
        private readonly LoggerInterface $logger = new NullLogger(),
    ) {
    }

    public function process(ServerRequestInterface $request, AcquirerDriverInterface $driver): WebhookEvent
    {
        $provider = $driver->name();

        $this->logger->info('Processing webhook', [
            'provider' => $provider,
        ]);

        $driver->verify($request);

        $payload = $driver->parse($request);

        $event = new WebhookEvent(
            id: new WebhookEventId($this->resolveEventId($provider, $payload)),
            type: $payload->eventType,
            provider: $provider,
            status: $payload->status,
            order: $payload->order,
            paymentId: $payload->paymentId,
            raw: $payload->raw,
            timestamp: new DateTimeImmutable(),
        );

        $this->router->dispatch($event);

        $this->logger->info('Webhook processed successfully', [
            'provider' => $provider,
            'event_type' => $event->getType(),
            'event_id' => (string) $event->getId(),
        ]);

        return $event;
    }

    public function getRouter(): WebhookRouter
    {
        return $this->router;
    }

    private function resolveEventId(string $provider, WebhookPayload $payload): string
    {
        $id = $payload->raw->get('id');

        return is_string($id) && $id !== '' ? $id : uniqid($provider . '_', true);
    }
}
