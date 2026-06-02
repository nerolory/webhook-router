<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Contracts;

use nerolory\WebhookRouter\Event\WebhookEvent;

interface WebhookHandlerInterface
{
    /**
     * Handle the webhook event.
     *
     * @param WebhookEvent $event The webhook event to handle
     * @return void
     */
    public function handle(WebhookEvent $event): void;
}
