<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Исключение, выбрасываемое при попытке неаутентифицированного доступа.
 */
final class UnauthenticatedException extends AppException
{
    public function __construct()
    {
        parent::__construct(
            message: 'Для выполнения этого действия необходимо войти в систему.',
            statusCode: 401,
        );
    }
}
