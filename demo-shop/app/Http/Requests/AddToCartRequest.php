<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Валидация запроса добавления товара в корзину.
 */
class AddToCartRequest extends FormRequest
{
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
     * Опциональное quantity получает значение по умолчанию до валидации.
     */
    protected function prepareForValidation(): void
    {
        if (!$this->has('quantity')) {
            $this->merge(['quantity' => 1]);
        }
    }

    /**
     * Возвращает правила валидации.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_slug' => ['required', 'string'],
            'quantity'     => ['required', 'integer', 'min:1'],
        ];
    }
}
