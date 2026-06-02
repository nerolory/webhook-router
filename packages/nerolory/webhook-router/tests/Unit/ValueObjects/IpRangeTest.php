<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Tests\Unit\ValueObjects;

use PHPUnit\Framework\TestCase;
use nerolory\WebhookRouter\ValueObjects\IpAddress;
use nerolory\WebhookRouter\ValueObjects\IpRange;

final class IpRangeTest extends TestCase
{
    public function test_ipv4_cidr_contains(): void
    {
        $range = new IpRange('185.71.76.0/27');

        $this->assertTrue($range->contains(new IpAddress('185.71.76.5')));
        $this->assertFalse($range->contains(new IpAddress('185.71.76.50')));
        $this->assertFalse($range->contains(new IpAddress('185.71.77.5')));
    }

    public function test_single_ipv4(): void
    {
        $range = new IpRange('77.75.156.11');

        $this->assertTrue($range->contains(new IpAddress('77.75.156.11')));
        $this->assertFalse($range->contains(new IpAddress('77.75.156.12')));
    }

    public function test_ipv6_cidr_contains(): void
    {
        $range = new IpRange('2a02:5180::/32');

        $this->assertTrue($range->contains(new IpAddress('2a02:5180::1')));
        $this->assertFalse($range->contains(new IpAddress('2a02:5181::1')));
    }
}
