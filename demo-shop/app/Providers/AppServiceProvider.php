<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Repositories\OrderRepositoryContract;
use App\Contracts\Repositories\PaymentMethodRepositoryContract;
use App\Contracts\Repositories\ProductRepositoryContract;
use App\Contracts\Services\CartServiceContract;
use App\Contracts\Services\CheckoutServiceContract;
use App\Contracts\Services\OrderPaymentServiceContract;
use App\Contracts\Services\OrderServiceContract;
use App\Contracts\Services\PaymentServiceContract;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentMethodRepository;
use App\Repositories\ProductRepository;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\Logging\LoggingService;
use App\Services\Order\OrderPaymentService;
use App\Services\Order\OrderService;
use App\Services\PaymentService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LoggingService::class);
        $this->app->singleton(ProductRepositoryContract::class, ProductRepository::class);
        $this->app->singleton(OrderRepositoryContract::class, OrderRepository::class);
        $this->app->singleton(PaymentMethodRepositoryContract::class, PaymentMethodRepository::class);
        $this->app->singleton(CartServiceContract::class, CartService::class);
        $this->app->singleton(PaymentServiceContract::class, PaymentService::class);
        $this->app->singleton(CheckoutServiceContract::class, CheckoutService::class);
        $this->app->singleton(OrderPaymentServiceContract::class, OrderPaymentService::class);
        $this->app->singleton(OrderServiceContract::class, OrderService::class);
    }

    public function boot(): void
    {
        $this->app->register(\Laravel\Tinker\TinkerServiceProvider::class);
    }
}
