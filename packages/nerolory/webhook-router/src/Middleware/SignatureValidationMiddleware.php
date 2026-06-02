<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use nerolory\WebhookRouter\Contracts\SignatureVerifierInterface;

final class SignatureValidationMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly SignatureVerifierInterface $verifier,
        private readonly string $secret,
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $this->verifier->verify($request, $this->secret);

        return $handler->handle($request);
    }
}
