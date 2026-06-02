<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Contracts;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\DTO\WebhookPayload;
use nerolory\WebhookRouter\Exception\MalformedPayloadException;

interface PayloadParserInterface
{
    /**
     * Parse the webhook payload from the request.
     *
     * @param ServerRequestInterface $request The incoming webhook request
     * @return WebhookPayload The parsed payload
     * @throws MalformedPayloadException If payload cannot be parsed
     */
    public function parse(ServerRequestInterface $request): WebhookPayload;
}
