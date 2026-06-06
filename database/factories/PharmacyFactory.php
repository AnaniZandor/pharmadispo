<?php

namespace Database\Factories;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PharmacyFactory extends Factory
{
    protected $model = Pharmacy::class;

    // Coordonnées GPS réelles de quartiers de Lomé
   private array $lomeDistricts = [
    ['name' => 'Bè',              'lat' => 6.1319,  'lng' => 1.2228],
    ['name' => 'Adidogomé',       'lat' => 6.1726,  'lng' => 1.1654],
    ['name' => 'Hédzranawoé',     'lat' => 6.1850,  'lng' => 1.1580],
    ['name' => 'Tokoin',          'lat' => 6.1445,  'lng' => 1.2100],
    ['name' => 'Agoè',            'lat' => 6.2100,  'lng' => 1.1700],
    ['name' => 'Nyékonakpoè',     'lat' => 6.1380,  'lng' => 1.1950],
    ['name' => 'Kodjoviakopé',    'lat' => 6.1275,  'lng' => 1.2100],
    ['name' => 'Baguida',         'lat' => 6.1050,  'lng' => 1.2800],
    ['name' => 'Aflao-Gakli',     'lat' => 6.1100,  'lng' => 1.1950],
    ['name' => 'Légbassito',      'lat' => 6.2300,  'lng' => 1.1600],
    ['name' => 'Ablogamé',        'lat' => 6.1600,  'lng' => 1.2050],
    ['name' => 'Cassablanca',     'lat' => 6.1500,  'lng' => 1.1800],
    ['name' => 'Doulassamé',      'lat' => 6.1650,  'lng' => 1.1750],
    ['name' => 'Sagbado',         'lat' => 6.1900,  'lng' => 1.1850],
    ['name' => 'Agoè-Nyivé',     'lat' => 6.2200,  'lng' => 1.1750],
    ['name' => 'Zanguéra',        'lat' => 6.2050,  'lng' => 1.1900],
    ['name' => 'Nukafu',          'lat' => 6.1750,  'lng' => 1.2150],
    ['name' => 'Wuiti',           'lat' => 6.1550,  'lng' => 1.1700],
    ['name' => 'Porto-Seguro',    'lat' => 6.1200,  'lng' => 1.2350],
    ['name' => 'Hanoukopé',       'lat' => 6.1350,  'lng' => 1.2000],
];

    public function definition(): array
    {
        $district = fake()->randomElement($this->lomeDistricts);
        $name     = 'Pharmacie ' . fake()->lastName();

        return [
            'id'          => Str::uuid(),
            'user_id'     => User::factory()->pharmacist(),
            'name'        => $name,
            'slug'        => Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 999),
            'phone'       => '+228' . fake()->numerify('9#######'),
            'email'       => fake()->unique()->safeEmail(),
            'address'     => fake()->streetAddress() . ', ' . $district['name'],
            'latitude'    => $district['lat'] + fake()->randomFloat(4, -0.01, 0.01),
            'longitude'   => $district['lng'] + fake()->randomFloat(4, -0.01, 0.01),
            'city'        => 'Lomé',
            'district'    => $district['name'],
            'is_active'   => true,
            'is_verified' => fake()->boolean(80),
            'logo_path'   => null,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn() => [
            'is_verified' => true,
            'is_active'   => true,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn() => [
            'is_verified' => false,
        ]);
    }
}