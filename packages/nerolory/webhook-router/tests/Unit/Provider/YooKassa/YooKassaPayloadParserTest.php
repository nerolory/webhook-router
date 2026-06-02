<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Tests\Unit\Provider\YooKassa;

use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentStatus;
use nerolory\WebhookRouter\Exception\MalformedPayloadException;
use nerolory\WebhookRouter\Provider\YooKassa\YooKassaPayloadParser;

final class YooKassaPayloadParserTest extends TestCase
{
    public function test_parse_valid_payload(): void
    {
        $payload = json_encode([
            'type' => 'notification',
            'event' => 'payment.succeeded',
            'object' => [
                'id' => 'payment_123',
                'status' => 'succeeded',
                'metadata' => ['order_id' => 'order_777'],
            ],
        ], JSON_UNESCAPED_SLASHES);

        $request = new ServerRequest('POST', '/webhook', [], $payload === false ? '' : $payload);

        $parser = new YooKassaPayloadParser();
        $result = $parser->parse($request);

        $this->assertSame('payment.succeeded', $result->eventType);
        $this->assertSame(PaymentStatus::SUCCEEDED, $result->status);
        $this->assertNotNull($result->paymentId);
        $this->assertSame('payment_123', $result->paymentId->value());
        $this->assertNotNull($result->order);
        $this->assertSame('order_777', $result->order->value());
        $this->assertSame('notification', $result->raw->get('type'));
    }

    public function test_parse_throws_exception_when_event_missing(): void
    {
        $payload = json_encode([
            'type' => 'notification',
            'object' => ['id' => 'payment_123'],
        ], JSON_UNESCAPED_SLASHES);

        $request = new ServerRequest('POST', '/webhook', [], $payload === false ? '' : $payload);

        $parser = new YooKassaPayloadParser();

        $this->expectException(MalformedPayloadException::class);
        $this->expectExceptionMessage('Required field "event" is missing from payload');

        $parser->parse($request);
    }
}
