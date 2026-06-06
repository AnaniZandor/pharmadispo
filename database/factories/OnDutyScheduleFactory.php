<?php

namespace Database\Factories;

use App\Models\OnDutySchedule;
use App\Models\Pharmacy;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OnDutyScheduleFactory extends Factory
{
    protected $model = OnDutySchedule::class;

    public function definition(): array
    {
        $is24h = fake()->boolean(20);

        return [
            'id'           => Str::uuid(),
            'pharmacy_id'  => Pharmacy::factory(),
            'duty_date'    => fake()->dateTimeBetween('today', '+30 days'),
            'open_time'    => $is24h ? null : '08:00',
            'close_time'   => $is24h ? null : fake()->randomElement([
                '22:00', '23:00', '00:00'
            ]),
            'is_24h'       => $is24h,
            'is_confirmed' => fake()->boolean(70),
        ];
    }

    public function today(): static
    {
        return $this->state(fn() => [
            'duty_date'    => today(),
            'is_confirmed' => true,
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(fn() => [
            'is_confirmed' => true,
        ]);
    }

    public function fullDay(): static
    {
        return $this->state(fn() => [
            'is_24h'      => true,
            'open_time'   => null,
            'close_time'  => null,
            'is_confirmed' => true,
        ]);
    }
}