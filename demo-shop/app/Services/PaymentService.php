<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\PaymentServiceContract;
use App\Jobs\SimulatePaymentWebhook;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use nerolory\WebhookRouter\Acquiring\Contracts\PaymentGatewayInterface;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;
use nerolory\WebhookRouter\Acquiring\ValueObjects\Money;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;

/**
 * Сервис инициации платежей.
 *
 * Общается с эквайрингом ИСКЛЮЧИТЕЛЬНО через фасад пакета (PaymentGatewayInterface),
 * не зная, какой драйвер используется. Для демонстрации (драйвер fake) дополнительно
 * планирует эмуляцию ответного webhook через job.
 */
class PaymentService implements PaymentServiceContract
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly Request $request,
    ) {}

    /**
     * Инициирует платёж через выбранный способ оплаты (драйвер эквайринга).
     *
     * @param  Order             $order         Созданный заказ.
     * @param  PaymentMethod     $paymentMethod Способ оплаты (provider = имя драйвера).
     * @param  PaymentMethodType $method        Тип подтверждения (redirect/qr/card).
     *
     * @return PaymentResult
     */
    public function createPayment(Order $order, PaymentMethod $paymentMethod, PaymentMethodType $method): PaymentResult
    {
        $provider = (string) $paymentMethod->provider;

        $result = $this->gateway->createPayment($provider, new CreatePaymentRequest(
            amount: Money::rub((int) $order->total),
            order: new OrderReference((string) $order->id),
            description: sprintf('Заказ %s', $order->id),
            method: $method,
            returnUrl: rtrim((string) config('app.url'), '/') . '/orders',
        ));

        $order->update(['payment_id' => $result->id->value()]);

        $baseUrl = config('acquiring.webhook_base_url') ?: $this->request->schemeAndHttpHost();

        Log::info('PaymentService: about to dispatch SimulatePaymentWebhook', [
            'provider' => $provider,
            'order_id' => $order->id,
            'payment_id' => $result->id->value(),
            'queue_connection' => config('queue.default'),
            'base_url' => $baseUrl,
        ]);

        SimulatePaymentWebhook::dispatch(
            provider: $provider,
            orderId: (string) $order->id,
            paymentId: $result->id->value(),
            succeed: true,
            baseUrl: $baseUrl,
        )->delay(now()->addSeconds(8));

        Log::info('PaymentService: SimulatePaymentWebhook dispatched successfully', [
            'provider' => $provider,
            'order_id' => $order->id,
        ]);

        return $result;
    }
}
