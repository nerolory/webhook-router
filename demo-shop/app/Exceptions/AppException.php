<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Services\Logging\LoggingService;
use RuntimeException;

/**
 * Базовое исключение приложения.
 *
 * Все доменные исключения наследуются от этого класса. Глобальный
 * обработчик в bootstrap/app.php перехватывает их и возвращает JSON с
 * понятным сообщением вместо стандартного stack trace.
 */
abstract class AppException extends RuntimeException
{
    /**
     * @param string          $message    Сообщение для пользователя.
     * @param int             $statusCode HTTP-код ответа.
     * @param \Throwable|null $previous   Предыдущее исключение.
     *
     * @return void
     */
    public function __construct(
        string $message = 'Что-то пошло не так. Пожалуйста, сообщите администрации сайта.',
        private readonly int $statusCode = 500,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);

        $this->logException();
    }

    /**
     * Возвращает HTTP-код ответа для данного исключения.
     *
     * @return int
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Логирует исключение при создании.
     */
    private function logException(): void
    {
        $logger = app(LoggingService::class);
        $logger->error('AppException thrown', [
            'exception_class' => static::class,
            'message' => $this->getMessage(),
            'status_code' => $this->statusCode,
            'previous' => $this->getPrevious()?->getMessage(),
        ]);
    }
}
