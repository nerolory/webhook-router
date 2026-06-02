<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use nerolory\WebhookRouter\Acquiring\Driver\Registry\DriverRegistry;

/**
 * Эмулятор ответного webhook от эквайринга.
 *
 * Через несколько секунд после создания платежа отправляет подписанный POST
 * на собственный эндпоинт /api/webhooks/{provider}. Подпись формируется
 * драйвером пакета (sign()), поэтому знание о подписи живёт в пакете, а не здесь.
 * Используется в демо с драйвером 'fake'.
 */
class SimulatePaymentWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param  string $provider Идентификатор провайдера (fake, yookassa, paypal).
     * @param  string $orderId  Идентификатор заказа.
     * @param  string $paymentId Идентификатор платежа.
     * @param  bool   $succeed  Успешен ли платёж (true = succeeded, false = canceled).
     * @param  string $baseUrl   Базовый URL для отправки webhook.
     */
    public function __construct(
        private readonly string $provider,
        private readonly string $orderId,
        private readonly string $paymentId,
        private readonly bool $succeed = true,
        private readonly string $baseUrl = '',
    ) {}

    /**
     * Отправляет эмулированный webhook на эндпоинт обработки.
     *
     * @param  DriverRegistry $drivers Реестр драйверов для подписи.
     */
    public function handle(DriverRegistry $drivers): void
    {
        $driver = $drivers->get($this->provider);

        $payload = $this->buildPayload();
        $headers = $driver->sign($payload)->toPsrHeaders();

        $url = rtrim((string) $this->baseUrl, '/') . '/api/webhooks/' . $this->provider;

        $response = Http::withHeaders($headers)
            ->withBody($payload, 'application/json')
            ->post($url);

        Log::info('SimulatePaymentWebhook sent', [
            'provider' => $this->provider,
            'order_id' => $this->orderId,
            'status'   => $response->status(),
            'url'      => $url,
        ]);
    }

    /**
     * Формирует тело webhook в формате конкретного провайдера.
     *
     * @return string JSON-строка с payload.
     */
    private function buildPayload(): string
    {
        $eventId = uniqid('evt_', true);
        $status = $this->succeed ? 'succeeded' : 'canceled';

        $data = match ($this->provider) {
            'yookassa' => [
                'type' => 'notification',
                'event' => $this->succeed ? 'payment.succeeded' : 'payment.canceled',
                'object' => [
                    'id' => $this->paymentId,
                    'status' => $status,
                    'metadata' => ['order_id' => $this->orderId],
                ],
            ],
            'paypal' => [
                'id' => $eventId,
                'event_type' => $this->succeed ? 'PAYMENT.CAPTURE.COMPLETED' : 'CHECKOUT.ORDER.VOIDED',
                'resource' => [
                    'id' => $this->paymentId,
                    'custom_id' => $this->orderId,
                    'status' => $status,
                ],
            ],
            default => [
                'id' => $eventId,
                'type' => $this->succeed ? 'payment.succeeded' : 'payment.canceled',
                'order_id' => $this->orderId,
                'payment_id' => $this->paymentId,
                'status' => $status,
            ],
        };

        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $json === false ? '{}' : $json;
    }
}
