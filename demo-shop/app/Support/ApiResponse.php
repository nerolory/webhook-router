<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\JsonResponse;

/**
 * Единый конверт ответа для JSON-эндпоинтов.
 *
 * Структура: { ok: bool, data?: mixed, error?: { code, message } } —
 * чтобы клиентский (Vue) код всегда обрабатывал ответ единообразно.
 */
final class ApiResponse
{
    public static function ok(mixed $data = null, int $status = 200): JsonResponse
    {
        return new JsonResponse(['ok' => true, 'data' => $data], $status);
    }

    public static function error(string $code, string $message, int $status = 400): JsonResponse
    {
        return new JsonResponse([
            'ok' => false,
            'error' => ['code' => $code, 'message' => $message],
        ], $status);
    }
}
