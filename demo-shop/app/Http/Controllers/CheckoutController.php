<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Repositories\PaymentMethodRepositoryContract;
use App\Contracts\Services\CartServiceContract;
use App\Contracts\Services\CheckoutServiceContract;
use App\DTO\CheckoutResult;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use nerolory\WebhookRouter\Acquiring\ValueObjects\PaymentMethodType;

/**
 * Контроллер оформления заказа.
 */
class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartServiceContract $cart,
        private readonly CheckoutServiceContract $checkout,
        private readonly PaymentMethodRepositoryContract $paymentMethods,
    ) {}

    /**
     * Возвращает страницу оформления заказа.
     *
     * @return Response
     */
    public function index(): Response
    {
        $methods = $this->paymentMethods->allActive()
            ->map(fn ($m) => ['provider' => $m->provider, 'label' => $m->label])
            ->values();

        return Inertia::render('Checkout/Index', [
            'total'          => $this->cart->total()->amount(),
            'paymentMethods' => $methods,
        ]);
    }

    /**
     * Оформляет заказ. Аутентификация гарантирована middleware.
     *
     * @param  CheckoutRequest $request Валидированный запрос с payment_provider и method.
     *
     * @return RedirectResponse
     */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $result = $this->checkout->process(
            user: $request->user(),
            paymentProvider: $request->validated('payment_provider'),
            method: PaymentMethodType::from($request->validated('method')),
        );

        return redirect('/orders')->with('flash', [
            'order'   => (new OrderResource($result->order))->resolve(),
            'payment' => $result->payment,
        ]);
    }
}
