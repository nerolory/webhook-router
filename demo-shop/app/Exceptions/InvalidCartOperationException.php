<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Исключение, выбрасываемое при недопустимых операциях с корзиной (например, пустая корзина при оформлении).
 */
final class InvalidCartOperationException extends AppException
{
    /**
     * @param  string $reason Причина ошибки.
     */
    public function __construct(string $reason)
    {
        parent::__construct(
            message: "Ошибка корзины: {$reason}. Пожалуйста, обновите страницу или сообщите администрации.",
            statusCode: 422,
        );
    }
}
