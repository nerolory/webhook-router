<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Contracts;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Exception\InvalidSignatureException;

interface SignatureVerifierInterface
{
    /**
     * Verify the webhook signature from the request.
     *
     * Throw-only contract: returns nothing on success, throws on failure.
     *
     * @param ServerRequestInterface $request The incoming webhook request
     * @param string $secret The secret key for signature verification
     * @throws InvalidSignatureException If signature is invalid or missing
     */
    public function verify(ServerRequestInterface $request, string $secret): void;
}
