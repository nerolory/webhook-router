<?php

declare(strict_types=1);

namespace App\Services\Logging;

use Illuminate\Support\Facades\Log;

/**
 * Сервис логирования с поддержкой уровней.
 *
 * Критические ошибки (critical, error) логируются всегда.
 * Некритические (warning, info, debug) логируются только в режиме dev
 * или если включен режим отладки (ENABLE_DEBUG_LOGGING=true).
 */
final class LoggingService
{
    private bool $isDebugEnabled;
    private bool $isLocalEnv;

    public function __construct()
    {
        $this->isDebugEnabled = filter_var(env('ENABLE_DEBUG_LOGGING', false), FILTER_VALIDATE_BOOLEAN);
        $this->isLocalEnv = app()->environment('local', 'testing');
    }

    /**
     * Логирует критическую ошибку (всегда).
     *
     * @param  string $message Сообщение.
     * @param  array  $context Контекст.
     */
    public function critical(string $message, array $context = []): void
    {
        Log::critical($message, $context);
    }

    /**
     * Логирует ошибку (всегда).
     *
     * @param  string $message Сообщение.
     * @param  array  $context Контекст.
     */
    public function error(string $message, array $context = []): void
    {
        Log::error($message, $context);
    }

    /**
     * Логирует предупреждение (только в dev или режиме отладки).
     *
     * @param  string $message Сообщение.
     * @param  array  $context Контекст.
     */
    public function warning(string $message, array $context = []): void
    {
        if ($this->shouldLogNonCritical()) {
            Log::warning($message, $context);
        }
    }

    /**
     * Логирует информационное сообщение (только в dev или режиме отладки).
     *
     * @param  string $message Сообщение.
     * @param  array  $context Контекст.
     */
    public function info(string $message, array $context = []): void
    {
        if ($this->shouldLogNonCritical()) {
            Log::info($message, $context);
        }
    }

    /**
     * Логирует отладочное сообщение (только в dev или режиме отладки).
     *
     * @param  string $message Сообщение.
     * @param  array  $context Контекст.
     */
    public function debug(string $message, array $context = []): void
    {
        if ($this->shouldLogNonCritical()) {
            Log::debug($message, $context);
        }
    }

    /**
     * Определяет, нужно ли логировать некритические сообщения.
     *
     * @return bool
     */
    private function shouldLogNonCritical(): bool
    {
        return $this->isDebugEnabled || $this->isLocalEnv;
    }
}
