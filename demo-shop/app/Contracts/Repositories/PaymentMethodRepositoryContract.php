<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Collection;

interface PaymentMethodRepositoryContract
{
    /**
     * Возвращает все активные способы оплаты.
     *
     * @return Collection<int, PaymentMethod>
     */
    public function allActive(): Collection;

    /**
     * Находит активный способ оплаты по идентификатору провайдера.
     *
     * @param  string $provider Идентификатор провайдера (stripe, yookassa и др.).
     *
     * @return PaymentMethod
     *
     * @throws \App\Exceptions\PaymentMethodNotFoundException Если провайдер не найден или неактивен.
     */
    public function findByProvider(string $provider): PaymentMethod;
}
