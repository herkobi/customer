<?php

declare(strict_types=1);

namespace Herkobi\Customer\Database\Factories;

use App\Enums\Status;
use Herkobi\Customer\Enums\CustomerType;
use Herkobi\Customer\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    // Paket içinde model otomatik tahmin edilemez; açıkça bağlanır.
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'type' => CustomerType::Individual,
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'status' => Status::Active,
        ];
    }

    public function corporate(): static
    {
        return $this->state(fn () => [
            'name' => fake()->company(),
            'type' => CustomerType::Corporate,
        ]);
    }
}
