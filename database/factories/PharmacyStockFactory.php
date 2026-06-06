<?php

namespace Database\Factories;

use App\Models\PharmacyStock;
use App\Models\Pharmacy;
use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PharmacyStockFactory extends Factory
{
    protected $model = PharmacyStock::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(0, 100);

        return [
            'id'           => Str::uuid(),
            'pharmacy_id'  => Pharmacy::factory(),
            'medicine_id'  => Medicine::factory(),
            'quantity'     => $quantity,
            'unit_price'   => fake()->randomElement([
                250, 500, 750, 1000, 1500, 2000, 2500, 3000, 5000
            ]),
            'expiry_date'  => fake()->dateTimeBetween('+1 month', '+3 years'),
            'is_available' => $quantity > 0,
            'last_updated' => now(),
        ];
    }

    public function available(): static
    {
        return $this->state(fn() => [
            'quantity'     => fake()->numberBetween(10, 100),
            'is_available' => true,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn() => [
            'quantity'     => 0,
            'is_available' => false,
        ]);
    }

    public function lowStock(): static
    {
        return $this->state(fn() => [
            'quantity'     => fake()->numberBetween(1, 5),
            'is_available' => true,
        ]);
    }
}