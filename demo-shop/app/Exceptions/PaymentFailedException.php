<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Исключение, выбрасываемое при сбое обработки платежа через эквайринг.
 */
final class PaymentFailedException extends AppException
{
    /**
     * @param  ?\Throwable $previous Предыдущее исключение для цепочки.
     */
    public function __construct(?\Throwable $previous = null)
    {
        parent::__construct(
            message: 'Не удалось обработать платёж. Пожалуйста, попробуйте позже или сообщите администрации.',
            statusCode: 502,
            previous: $previous,
        );
    }
}
