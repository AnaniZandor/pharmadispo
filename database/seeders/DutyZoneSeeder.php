<?php

namespace Database\Seeders;

use App\Models\DutyZone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DutyZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            [
                'name' => '1er Arrondissement — Littoral Central',
                'city' => 'Lomé',
                'description' => 'Abobokomé, Adawlato, Quartier Administratif, Fréau-Jardin, Kokétimé',
            ],
            [
                'name' => '2e Arrondissement — Nord-Est',
                'city' => 'Lomé',
                'description' => 'Hédzranawoé, Tokoin, Lomé-2, Kagnikopé, Tokoin-Aéroport, Tokoin-Forever',
            ],
            [
                'name' => '3e Arrondissement — Littoral Est',
                'city' => 'Lomé',
                'description' => 'Bè, Ablogamé, Akodésséwa, Doulassamé, Zone Portuaire, Amoutivé',
            ],
            [
                'name' => '4e Arrondissement — Littoral Ouest',
                'city' => 'Lomé',
                'description' => 'Hanoukopé, Kodjoviakopé, Nyékonakpoé, Octaviano-Nétimé',
            ],
            [
                'name' => '5e Arrondissement — Nord-Ouest',
                'city' => 'Lomé',
                'description' => 'Aflao-Gakli, Cassablanca, Tokoin-Hôpital, Université du Bénin, Totsi, Avénou',
            ],
        ];

        foreach ($zones as $data) {
            DutyZone::firstOrCreate(
                ['name' => $data['name']],
                [
                    'id'         => Str::uuid(),
                    'name'       => $data['name'],
                    'city'       => $data['city'],
                    'boundaries' => null,
                ]
            );
        }

        $this->command->info('✅ ' . count($zones) . ' zones de garde créées (5 arrondissements de Lomé).');
    }
}