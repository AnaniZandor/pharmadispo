<?php

namespace Database\Factories;

use App\Models\DutyZone;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DutyZoneFactory extends Factory
{
    protected $model = DutyZone::class;

    private array $zones = [
    [
        'name' => '1er Arrondissement — Littoral Central',
        'city' => 'Lomé',
        // Abobokomé, Adawlato, Quartier Administratif, Fréau-Jardin...
    ],
    [
        'name' => '2e Arrondissement — Nord-Est',
        'city' => 'Lomé',
        // Hédzranawoé, Tokoin, Lomé-2, Kagnikopé...
    ],
    [
        'name' => '3e Arrondissement — Littoral Est',
        'city' => 'Lomé',
        // Bè, Ablogamé, Akodésséwa, Doulassamé, Zone Portuaire...
    ],
    [
        'name' => '4e Arrondissement — Littoral Ouest',
        'city' => 'Lomé',
        // Hanoukopé, Kodjoviakopé, Nyékonakpoé...
    ],
    [
        'name' => '5e Arrondissement — Nord-Ouest',
        'city' => 'Lomé',
        // Aflao-Gakli, Cassablanca, Tokoin-Hôpital, Université du Bénin...
    ],
];

    public function definition(): array
    {
        $zone = fake()->randomElement($this->zones);

        return [
            'id'         => Str::uuid(),
            'name'       => $zone['name'],
            'city'       => $zone['city'],
            'boundaries' => null,
        ];
    }
}