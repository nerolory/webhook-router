# Webhook Router

Framework-agnostic webhook validation and routing library with PSR-7/PSR-15 support for Stripe and YooKassa.

## Features

- **Framework-agnostic**: Works with any PHP framework or standalone
- **PSR-7/PSR-15 compliant**: Standard HTTP message and middleware interfaces
- **PSR-3 logging**: Integrated logging support
- **Strict typing**: PHP 8.1+ with strict types and readonly properties
- **DDD approach**: Value Objects, DTOs, and clear contracts
- **Multiple providers**: Stripe and YooKassa out of the box
- **Security**: Signature verification, IP whitelisting, rate limiting
- **Extensible**: Easy to add custom providers and handlers

## Installation

```bash
composer require vendorname/webhook-router
```

## Quick Start

### Basic Usage

```php
use VendorName\WebhookRouter\Router\WebhookRouter;
use VendorName\WebhookRouter\WebhookProcessor;
use VendorName\WebhookRouter\Provider\Stripe\StripeSignatureVerifier;
use VendorName\WebhookRouter\Provider\Stripe\StripePayloadParser;

// Create router and register handlers
$router = new WebhookRouter();
$router->on('payment.succeeded', new PaymentSucceededHandler());
$router->on('payment.failed', new PaymentFailedHandler());

// Configure processor
$processor = new WebhookProcessor(
    router: $router,
    providers: [
        'stripe' => [
            'verifier' => new StripeSignatureVerifier(),
            'parser' => new StripePayloadParser(),
            'secret' => 'your_stripe_webhook_secret',
        ],
    ],
);

// Process incoming webhook (PSR-7 request)
$processor->process($request, 'stripe');
```

### With Middleware

```php
use VendorName\WebhookRouter\Middleware\SignatureValidationMiddleware;
use VendorName\WebhookRouter\Middleware\IpWhitelistMiddleware;
use VendorName\WebhookRouter\Middleware\RateLimitMiddleware;
use VendorName\WebhookRouter\Middleware\LoggingMiddleware;

// Create middleware pipeline
$middleware = [
    new LoggingMiddleware($logger),
    new RateLimitMiddleware(maxRequests: 100, windowSeconds: 60),
    new IpWhitelistMiddleware(['185.71.76.0/27']),
    new SignatureValidationMiddleware($verifier, $secret),
];

// Apply middleware in your PSR-15 compatible framework
```

## Providers

### Stripe

```php
use VendorName\WebhookRouter\Provider\Stripe\StripeSignatureVerifier;
use VendorName\WebhookRouter\Provider\Stripe\StripePayloadParser;
use VendorName\WebhookRouter\Provider\Stripe\StripeEventFactory;

$verifier = new StripeSignatureVerifier(tolerance: 300);
$parser = new StripePayloadParser();
$factory = new StripeEventFactory();
```

### YooKassa

```php
use VendorName\WebhookRouter\Provider\YooKassa\YooKassaSignatureVerifier;
use VendorName\WebhookRouter\Provider\YooKassa\YooKassaPayloadParser;
use VendorName\WebhookRouter\Provider\YooKassa\YooKassaEventFactory;

$verifier = new YooKassaSignatureVerifier(
    allowedIps: ['185.71.76.0/27', '185.71.77.0/27'],
    checkIp: true,
);
$parser = new YooKassaPayloadParser();
$factory = new YooKassaEventFactory();
```

## Creating Custom Handlers

```php
use VendorName\WebhookRouter\Contracts\WebhookHandlerInterface;
use VendorName\WebhookRouter\Event\WebhookEvent;

class PaymentSucceededHandler implements WebhookHandlerInterface
{
    public function handle(WebhookEvent $event): void
    {
        $data = $event->getData();
        $paymentId = $data['id'] ?? null;
        
        // Your business logic here
    }
}
```

## Architecture

### Value Objects

- `WebhookEventId`: Strongly-typed event ID
- `Signature`: Self-validating signature wrapper
- `IpAddress`: Validated IP address

### DTOs

- `WebhookPayload`: Immutable payload data transfer object
- `WebhookEvent`: Readonly event representation

### Middleware

- `SignatureValidationMiddleware`: Verify webhook signatures
- `IpWhitelistMiddleware`: Filter by IP address
- `RateLimitMiddleware`: Protect against flooding
- `LoggingMiddleware`: PSR-3 logging integration

## Testing

```bash
composer test
composer phpstan
composer check
```

## Requirements

- PHP >=8.1
- PSR-7 HTTP Message implementation
- PSR-15 HTTP Server Handler/Middleware implementation
- PSR-3 Logger implementation

## License

MIT
