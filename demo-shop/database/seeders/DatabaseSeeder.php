<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'user@demo.test'],
            ['name' => 'Demo User', 'password' => 'password'],
        );

        if (Product::count() === 0) {
            Product::factory()->count(50)->create();
        }

        // Обновляем stripe на fake, чтобы не нарушать foreign key constraints
        PaymentMethod::where('provider', 'stripe')->update([
            'provider' => 'fake',
            'label' => 'Fake (Test)',
            'is_active' => true,
            'config' => '{}',
        ]);

        $methods = [
            ['provider' => 'fake',     'label' => 'Fake (Test)', 'is_active' => true, 'config' => '{}'],
            ['provider' => 'yookassa', 'label' => 'ЮKassa', 'is_active' => true, 'config' => '{}'],
            ['provider' => 'paypal',   'label' => 'PayPal', 'is_active' => true, 'config' => '{}'],
        ];

        foreach ($methods as $data) {
            PaymentMethod::firstOrCreate(['provider' => $data['provider']], $data);
        }
    }
}
