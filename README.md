# webhook-router

Демонстрационный проект для пакета `nerolory/webhook-router` — framework-agnostic Composer-пакета для валидации и маршрутизации вебхуков с верификацией подписи, IP-белым списком и rate limiting.

Проект включает:

- `packages/nerolory/webhook-router` — переиспользуемый пакет webhook router
- `demo-shop` — Laravel 11 демо-магазин, демонстрирующий интеграцию пакета
- Docker-инфраструктура с PHP-FPM, Nginx, PostgreSQL, Redis, Node и webhook-mock

## Лицензионное соглашение

**Важно:** Данный проект является демонстрационным и предназначен исключительно для образовательных целей.

- **Запрещено:** Распространять этот проект как свой собственный код или использовать как основу для коммерческого продукта без согласования.
- **Разрешено:** Интегрировать компоненты проекта в свои собственные или сторонние проекты, включая платные услуги по внедрению. Вы можете предлагать услуги по интеграции и внедрению данного кода, но не можете продавать сам код или выдавать его за свой.

Если вы заинтересованы в услугах по внедрению или адаптации этого проекта под ваши требования, свяжитесь со мной для обсуждения условий.

## Возможности

### Пакет Webhook Router
- Поддержка нескольких провайдеров: Fake (HMAC-SHA256), YooKassa (Basic Auth + IP whitelist), PayPal (HMAC stub)
- Верификация подписи с контрактом void-return (исключения при ошибке)
- Сопоставление IP-диапазонов с использованием CIDR-нотации (IPv4/IPv6)
- Rate limiting с интерфейсом PSR Clock
- Слоистая архитектура: Drivers → Gateway → Webhook Processor
- 17 юнит и интеграционных тестов проходят успешно
- Соответствие PHPStan level 8

### Demo Shop
- Domain-driven design с типизированными объектами:
  - `OrderStatus` enum (pending, paid, canceled, failed)
  - `ProductSlug` value object
  - `CartItem`, `CheckoutResult` DTOs
- Сервисный слой с контрактами:
  - `CartService`, `PaymentService`, `CheckoutService`, `OrderPaymentService`
- Паттерн Repository с `OrderRepository`, `ProductRepository`, `PaymentMethodRepository`
- Обработчики вебхуков используют доменные сервисы
- Inertia.js + Vue 3 SPA фронтенд
- Селектор способа оплаты с опциями redirect/QR
- Единый конверт ошибок для AppException и ValidationException

## Структура

- `packages/nerolory/webhook-router` — переиспользуемый пакет webhook router
- `demo-shop` — Laravel приложение магазина
- `docker-compose.yml` — сервисы для разработки
- `docker-compose.test.yml` — тестовые сервисы
- `docker/webhook-mock` — локальный симулятор вебхуков

## Установка

### Для разработки (Development)

#### 1. Клонирование и настройка окружения

```bash
git clone <repository-url>
cd my_project_folder
cp demo-shop/.env.example demo-shop/.env
```

#### Настройка .env файла

После копирования `.env.example` в `.env`, отредактируйте следующие параметры при необходимости:

**Основные настройки:**
- `APP_NAME=DemoShop` — название приложения
- `APP_ENV=local` — окружение (local для разработки, production для продакшена)
- `APP_DEBUG=true` — режим отладки (true для разработки, false для продакшена)
- `APP_URL=http://localhost:8080` — URL приложения
- `APP_KEY=` — генерируется автоматически командой `php artisan key:generate`

**База данных:**
- `DB_CONNECTION=pgsql` — тип базы данных (PostgreSQL)
- `DB_HOST=postgres` — хост БД (имя сервиса в docker-compose)
- `DB_PORT=5432` — порт БД
- `DB_DATABASE=demo_shop` — имя базы данных
- `DB_USERNAME=demo` — пользователь БД
- `DB_PASSWORD=secret` — пароль пользователя БД

**Redis:**
- `REDIS_HOST=redis` — хост Redis (имя сервиса в docker-compose)
- `REDIS_PORT=6379` — порт Redis
- `REDIS_PASSWORD=null` — пароль Redis (null если без пароля)

**Платёжные провайдеры:**
- `STRIPE_WEBHOOK_SECRET=whsec_test_secret` — секретный ключ для Stripe вебхуков
- `YOOKASSA_SECRET_KEY=test_secret` — секретный ключ для YooKassa

Для разработки значения по умолчанию в `.env.example` подходят для локального Docker-окружения.

#### 2. Генерация APP_KEY

```bash
docker compose exec app php artisan key:generate
```

#### 3. Запуск Docker-сервисов

```bash
docker compose up -d
```

#### 4. Установка зависеностей

```bash
docker compose exec app composer install
docker compose exec node npm install
```

#### 5. Выполнение миграций

```bash
docker compose exec app php artisan migrate
```

#### 6. Загрузка демонстрационных данных

```bash
docker compose exec app php artisan db:seed
```

Эта команда создаст:
- Тестового пользователя (user@demo.test / password)
- 50 демонстрационных товаров
- Платёжные методы (Fake, YooKassa, PayPal)

После выполнения этих шагов демо-магазин будет готов к работе.

### Для продакшена (Production)

#### 1. Клонирование и настройка окружения

```bash
git clone <repository-url>
cd my_project_folder
cp demo-shop/.env.example demo-shop/.env
```

#### Настройка .env файла для production

Для production необходимо изменить следующие параметры в `.env`:

**Обязательные изменения:**
- `APP_ENV=production` — окружение production
- `APP_DEBUG=false` — отключить режим отладки
- `APP_URL=https://your-domain.com` — реальный домен приложения
- `APP_KEY=` — сгенерировать уникальный ключ (см. ниже)

**База данных:**
- `DB_HOST=your-db-host` — реальный хост БД (не postgres из docker-compose)
- `DB_PORT=5432` — порт БД
- `DB_DATABASE=your_db_name` — имя базы данных
- `DB_USERNAME=your_db_user` — пользователь БД
- `DB_PASSWORD=your_secure_password` — надёжный пароль пользователя БД

**Redis:**
- `REDIS_HOST=your-redis-host` — реальный хост Redis
- `REDIS_PORT=6379` — порт Redis
- `REDIS_PASSWORD=your_redis_password` — пароль Redis (обязательно для production)

**Платёжные провайдеры:**
- `STRIPE_WEBHOOK_SECRET=your_real_stripe_secret` — реальный секретный ключ Stripe
- `YOOKASSA_SECRET_KEY=your_real_yookassa_secret` — реальный секретный ключ YooKassa

#### 2. Генерация APP_KEY

```bash
docker compose exec app php artisan key:generate
```

#### 3. Сборка Docker-образов с зависимостями

```bash
docker compose -f docker-compose.yml build
```

#### 4. Запуск Docker-сервисов

```bash
docker compose up -d
```

#### 5. Выполнение миграций

```bash
docker compose exec app php artisan migrate --force
```

**Важно:** В production не выполняется `db:seed` для безопасности. Товары и платёжные методы должны быть добавлены через админ-панель или отдельные команды миграции.

## Разработка

Запуск сервисов:
```bash
docker compose up -d
```

Запуск тестов пакета:
```bash
docker compose exec app sh -c "cd packages/nerolory/webhook-router && vendor/bin/phpunit"
```

Запуск статического анализа пакета:
```bash
docker compose exec app sh -c "cd packages/nerolory/webhook-router && vendor/bin/phpstan analyse"
```

## Доступ к приложению

После запуска сервисов приложение доступно по адресу:
- **Веб-интерфейс:** http://localhost:8080
- **Vite dev server:** http://localhost:5173
- **Webhook mock:** http://localhost:8081

## Платёжные провайдеры

- **Fake:** Тестовый провайдер с HMAC-SHA256 подписью, идеален для разработки
- **YooKassa:** Российский платёжный шлюз с Basic Auth и IP whitelist
- **PayPal:** Глобальный платёжный провайдер с redirect подтверждением

## Архитектура

Проект следует строгому разделению ответственности:
- Пакет предоставляет абстракцию эквайринга (драйверы, верификация подписи, парсинг payload)
- Demo shop использует пакет через фасад `AcquirerManager` для платёжных операций
- Доменный слой изолирован от деталей реализации фреймворка

---

English documentation: [docs/en/README.md](docs/en/README.md)
