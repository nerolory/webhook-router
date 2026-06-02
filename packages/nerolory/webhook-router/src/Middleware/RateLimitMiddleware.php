<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use nerolory\WebhookRouter\Contracts\RateLimitStoreInterface;
use nerolory\WebhookRouter\Exception\RateLimitExceededException;

final class RateLimitMiddleware implements MiddlewareInterface
{
    private const DEFAULT_MAX_REQUESTS = 100;
    private const DEFAULT_WINDOW_SECONDS = 60;

    public function __construct(
        private readonly RateLimitStoreInterface $store,
        private readonly int $maxRequests = self::DEFAULT_MAX_REQUESTS,
        private readonly int $windowSeconds = self::DEFAULT_WINDOW_SECONDS,
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $count = $this->store->hit($this->getKey($request), $this->windowSeconds);

        if ($count > $this->maxRequests) {
            throw RateLimitExceededException::create($this->maxRequests, $this->windowSeconds);
        }

        return $handler->handle($request);
    }

    private function getKey(ServerRequestInterface $request): string
    {
        $serverParams = $request->getServerParams();
        $ip = $serverParams['REMOTE_ADDR'] ?? null;
        $path = $request->getUri()->getPath();

        return sprintf('%s:%s', is_string($ip) ? $ip : 'unknown', $path);
    }
}
