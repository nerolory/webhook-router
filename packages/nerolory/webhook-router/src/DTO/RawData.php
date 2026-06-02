<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\DTO;

/**
 * Инкапсулирует «сырые» декодированные данные webhook (исходный JSON).
 *
 * Это легальная инкапсуляция массива: наружу отдаются только типобезопасные
 * методы доступа, чтобы хендлеры не зависели от формы вложенного массива.
 */
final readonly class RawData
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        private array $data,
    ) {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }

    /**
     * Достаёт значение по «пути» вложенных ключей (dot-нотация без точек, по сегментам).
     */
    public function dig(string ...$keys): mixed
    {
        $current = $this->data;

        foreach ($keys as $key) {
            if (!is_array($current) || !array_key_exists($key, $current)) {
                return null;
            }
            $current = $current[$key];
        }

        return $current;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->data;
    }
}
