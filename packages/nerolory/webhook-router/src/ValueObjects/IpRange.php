<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\ValueObjects;

use InvalidArgumentException;

/**
 * Диапазон IP-адресов в нотации CIDR (или одиночный IP).
 *
 * Единый переиспользуемый матчер для middleware и верификаторов провайдеров.
 * Поддерживает IPv4 и IPv6.
 */
final readonly class IpRange
{
    private string $subnet;
    private ?int $bits;

    public function __construct(string $range)
    {
        $trimmed = trim($range);

        if ($trimmed === '') {
            throw new InvalidArgumentException('IP range cannot be empty.');
        }

        if (!str_contains($trimmed, '/')) {
            if (filter_var($trimmed, FILTER_VALIDATE_IP) === false) {
                throw new InvalidArgumentException(sprintf('Invalid IP: %s', $trimmed));
            }
            $this->subnet = $trimmed;
            $this->bits = null;

            return;
        }

        [$subnet, $bits] = explode('/', $trimmed, 2);

        if (filter_var($subnet, FILTER_VALIDATE_IP) === false || !ctype_digit($bits)) {
            throw new InvalidArgumentException(sprintf('Invalid CIDR range: %s', $trimmed));
        }

        $this->subnet = $subnet;
        $this->bits = (int) $bits;
    }

    public function contains(IpAddress $ip): bool
    {
        $ipString = $ip->getValue();

        if ($this->bits === null) {
            return $ipString === $this->subnet;
        }

        if (filter_var($ipString, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false) {
            return $this->matchesIpv6($ipString);
        }

        return $this->matchesIpv4($ipString);
    }

    private function matchesIpv4(string $ip): bool
    {
        $ipLong = ip2long($ip);
        $subnetLong = ip2long($this->subnet);

        if ($ipLong === false || $subnetLong === false || $this->bits === null) {
            return false;
        }

        if ($this->bits === 0) {
            return true;
        }

        $mask = -1 << (32 - $this->bits);

        return ($ipLong & $mask) === ($subnetLong & $mask);
    }

    private function matchesIpv6(string $ip): bool
    {
        $ipBinary = inet_pton($ip);
        $subnetBinary = inet_pton($this->subnet);

        if ($ipBinary === false || $subnetBinary === false || $this->bits === null) {
            return false;
        }

        $bitsToCheck = $this->bits;

        for ($i = 0; $i < 16; $i++) {
            if ($bitsToCheck <= 0) {
                break;
            }

            $mask = $bitsToCheck >= 8 ? 0xFF : (0xFF << (8 - $bitsToCheck)) & 0xFF;

            if ((ord($ipBinary[$i]) & $mask) !== (ord($subnetBinary[$i]) & $mask)) {
                return false;
            }

            $bitsToCheck -= 8;
        }

        return true;
    }
}
