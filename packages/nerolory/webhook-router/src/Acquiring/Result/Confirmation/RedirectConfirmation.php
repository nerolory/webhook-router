<?php

declare(strict_types=1);

namespace nerolory\WebhookRouter\Acquiring\Result\Confirmation;

use InvalidArgumentException;

/**
 * Подтверждение платежа через переход на страницу эквайринга.
 */
final readonly class RedirectConfirmation implements ConfirmationInterface
{
    private string $url;

    public function __construct(string $url)
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException(sprintf('Invalid redirect URL: %s', $url));
        }

        $this->url = $url;
    }

    public function type(): string
    {
        return 'redirect';
    }

    public function url(): string
    {
        return $this->url;
    }
}
