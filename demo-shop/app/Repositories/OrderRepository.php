<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryContract;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\Logging\LoggingService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use nerolory\WebhookRouter\Acquiring\ValueObjects\OrderReference;

/**
 * Репозиторий заказов.
 *
 * Реализация использует Eloquent ORM с Postgres.
 */
class OrderRepository implements OrderRepositoryContract
{
    public function __construct(
        private readonly LoggingService $logger,
    ) {}
    /**
     * Создаёт запись заказа.
     *
     * @param  User          $user          Аутентифицированный пользователь.
     * @param  PaymentMethod $paymentMethod Выбранный способ оплаты.
     * @param  int           $total         Сумма заказа в копейках.
     *
     * @return Order
     */
    public function create(User $user, PaymentMethod $paymentMethod, int $total): Order
    {
        $this->logger->info('OrderRepository: creating order', [
            'user_id' => $user->id,
            'payment_method_id' => $paymentMethod->id,
            'total' => $total,
        ]);

        try {
            /** @var Order */
            $order = Order::create([
                'id'                => (string) Str::uuid(),
                'user_id'           => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'status'            => OrderStatus::PENDING,
                'total'             => $total,
            ]);

            $this->logger->info('OrderRepository: order created', ['order_id' => $order->id, 'user_id' => $user->id]);
            return $order;
        } catch (\Throwable $e) {
            $this->logger->error('OrderRepository: failed to create order', [
                'user_id' => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Обновляет статус заказа по его ссылке.
     *
     * @param  OrderReference $order Ссылка на заказ.
     * @param  OrderStatus    $status Новый статус.
     */
    public function updateStatus(OrderReference $order, OrderStatus $status): void
    {
        $this->logger->info('OrderRepository: updating order status', [
            'order_id' => $order->value(),
            'status' => $status->value,
        ]);

        try {
            Order::query()
                ->whereKey($order->value())
                ->update(['status' => $status->value]);

            $this->logger->debug('OrderRepository: order status updated', [
                'order_id' => $order->value(),
                'status' => $status->value,
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('OrderRepository: failed to update order status', [
                'order_id' => $order->value(),
                'status' => $status->value,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Возвращает все заказы.
     *
     * @return Collection<int, Order>
     */
    public function all(): Collection
    {
        /** @var Collection<int, Order> */
        return Order::latest()->get();
    }

    /**
     * Возвращает заказы конкретного пользователя.
     *
     * @param  int $userId Идентификатор пользователя.
     *
     * @return Collection<int, Order>
     */
    public function getByUserId(int $userId): Collection
    {
        $this->logger->debug('OrderRepository: fetching orders by user', ['user_id' => $userId]);

        try {
            /** @var Collection<int, Order> */
            $orders = Order::where('user_id', $userId)
                ->latest()
                ->get();

            $this->logger->debug('OrderRepository: orders fetched', ['user_id' => $userId, 'count' => $orders->count()]);
            return $orders;
        } catch (\Throwable $e) {
            $this->logger->error('OrderRepository: failed to fetch orders', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
