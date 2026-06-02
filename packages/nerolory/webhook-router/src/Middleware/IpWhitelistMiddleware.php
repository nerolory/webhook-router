<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use nerolory\WebhookRouter\Exception\IpNotAllowedException;
use nerolory\WebhookRouter\ValueObjects\IpAddress;
use nerolory\WebhookRouter\ValueObjects\IpRange;

final class IpWhitelistMiddleware implements MiddlewareInterface
{
    /**
     * @param array<string> $allowedIps Одиночные IP или CIDR-диапазоны.
     */
    public function __construct(
        private readonly array $allowedIps,
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $serverParams = $request->getServerParams();
        $clientIp = $serverParams['REMOTE_ADDR'] ?? null;

        if (!is_string($clientIp) || $clientIp === '') {
            throw IpNotAllowedException::forIp('unknown');
        }

        try {
            $ipAddress = new IpAddress($clientIp);
        } catch (\InvalidArgumentException $e) {
            throw IpNotAllowedException::forIp($clientIp);
        }

        if (!$this->isIpAllowed($ipAddress)) {
            throw IpNotAllowedException::forIp($clientIp);
        }

        return $handler->handle($request);
    }

    private function isIpAllowed(IpAddress $ip): bool
    {
        foreach ($this->allowedIps as $allowedRange) {
            if ((new IpRange($allowedRange))->contains($ip)) {
                return true;
            }
        }

        return false;
    }
}
