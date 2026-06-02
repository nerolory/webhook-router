<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Tests\Unit\Acquiring\Driver\Fake;

use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use nerolory\WebhookRouter\Acquiring\Driver\Config\DriverConfig;
use nerolory\WebhookRouter\Acquiring\Driver\Fake\FakeDriver;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\QrConfirmation;
use nerolory\WebhookRouter\Acquiring\Result\Confirmation\RedirectConfirmation;
use nerolory\WebhookRouter\Acquiring\ValueObjects\Money;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\Exception\InvalidSignatureException;

final class FakeDriverTest extends TestCase
{
    private function driver(): FakeDriver
    {
        return new FakeDriver(new DriverConfig(
            name: 'fake',
            secret: 'test_secret',
            baseUrl: 'http://localhost',
            webhookEndpoint: '/api/webhooks/fake',
        ));
    }

    public function test_sign_verify_parse_round_trip(): void
    {
        $driver = $this->driver();
        $payload = json_encode([
            'id' => 'evt_1',
            'type' => 'payment.succeeded',
            'order_id' => 'order_1',
            'payment_id' => 'fake_payment_1',
        ], JSON_UNESCAPED_SLASHES);
        $payload = $payload === false ? '' : $payload;

        $headers = $driver->sign($payload)->toPsrHeaders();
        $request = new ServerRequest('POST', '/api/webhooks/fake', $headers, $payload);

        $driver->verify($request);
        $parsed = $driver->parse($request);

        $this->assertSame('payment.succeeded', $parsed->eventType);
        $this->assertSame(PaymentStatus::SUCCEEDED, $parsed->status);
        $this->assertNotNull($parsed->order);
        $this->assertSame('order_1', $parsed->order->value());
        $this->assertNotNull($parsed->paymentId);
        $this->assertSame('fake_payment_1', $parsed->paymentId->value());
    }

    public function test_verify_rejects_tampered_payload(): void
    {
        $driver = $this->driver();
        $headers = $driver->sign('{"type":"payment.succeeded"}')->toPsrHeaders();
        $request = new ServerRequest('POST', '/api/webhooks/fake', $headers, '{"type":"payment.canceled"}');

        $this->expectException(InvalidSignatureException::class);

        $driver->verify($request);
    }

    public function test_create_payment_redirect(): void
    {
        $result = $this->driver()->createPayment($this->request(PaymentMethodType::REDIRECT));

        $this->assertSame(PaymentStatus::PENDING, $result->status);
        $this->assertInstanceOf(RedirectConfirmation::class, $result->confirmation);
    }

    public function test_create_payment_qr(): void
    {
        $result = $this->driver()->createPayment($this->request(PaymentMethodType::QR));

        $this->assertInstanceOf(QrConfirmation::class, $result->confirmation);
    }

    private function request(PaymentMethodType $method): CreatePaymentRequest
    {
        return new CreatePaymentRequest(
            amount: Money::rub(10000),
            order: new OrderReference('order_1'),
            description: 'Test order',
            method: $method,
        );
    }
}
