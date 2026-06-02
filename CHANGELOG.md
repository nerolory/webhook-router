# Changelog

All notable changes to webhook-router will be documented in this file.

## [1.0.0] - 2026-06-02

### Added - Webhook Router Package
- Created framework-agnostic Composer package for webhook validation and routing
- Implemented signature verification with void-return contract
- Added IP whitelist support with CIDR notation (IPv4/IPv6)
- Implemented rate limiting with PSR Clock interface
- Created layered architecture: Drivers → Gateway → Webhook Processor
- Added support for multiple payment providers:
  - Fake (HMAC-SHA256) for testing
  - YooKassa (Basic Auth + IP whitelist)
  - PayPal (HMAC stub)
- Implemented 17 unit and integration tests
- Achieved PHPStan level 8 compliance
- Created value objects: IpAddress, IpRange, Signature, WebhookEventId
- Implemented middleware pipeline: IP whitelist, logging, rate limiting, signature validation
- Added webhook processor with event dispatching

### Added - Demo Shop Application
- Created Laravel 11 application with domain-driven design
- Implemented typed domain objects:
  - OrderStatus enum (pending, paid, canceled, failed)
  - ProductSlug value object
  - CartItem, CheckoutResult DTOs
- Created service layer with contracts:
  - CartServiceContract
  - CheckoutServiceContract
  - OrderPaymentServiceContract
- Implemented repository pattern:
  - OrderRepositoryContract
  - ProductRepositoryContract
  - PaymentMethodRepositoryContract
- Created composables for Vue 3:
  - usePrice.js for price formatting
  - useDate.js for date formatting
  - useOrderStatus.js for order status handling
- Implemented Inertia.js + Vue 3 SPA frontend
- Created payment method selector with redirect/QR confirmation options
- Added unified error envelope for AppException and ValidationException
- Implemented webhook handlers using domain services
- Created OrderStatusChannel for real-time order updates
- Added BroadcastAuthCommand for broadcasting authentication

### Added - Frontend Components
- Created ProductCard component with SVG placeholder images
- Implemented ProductImage component with dynamic background colors
- Created CartWidget component for cart display
- Implemented CartItem component for cart items
- Created OrderCard component for order display
- Added UI components: Button, FormGroup, RadioItem
- Implemented PaymentMethodSelector component
- Created CardForm component for payment card input
- Added pages: Catalog, Cart, Checkout, Orders, Auth (Login/Register)

### Added - Styling and Layout
- Implemented AppLayout with header, content area, and footer
- Added gradient background to page shell
- Styled header with dark blue color (#1e293b)
- Created translucent white content background with rounded corners
- Added footer with copyright and email (a.borisov.dojo@gmail.com)
- Implemented responsive CSS Grid for product catalog
- Applied BEM naming convention for SCSS
- Used scoped SCSS with CSS variables
- Removed all inline styles, replaced with CSS variables

### Fixed - Frontend Issues
- Fixed import path errors for api.js and composables
- Added missing formatPrice imports in components
- Fixed catalog layout to display products in responsive grid instead of single column
- Added gap between total price and checkout button in cart
- Fixed layout content width for proper margin: auto behavior
- Replaced inline background color style with CSS variable in ProductImage

### Added - Docker Infrastructure
- Created docker-compose.yml with PHP-FPM, Nginx, PostgreSQL, Redis, Node services
- Created docker-compose.test.yml for test services
- Implemented webhook-mock service for local webhook simulation
- Created PHP-FPM Dockerfile with multi-stage build
- Configured Nginx Dockerfile for Laravel application
- Added PHP extensions: pdo_pgsql, pgsql, zip, intl, opcache, pcntl, bcmath, redis
- Configured PHP-FPM with custom php.ini and www.conf

### Added - Documentation
- Created comprehensive README.md with:
  - Project description emphasizing package demonstration
  - License agreement
  - Features list for both package and demo shop
  - Installation instructions for development
  - Installation instructions for production
  - Detailed .env configuration guide
  - Development commands
  - Application access information
  - Payment providers description
  - Architecture overview
- Created English documentation in docs/en/README.md
- Added .gitignore for Node, Laravel, IDE, OS, Docker, and build files

### Added - Development Tools
- Created Makefile for common development tasks
- Added clear-cache.bat and clear-cache.sh scripts
- Implemented DatabaseSeeder with:
  - Test user creation (user@demo.test / password)
  - 50 demo products generation
  - Payment methods setup (Fake, YooKassa, PayPal)

### Changed - Code Quality
- Migrated all Vue components to Composition API with `<script setup>`
- Ensured all components use scoped SCSS
- Applied BEM naming convention consistently
- Removed all inline styles from templates
- Added JSDoc comments for component props and functions
- Ensured type safety with PHPStan level 8
- Implemented comprehensive test coverage

### Security
- Disabled db:seed in production installation instructions
- Added --force flag for production migrations
- Emphasized secure password configuration in production
- Added Redis password requirement for production

### Performance
- Implemented rate limiting for webhook endpoints
- Added caching layer with Redis
- Optimized frontend with Vite dev server
- Used CSS Grid for responsive layout performance

---

## Development Timeline

### Phase 1: Package Development
- Designed webhook router architecture
- Implemented core value objects and interfaces
- Created driver system for multiple payment providers
- Added signature verification and IP whitelist
- Implemented rate limiting middleware
- Wrote comprehensive tests

### Phase 2: Demo Shop Backend
- Set up Laravel 11 application structure
- Implemented domain-driven design patterns
- Created service layer with contracts
- Implemented repository pattern
- Added webhook handlers
- Created database seeders

### Phase 3: Frontend Development
- Set up Inertia.js + Vue 3
- Created layout components
- Implemented page components
- Added UI components library
- Created composables for reusable logic
- Implemented responsive design

### Phase 4: Styling and UX
- Applied modern design principles
- Implemented gradient backgrounds
- Added footer with contact information
- Fixed layout issues
- Removed inline styles
- Applied BEM naming convention

### Phase 5: Docker and Infrastructure
- Created Docker configuration
- Implemented multi-stage builds
- Added webhook mock service
- Configured PHP and Nginx
- Set up development environment

### Phase 6: Documentation and Polish
- Created comprehensive README files
- Added installation instructions
- Documented .env configuration
- Created .gitignore
- Added development tools
- Finalized code quality checks
