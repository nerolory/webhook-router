<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Contracts\Repositories\PaymentMethodRepositoryContract;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Валидация запроса оформления заказа.
 */
class CheckoutRequest extends FormRequest
{
    /**
     * @param  PaymentMethodRepositoryContract $paymentMethods Репозиторий способов оплаты.
     */
    public function __construct(
        private readonly PaymentMethodRepositoryContract $paymentMethods,
    ) {
        parent::__construct();
    }

    /**
     * Определяет, авторизован ли пользователь для выполнения запроса.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Опциональный method получает значение по умолчанию до валидации.
     */
    protected function prepareForValidation(): void
    {
        if (!$this->has('method')) {
            $this->merge(['method' => 'redirect']);
        }
    }

    /**
     * Возвращает правила валидации.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $activeProviders = $this->paymentMethods->allActive()
            ->pluck('provider')
            ->toArray();

        return [
            'payment_provider' => ['required', 'string', 'in:' . implode(',', $activeProviders)],
            'method'           => ['required', 'string', 'in:redirect,qr'],
        ];
    }
}
