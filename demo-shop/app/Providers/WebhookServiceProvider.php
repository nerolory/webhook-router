<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Webhook\PaymentCanceledHandler;
use App\Services\Webhook\PaymentSucceededHandler;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use nerolory\WebhookRouter\Acquiring\Contracts\PaymentGatewayInterface;
use nerolory\WebhookRouter\Acquiring\Driver\Config\DriverConfig;
use nerolory\WebhookRouter\Acquiring\Driver\Contracts\AcquirerDriverInterface;
use nerolory\WebhookRouter\Acquiring\Driver\Fake\FakeDriver;
use nerolory\WebhookRouter\Acquiring\Driver\PayPal\PayPalDriver;
use nerolory\WebhookRouter\Acquiring\Driver\Registry\DriverRegistry;
use nerolory\WebhookRouter\Acquiring\Driver\YooKassa\YooKassaDriver;
use nerolory\WebhookRouter\Acquiring\Exception\UnsupportedMethodException;
use nerolory\WebhookRouter\Acquiring\Gateway\AcquirerManager;
use nerolory\WebhookRouter\Router\WebhookRouter;
use nerolory\WebhookRouter\WebhookProcessor;

/**
 * Точка подключения acquiring-модуля: единственное место, где магазин
 * знает о конкретных драйверах. Сборка идёт из config/acquiring.php.
 */
class WebhookServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DriverRegistry::class, fn (Application $app): DriverRegistry => $this->buildRegistry());

        $this->app->singleton(WebhookRouter::class, function (Application $app): WebhookRouter {
            $router = new WebhookRouter();
            $router->on('payment.succeeded', $app->make(PaymentSucceededHandler::class));
            $router->on('payment.canceled', $app->make(PaymentCanceledHandler::class));

            return $router;
        });

        $this->app->singleton(PaymentGatewayInterface::class, fn (Application $app): AcquirerManager => new AcquirerManager(
            $app->make(DriverRegistry::class),
            new WebhookProcessor($app->make(WebhookRouter::class)),
        ));
    }

    public function boot(): void {}

    private function buildRegistry(): DriverRegistry
    {
        $registry = new DriverRegistry();

        /** @var array<string, array{secret: string, base_url: string, webhook_endpoint: string}> $drivers */
        $drivers = config('acquiring.drivers', []);

        foreach ($drivers as $name => $settings) {
            $registry->add($this->makeDriver($name, new DriverConfig(
                name: $name,
                secret: $settings['secret'],
                baseUrl: $settings['base_url'],
                webhookEndpoint: $settings['webhook_endpoint'],
            )));
        }

        return $registry;
    }

    private function makeDriver(string $name, DriverConfig $config): AcquirerDriverInterface
    {
        return match ($name) {
            'fake' => new FakeDriver($config),
            'yookassa' => new YooKassaDriver($config),
            'paypal' => new PayPalDriver($config),
            default => throw UnsupportedMethodException::forDriver($name),
        };
    }
}
