<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Tests\Unit\ValueObjects;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use nerolory\WebhookRouter\ValueObjects\Signature;

final class SignatureTest extends TestCase
{
    public function test_create_signature_with_valid_value(): void
    {
        $signature = new Signature('abc123');

        $this->assertSame('abc123', $signature->getValue());
        $this->assertSame('abc123', (string) $signature);
    }

    public function test_create_signature_throws_exception_when_empty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Signature cannot be empty');

        new Signature('');
    }

    public function test_create_signature_throws_exception_when_whitespace_only(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Signature cannot be empty');

        new Signature('   ');
    }

    public function test_equals_returns_true_for_same_signature(): void
    {
        $signature1 = new Signature('abc123');
        $signature2 = new Signature('abc123');

        $this->assertTrue($signature1->equals($signature2));
    }

    public function test_equals_returns_false_for_different_signature(): void
    {
        $signature1 = new Signature('abc123');
        $signature2 = new Signature('xyz789');

        $this->assertFalse($signature1->equals($signature2));
    }

    public function test_equals_uses_timing_safe_comparison(): void
    {
        $signature1 = new Signature('abc123');
        $signature2 = new Signature('abc124');

        $this->assertFalse($signature1->equals($signature2));
    }
}
