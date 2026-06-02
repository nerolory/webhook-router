<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Исключение, выбрасываемое при попытке доступа к несуществующему товару.
 */
final class ProductNotFoundException extends AppException
{
    /**
     * @param  string $slug Slug товара, который не был найден.
     */
    public function __construct(string $slug)
    {
        parent::__construct(
            message: "Товар «{$slug}» не найден. Попробуйте обновить страницу или сообщите администрации.",
            statusCode: 404,
        );
    }
}
