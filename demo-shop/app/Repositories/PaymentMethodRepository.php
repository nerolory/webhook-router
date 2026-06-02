<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\PaymentMethodRepositoryContract;
use App\Exceptions\PaymentMethodNotFoundException;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Репозиторий способов оплаты.
 *
 * Реализация использует Eloquent ORM с кэшированием.
 */
class PaymentMethodRepository implements PaymentMethodRepositoryContract
{
    /**
     * Возвращает все активные способы оплаты.
     *
     * @return Collection<int, PaymentMethod>
     */
    public function allActive(): Collection
    {
        return Cache::remember('payment_methods:active', 86400, function () {
            /** @var Collection<int, PaymentMethod> */
            return PaymentMethod::where('is_active', true)->get();
        });
    }

    /**
     * Находит активный способ оплаты по идентификатору провайдера.
     *
     * @param  string $provider Идентификатор провайдера (stripe, yookassa и др.).
     *
     * @return PaymentMethod
     *
     * @throws PaymentMethodNotFoundException Если провайдер не найден или неактивен.
     */
    public function findByProvider(string $provider): PaymentMethod
    {
        $method = PaymentMethod::where('provider', $provider)
            ->where('is_active', true)
            ->first();

        if ($method === null) {
            throw new PaymentMethodNotFoundException($provider);
        }

        return $method;
    }
}
