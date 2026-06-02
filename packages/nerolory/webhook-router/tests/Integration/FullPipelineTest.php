<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Tests\Integration;

use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use nerolory\WebhookRouter\Acquiring\Driver\Config\DriverConfig;
use nerolory\WebhookRouter\Acquiring\Driver\Fake\FakeDriver;
use nerolory\WebhookRouter\Acquiring\Driver\Registry\DriverRegistry;
use nerolory\WebhookRouter\Acquiring\Gateway\AcquirerManager;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\Contracts\WebhookHandlerInterface;
use nerolory\WebhookRouter\Event\WebhookEvent;
use nerolory\WebhookRouter\Router\WebhookRouter;
use nerolory\WebhookRouter\WebhookProcessor;

final class FullPipelineTest extends TestCase
{
    public function test_signed_webhook_reaches_registered_handler(): void
    {
        $driver = new FakeDriver(new DriverConfig(
            name: 'fake',
            secret: 'integration_secret',
            baseUrl: 'http://localhost',
            webhookEndpoint: '/api/webhooks/fake',
        ));

        $handler = new class implements WebhookHandlerInterface {
            public ?WebhookEvent $received = null;

            public function handle(WebhookEvent $event): void
            {
                $this->received = $event;
            }
        };

        $router = new WebhookRouter();
        $router->on('payment.succeeded', $handler);

        $manager = new AcquirerManager(
            (new DriverRegistry())->add($driver),
            new WebhookProcessor($router),
        );

        $payload = json_encode([
            'id' => 'evt_integration',
            'type' => 'payment.succeeded',
            'order_id' => 'order_42',
            'payment_id' => 'fake_payment_42',
        ], JSON_UNESCAPED_SLASHES);
        $payload = $payload === false ? '' : $payload;

        $headers = $driver->sign($payload)->toPsrHeaders();
        $request = new ServerRequest('POST', '/api/webhooks/fake', $headers, $payload);

        $event = $manager->handleWebhook($request, 'fake');

        $this->assertSame(PaymentStatus::SUCCEEDED, $event->getStatus());
        $this->assertNotNull($handler->received);
        $this->assertNotNull($handler->received->getOrderReference());
        $this->assertSame('order_42', $handler->received->getOrderReference()->value());
    }
}
