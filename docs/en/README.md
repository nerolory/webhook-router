# webhook-router

Demo project for the `nerolory/webhook-router` package — a framework-agnostic Composer package for validating and routing webhooks with signature verification, IP whitelisting, and rate limiting.

The project includes:

- `packages/nerolory/webhook-router` — reusable webhook router package
- `demo-shop` — Laravel 11 demo shop demonstrating package integration
- Docker infrastructure with PHP-FPM, Nginx, PostgreSQL, Redis, Node, and webhook-mock

## License Agreement

**Important:** This project is demonstrative and intended for educational purposes only.

- **Prohibited:** Distribute this project as your own code or use it as a basis for a commercial product without agreement.
- **Allowed:** Integrate project components into your own or third-party projects, including paid integration services. You may offer integration and implementation services for this code, but you cannot sell the code itself or present it as your own.

If you are interested in integration services or adapting this project to your requirements, contact me to discuss terms.

## Features

### Webhook Router Package
- Multi-provider support: Fake (HMAC-SHA256), YooKassa (Basic Auth + IP whitelist), PayPal (HMAC stub)
- Signature verification with void-return contract (exceptions on failure)
- IP range matching using CIDR notation (IPv4/IPv6)
- Rate limiting with PSR Clock interface
- Layered architecture: Drivers → Gateway → Webhook Processor
- 17 unit and integration tests passing
- PHPStan level 8 compliance

### Demo Shop
- Domain-driven design with typed objects:
  - `OrderStatus` enum (pending, paid, canceled, failed)
  - `ProductSlug` value object
  - `CartItem`, `CheckoutResult` DTOs
- Service layer with contracts:
  - `CartService`, `PaymentService`, `CheckoutService`, `OrderPaymentService`
- Repository pattern with `OrderRepository`, `ProductRepository`, `PaymentMethodRepository`
- Webhook handlers using domain services
- Inertia.js + Vue 3 SPA frontend
- Payment method selector with redirect/QR confirmation options
- Unified error envelope for AppException and ValidationException

## Structure

- `packages/nerolory/webhook-router` — reusable webhook router package
- `demo-shop` — Laravel storefront application
- `docker-compose.yml` — development services
- `docker-compose.test.yml` — test services
- `docker/webhook-mock` — local webhook simulator

## Installation

### For Development

#### 1. Clone and setup environment

```bash
git clone <repository-url>
cd my_project_folder
cp demo-shop/.env.example demo-shop/.env
```

#### .env file configuration

After copying `.env.example` to `.env`, edit the following parameters if needed:

**Basic settings:**
- `APP_NAME=DemoShop` — application name
- `APP_ENV=local` — environment (local for development, production for production)
- `APP_DEBUG=true` — debug mode (true for development, false for production)
- `APP_URL=http://localhost:8080` — application URL
- `APP_KEY=` — generated automatically by `php artisan key:generate`

**Database:**
- `DB_CONNECTION=pgsql` — database type (PostgreSQL)
- `DB_HOST=postgres` — database host (docker-compose service name)
- `DB_PORT=5432` — database port
- `DB_DATABASE=demo_shop` — database name
- `DB_USERNAME=demo` — database user
- `DB_PASSWORD=secret` — database user password

**Redis:**
- `REDIS_HOST=redis` — Redis host (docker-compose service name)
- `REDIS_PORT=6379` — Redis port
- `REDIS_PASSWORD=null` — Redis password (null if no password)

**Payment providers:**
- `STRIPE_WEBHOOK_SECRET=whsec_test_secret` — secret key for Stripe webhooks
- `YOOKASSA_SECRET_KEY=test_secret` — secret key for YooKassa

For development, default values in `.env.example` are suitable for local Docker environment.

#### 2. Generate APP_KEY

```bash
docker compose exec app php artisan key:generate
```

#### 3. Start Docker services

```bash
docker compose up -d
```

#### 4. Install dependencies

```bash
docker compose exec app composer install
docker compose exec node npm install
```

#### 5. Run migrations

```bash
docker compose exec app php artisan migrate
```

#### 6. Load demo data

```bash
docker compose exec app php artisan db:seed
```

This command will create:
- Test user (user@demo.test / password)
- 50 demo products
- Payment methods (Fake, YooKassa, PayPal)

After completing these steps, the demo shop will be ready to use.

### For Production

#### 1. Clone and setup environment

```bash
git clone <repository-url>
cd my_project_folder
cp demo-shop/.env.example demo-shop/.env
```

#### .env file configuration for production

For production, you need to change the following parameters in `.env`:

**Required changes:**
- `APP_ENV=production` — production environment
- `APP_DEBUG=false` — disable debug mode
- `APP_URL=https://your-domain.com` — real application domain
- `APP_KEY=` — generate unique key (see below)

**Database:**
- `DB_HOST=your-db-host` — real database host (not postgres from docker-compose)
- `DB_PORT=5432` — database port
- `DB_DATABASE=your_db_name` — database name
- `DB_USERNAME=your_db_user` — database user
- `DB_PASSWORD=your_secure_password` — secure database user password

**Redis:**
- `REDIS_HOST=your-redis-host` — real Redis host
- `REDIS_PORT=6379` — Redis port
- `REDIS_PASSWORD=your_redis_password` — Redis password (required for production)

**Payment providers:**
- `STRIPE_WEBHOOK_SECRET=your_real_stripe_secret` — real Stripe secret key
- `YOOKASSA_SECRET_KEY=your_real_yookassa_secret` — real YooKassa secret key

#### 2. Generate APP_KEY

```bash
docker compose exec app php artisan key:generate
```

#### 3. Build Docker images with dependencies

```bash
docker compose -f docker-compose.yml build
```

#### 4. Start Docker services

```bash
docker compose up -d
```

#### 5. Run migrations

```bash
docker compose exec app php artisan migrate --force
```

**Important:** Do not run `db:seed` in production for security. Products and payment methods should be added via admin panel or separate migration commands.

## Development

Start services:
```bash
docker compose up -d
```

Run package tests:
```bash
docker compose exec app sh -c "cd packages/nerolory/webhook-router && vendor/bin/phpunit"
```

Run package static analysis:
```bash
docker compose exec app sh -c "cd packages/nerolory/webhook-router && vendor/bin/phpstan analyse"
```

## Application Access

After starting services, the application is available at:
- **Web interface:** http://localhost:8080
- **Vite dev server:** http://localhost:5173
- **Webhook mock:** http://localhost:8081

## Payment Providers

- **Fake**: Test provider with HMAC-SHA256 signature, ideal for development
- **YooKassa**: Russian payment gateway with Basic Auth and IP whitelist
- **PayPal**: Global payment provider with redirect confirmation

## Architecture

The project follows strict separation of concerns:
- Package provides acquiring abstraction (drivers, signature verification, payload parsing)
- Demo shop uses package via `AcquirerManager` facade for payment operations
- Domain layer isolated from framework-specific implementation details

---

Русская документация: [../../README.md](../../README.md)
