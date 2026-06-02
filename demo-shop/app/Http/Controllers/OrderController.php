<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Services\OrderServiceContract;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\Logging\LoggingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Контроллер заказов пользователя.
 */
class OrderController extends Controller
{
    public function __construct(
        private readonly OrderServiceContract $orders,
        private readonly LoggingService $logger,
    ) {}

    /**
     * Возвращает страницу со списком заказов текущего пользователя.
     *
     * @param  Request $request Входящий HTTP-запрос.
     *
     * @return InertiaResponse
     */
    public function index(Request $request): InertiaResponse
    {
        $userId = $request->user()->id;
        $this->logger->info('OrderController: viewing orders page', ['user_id' => $userId]);

        try {
            $orders = $this->orders->getForUser($userId);
            $this->logger->debug('OrderController: orders retrieved', [
                'user_id' => $userId,
                'count' => $orders->count(),
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('OrderController: failed to retrieve orders', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }

        return Inertia::render('Orders/Index', [
            'orders' => OrderResource::collection($orders)->resolve(),
        ]);
    }

    /**
     * Удаляет заказ текущего пользователя.
     *
     * @param  Request $request Входящий HTTP-запрос.
     * @param  Order   $order   Модель заказа для удаления.
     *
     * @return RedirectResponse
     */
    public function destroy(Request $request, Order $order): RedirectResponse
    {
        $userId = $request->user()->id;
        $this->logger->info('OrderController: deleting order', [
            'user_id' => $userId,
            'order_id' => $order->id,
        ]);

        try {
            $this->orders->deleteForUser($order, $request->user());
            $this->logger->debug('OrderController: order deleted successfully', [
                'user_id' => $userId,
                'order_id' => $order->id,
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('OrderController: failed to delete order', [
                'user_id' => $userId,
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }

        return redirect('/orders', 303);
    }

    /**
     * SSE endpoint для отслеживания изменений заказов в реальном времени.
     *
     * @param  Request $request Входящий HTTP-запрос.
     *
     * @return StreamedResponse
     */
    public function streamOrders(Request $request): StreamedResponse
    {
        $userId = $request->user()->id;
        $this->logger->info('OrderController: starting SSE stream', ['user_id' => $userId]);

        return new StreamedResponse(function () use ($userId) {
            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache');
            header('Connection: keep-alive');
            header('X-Accel-Buffering: no');

            $lastStatuses = [];

            while (true) {
                $orders = $this->orders->getForUser($userId);

                $currentStatuses = $orders->map(fn($o) => $o->id . ':' . $o->status->value)->toArray();

                if ($currentStatuses !== $lastStatuses) {
                    $data = OrderResource::collection($orders)->resolve();
                    echo "data: " . json_encode($data) . "\n\n";
                    ob_flush();
                    flush();
                    $lastStatuses = $currentStatuses;
                }

                sleep(2);
            }
        });
    }
}
