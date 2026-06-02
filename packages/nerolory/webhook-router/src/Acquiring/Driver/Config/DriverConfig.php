<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Driver\Config;

/**
 * Типизированный конфиг одного драйвера эквайринга.
 *
 * Создаётся клиентом из его конфигурации (массив config → объект СРАЗУ),
 * далее пакет работает только с этим объектом.
 */
final readonly class DriverConfig
{
    public function __construct(
        public string $name,
        public string $secret,
        public string $baseUrl,
        public string $webhookEndpoint,
    ) {
    }
}
