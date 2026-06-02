<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Provider\YooKassa;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Contracts\SignatureVerifierInterface;
use nerolory\WebhookRouter\Exception\InvalidSignatureException;
use nerolory\WebhookRouter\Exception\IpNotAllowedException;
use nerolory\WebhookRouter\ValueObjects\IpAddress;
use nerolory\WebhookRouter\ValueObjects\IpRange;

final class YooKassaSignatureVerifier implements SignatureVerifierInterface
{
    private const AUTHORIZATION_HEADER = 'Authorization';

    /**
     * Official YooKassa IP addresses (as of 2024)
     * @var array<string>
     */
    private const ALLOWED_IPS = [
        '185.71.76.0/27',
        '185.71.77.0/27',
        '77.75.153.0/25',
        '77.75.156.11',
        '77.75.156.35',
        '77.75.154.128/25',
        '2a02:5180::/32',
    ];

    /**
     * @param array<string> $allowedIps
     */
    public function __construct(
        private readonly array $allowedIps = self::ALLOWED_IPS,
        private readonly bool $checkIp = true,
    ) {
    }

    public function verify(ServerRequestInterface $request, string $secret): void
    {
        if ($this->checkIp) {
            $this->verifyIpAddress($request);
        }

        $authHeader = $request->getHeaderLine(self::AUTHORIZATION_HEADER);

        if ($authHeader === '') {
            throw InvalidSignatureException::missing();
        }

        if (!str_starts_with($authHeader, 'Basic ')) {
            throw InvalidSignatureException::invalid();
        }

        $credentials = base64_decode(substr($authHeader, 6), true);

        if ($credentials === false) {
            throw InvalidSignatureException::invalid();
        }

        $expectedCredentials = sprintf(':%s', $secret);

        if (!hash_equals($expectedCredentials, $credentials)) {
            throw InvalidSignatureException::invalid();
        }
    }

    private function verifyIpAddress(ServerRequestInterface $request): void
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
