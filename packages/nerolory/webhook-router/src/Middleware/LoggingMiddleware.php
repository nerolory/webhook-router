<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class LoggingMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly LoggerInterface $logger = new NullLogger(),
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $startTime = microtime(true);

        $this->logger->info('Webhook request received', [
            'method' => $request->getMethod(),
            'uri' => (string) $request->getUri(),
            'headers' => $request->getHeaders(),
        ]);

        try {
            $response = $handler->handle($request);

            $duration = microtime(true) - $startTime;

            $this->logger->info('Webhook request processed successfully', [
                'status_code' => $response->getStatusCode(),
                'duration_ms' => round($duration * 1000, 2),
            ]);

            return $response;
        } catch (\Throwable $e) {
            $duration = microtime(true) - $startTime;

            $this->logger->error('Webhook request failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'duration_ms' => round($duration * 1000, 2),
            ]);

            throw $e;
        }
    }
}
