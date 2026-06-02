<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Исключение, выбрасываемое при попытке использовать недоступный способ оплаты.
 */
final class PaymentMethodNotFoundException extends AppException
{
    /**
     * @param  string $provider Идентификатор провайдера, который не был найден.
     */
    public function __construct(string $provider)
    {
        parent::__construct(
            message: "Способ оплаты «{$provider}» недоступен. Пожалуйста, выберите другой или сообщите администрации.",
            statusCode: 422,
        );
    }
}
