<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Driver\Contracts;

use Psr\Http\Message\ServerRequestInterface;
use nerolory\WebhookRouter\Acquiring\Http\HeaderBag;
use nerolory\WebhookRouter\Acquiring\Request\CreatePaymentRequest;
use nerolory\WebhookRouter\Acquiring\Result\PaymentResult;
use nerolory\WebhookRouter\DTO\WebhookPayload;
use nerolory\WebhookRouter\Exception\InvalidSignatureException;
use nerolory\WebhookRouter\Exception\MalformedPayloadException;

/**
 * Контракт драйвера эквайринга (Layer 2).
 *
 * Каждый эквайринг (Fake/YooKassa/PayPal/Сбер/...) реализует этот интерфейс.
 * Секрет и эндпоинты драйвер получает через DriverConfig в конструкторе,
 * поэтому verify() не принимает секрет в аргументах.
 */
interface AcquirerDriverInterface
{
    /**
     * Машиночитаемое имя драйвера: 'fake' | 'yookassa' | 'paypal'.
     */
    public function name(): string;

    /**
     * Создаёт платёж на стороне эквайринга (исходящий вызов).
     */
    public function createPayment(CreatePaymentRequest $request): PaymentResult;

    /**
     * Проверяет подпись входящего webhook.
     *
     * @throws InvalidSignatureException Если подпись отсутствует или неверна.
     */
    public function verify(ServerRequestInterface $request): void;

    /**
     * Нормализует входящий webhook в общий формат.
     *
     * @throws MalformedPayloadException Если payload невозможно разобрать.
     */
    public function parse(ServerRequestInterface $request): WebhookPayload;

    /**
     * Формирует заголовки подписи для исходящего payload.
     *
     * Используется эмулятором и тестами, чтобы сгенерировать запрос,
     * который пройдёт verify() этого же драйвера.
     */
    public function sign(string $payload): HeaderBag;
}
