<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\OrderRepositoryContract;
use App\Contracts\Repositories\PaymentMethodRepositoryContract;
use App\Contracts\Services\CartServiceContract;
use App\Contracts\Services\CheckoutServiceContract;
use App\Contracts\Services\PaymentServiceContract;
use App\DTO\CheckoutResult;
use App\Exceptions\InvalidCartOperationException;
use App\Exceptions\UnauthenticatedException;
use App\Models\User;
use App\Services\Logging\LoggingService;
use Illuminate\Contracts\Auth\Authenticatable;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;

/**
 * Сервис оформления заказа.
 *
 * Оркестрирует цепочку: проверка аутентификации, выбор способа оплаты,
 * создание заказа, инициация платежа и очистка корзины.
 */
class CheckoutService implements CheckoutServiceContract
{
    public function __construct(
        private readonly CartServiceContract $cart,
        private readonly OrderRepositoryContract $orders,
        private readonly PaymentServiceContract $payments,
        private readonly PaymentMethodRepositoryContract $paymentMethods,
        private readonly LoggingService $logger,
    ) {}

    /**
     * Создаёт заказ и инициирует платёж для аутентифицированного пользователя.
     *
     * @param  Authenticatable|null $user            Пользователь из Guard.
     * @param  string               $paymentProvider Идентификатор провайдера (драйвера).
     * @param  PaymentMethodType    $method          Тип подтверждения (redirect/qr).
     *
     * @throws UnauthenticatedException      Если пользователь не аутентифицирован.
     * @throws InvalidCartOperationException Если корзина пуста.
     */
    public function process(Authenticatable|null $user, string $paymentProvider, PaymentMethodType $method): CheckoutResult
    {
        $this->logger->info('CheckoutService: processing checkout', [
            'user_id' => $user?->id,
            'payment_provider' => $paymentProvider,
            'method' => $method->value,
        ]);

        if (! $user instanceof User) {
            $this->logger->warning('CheckoutService: unauthenticated user attempted checkout');
            throw new UnauthenticatedException();
        }

        $total = $this->cart->total();

        if ($total->amount() === 0) {
            $this->logger->warning('CheckoutService: empty cart during checkout', ['user_id' => $user->id]);
            throw new InvalidCartOperationException('корзина пуста');
        }

        try {
            $paymentMethod = $this->paymentMethods->findByProvider($paymentProvider);
            $this->logger->debug('CheckoutService: payment method found', ['provider' => $paymentProvider]);

            $order = $this->orders->create(
                user: $user,
                paymentMethod: $paymentMethod,
                total: $total->amount(),
            );
            $this->logger->info('CheckoutService: order created', ['order_id' => $order->id, 'user_id' => $user->id]);

            $payment = $this->payments->createPayment($order, $paymentMethod, $method);
            $this->logger->info('CheckoutService: payment created', ['order_id' => $order->id, 'payment_id' => $payment->id->value()]);

            $this->cart->clear();
            $this->logger->debug('CheckoutService: cart cleared', ['order_id' => $order->id]);

            return new CheckoutResult($order, $payment);
        } catch (\Throwable $e) {
            $this->logger->error('CheckoutService: checkout failed', [
                'user_id' => $user->id,
                'payment_provider' => $paymentProvider,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
