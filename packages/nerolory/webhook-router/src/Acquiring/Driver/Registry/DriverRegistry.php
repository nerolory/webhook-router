<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Driver\Registry;

use nerolory\WebhookRouter\Acquiring\Driver\Contracts\AcquirerDriverInterface;
use nerolory\WebhookRouter\Acquiring\Exception\UnsupportedMethodException;

/**
 * Типизированный реестр драйверов эквайрингов, доступных по имени.
 */
final class DriverRegistry
{
    /**
     * @var array<string, AcquirerDriverInterface>
     */
    private array $drivers = [];

    public function add(AcquirerDriverInterface $driver): self
    {
        $this->drivers[$driver->name()] = $driver;

        return $this;
    }

    public function get(string $name): AcquirerDriverInterface
    {
        if (!isset($this->drivers[$name])) {
            throw UnsupportedMethodException::forDriver($name);
        }

        return $this->drivers[$name];
    }

    public function has(string $name): bool
    {
        return isset($this->drivers[$name]);
    }
}
