<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

/**
 * Middleware для обработки Inertia-запросов.
 *
 * Делит данные аутентифицированного пользователя и flash-сообщения
 * между бэкендом и фронтендом.
 */
class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /**
     * Возвращает версию ассетов для инвалидации кэша.
     *
     * @param  Request $request Входящий запрос.
     *
     * @return ?string
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Возвращает данные, общие для всех Inertia-ответов.
     *
     * @param  Request $request Входящий запрос.
     *
     * @return array
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user() ? [
                    'id'   => $request->user()->id,
                    'name' => $request->user()->name,
                ] : null,
            ],
            'flash' => session()->get('flash'),
        ]);
    }
}
