<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Tests\Unit\Middleware;

use DateTimeImmutable;
use Nyholm\Psr7\Response;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use Psr\Clock\ClockInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use nerolory\WebhookRouter\Exception\RateLimitExceededException;
use nerolory\WebhookRouter\Middleware\RateLimitMiddleware;
use nerolory\WebhookRouter\RateLimit\InMemoryRateLimitStore;

final class RateLimitMiddlewareTest extends TestCase
{
    public function test_allows_requests_within_limit_and_blocks_excess(): void
    {
        $clock = new class implements ClockInterface {
            public function now(): DateTimeImmutable
            {
                return new DateTimeImmutable('2024-01-01 00:00:00');
            }
        };

        $handler = new class implements RequestHandlerInterface {
            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                return new Response(200);
            }
        };

        $middleware = new RateLimitMiddleware(
            store: new InMemoryRateLimitStore($clock),
            maxRequests: 2,
            windowSeconds: 60,
        );

        $request = new ServerRequest('POST', '/api/webhooks/fake', [], '', '1.1', ['REMOTE_ADDR' => '10.0.0.1']);

        $this->assertSame(200, $middleware->process($request, $handler)->getStatusCode());
        $this->assertSame(200, $middleware->process($request, $handler)->getStatusCode());

        $this->expectException(RateLimitExceededException::class);
        $middleware->process($request, $handler);
    }
}
