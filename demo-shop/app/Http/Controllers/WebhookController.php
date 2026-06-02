<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use nerolory\WebhookRouter\Acquiring\Contracts\PaymentGatewayInterface;
use nerolory\WebhookRouter\Exception\WebhookException;
use nerolory\WebhookRouter\WebhookProcessor;
use Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory;

/**
 * Контроллер приёма webhook-событий от платёжных провайдеров.
 */
class WebhookController extends Controller
{
    public function __construct(
        private readonly WebhookProcessor $processor,
        private readonly PaymentGatewayInterface $gateway,
    ) {}

    /**
     * Обрабатывает входящий webhook-запрос от указанного провайдера.
     *
     * @param  Request $request  Входящий HTTP-запрос.
     * @param  string  $provider Идентификатор провайдера из URL (stripe, yookassa и др.).
     *
     * @return JsonResponse
     */
    public function handle(Request $request, string $provider): JsonResponse
    {
        $psrRequest = (new PsrHttpFactory())->createRequest($request);

        try {
            $this->gateway->handleWebhook($psrRequest, $provider);
        } catch (WebhookException $e) {
            return response()->json([
                'error'   => true,
                'message' => $e->getMessage(),
            ], 400);
        }

        return response()->json([
            'status'   => 'accepted',
            'provider' => $provider,
        ]);
    }
}
