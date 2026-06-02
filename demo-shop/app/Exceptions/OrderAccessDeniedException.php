<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Исключение, выбрасываемое при попытке доступа к чужому заказу.
 */
final class OrderAccessDeniedException extends AppException
{
    public function __construct()
    {
        parent::__construct(
            message: 'У вас нет доступа к этому заказу.',
            statusCode: 403,
        );
    }
}
