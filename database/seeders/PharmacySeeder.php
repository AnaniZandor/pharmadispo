<?php

namespace Database\Seeders;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        $pharmacies = [
            [
                'name'      => 'Pharmacie Le Bon Samaritain BJV',
                'phone'     => '+22822214530',
                'address'   => 'Non loin de l\'hôpital de Bè, Bè Pa de Souza',
                'district'  => 'Bè',
                'latitude'  => 6.1319,
                'longitude' => 1.2228,
            ],
            [
                'name'      => 'Pharmacie Agoè-Nyivé',
                'phone'     => '+22822258338',
                'address'   => 'Route Nationale N°1, à côté de l\'Église catholique Marie-Théotokos',
                'district'  => 'Agoènyivé',
                'latitude'  => 6.2100,
                'longitude' => 1.1700,
            ],
            [
                'name'      => 'Pharmacie La Grâce',
                'phone'     => '+22822259165',
                'address'   => 'Route Nationale N°1, en face du terrain de sport Agoé Nyivé',
                'district'  => 'Agoènyivé',
                'latitude'  => 6.2120,
                'longitude' => 1.1720,
            ],
            [
                'name'      => 'Pharmacie des Oliviers',
                'phone'     => '+22822717037',
                'address'   => '266, Bd. Félix H.Boigny, à côté de l\'agence Moov',
                'district'  => 'Akodésséwa',
                'latitude'  => 6.1350,
                'longitude' => 1.2450,
            ],
            [
                'name'      => 'Pharmacie Fidelia',
                'phone'     => '+22896097338',
                'address'   => 'Rue des passages des boeufs, à côté IFGI',
                'district'  => 'Akodésséwa',
                'latitude'  => 6.1360,
                'longitude' => 1.2440,
            ],
            [
                'name'      => 'Pharmacie du 3e Arrondissement',
                'phone'     => '+22822215227',
                'address'   => '219, Boulevard du 13 janvier à côté de l\'immeuble Fiata, Golfe 4',
                'district'  => 'Bè',
                'latitude'  => 6.1330,
                'longitude' => 1.2250,
            ],
            [
                'name'      => 'Pharmacie Maëlys',
                'phone'     => '+22822276019',
                'address'   => '1620, Bd. Malfakassa, non loin du Lycée St Michel, en face de NETADI',
                'district'  => 'Bè Kpota',
                'latitude'  => 6.1340,
                'longitude' => 1.2260,
            ],
            [
                'name'      => 'Pharmacie 2000',
                'phone'     => '+22822708587',
                'address'   => 'Bd Malfakassa non loin de station Total du Marché',
                'district'  => 'Bè Kpota',
                'latitude'  => 6.1345,
                'longitude' => 1.2270,
            ],
            [
                'name'      => 'Pharmacie La Ruche',
                'phone'     => '+22891541616',
                'address'   => 'Non loin de l\'école les savoirs, Attiégou',
                'district'  => 'Tokoin',
                'latitude'  => 6.1445,
                'longitude' => 1.2100,
            ],
            [
                'name'      => 'Pharmacie des Orchidées',
                'phone'     => '+22893431049',
                'address'   => 'Près du carrefour Léo 2000, Agoè Téléssou',
                'district'  => 'Agoè',
                'latitude'  => 6.2050,
                'longitude' => 1.1680,
            ],
            [
                'name'      => 'Pharmacie Bien Être',
                'phone'     => '+22892397492',
                'address'   => 'Hédzranawoé',
                'district'  => 'Hédzranawoé',
                'latitude'  => 6.1850,
                'longitude' => 1.1580,
            ],
            [
                'name'      => 'Pharmacie À Dieu la Gloire',
                'phone'     => '+22893263600',
                'address'   => '200m du marché de Légbassito, sur le grand contournement',
                'district'  => 'Légbassito',
                'latitude'  => 6.2300,
                'longitude' => 1.1600,
            ],
            [
                'name'      => 'Pharmacie Maïna',
                'phone'     => '+22870436534',
                'address'   => 'Non loin de l\'hôpital source de vie, à 500m du carrefour Y, Avédji',
                'district'  => 'Avédji',
                'latitude'  => 6.1900,
                'longitude' => 1.1750,
            ],
            [
                'name'      => 'Pharmacie Nation',
                'phone'     => '+22896800947',
                'address'   => 'Face ancien Marché Totsi',
                'district'  => 'Totsi',
                'latitude'  => 6.1650,
                'longitude' => 1.1720,
            ],
            [
                'name'      => 'Pharmacie Gbossimé',
                'phone'     => '+22896801003',
                'address'   => 'Derrière la Foire Togo 2000, Gbossimé',
                'district'  => 'Gbossimé',
                'latitude'  => 6.1750,
                'longitude' => 1.2000,
            ],
        ];

        $pharmacists = User::where('role', 'pharmacist')->get();
        $index = 0;

        foreach ($pharmacies as $data) {
            $user = $pharmacists[$index % count($pharmacists)];
            $slug = Str::slug($data['name']);

            Pharmacy::firstOrCreate(
                ['slug' => $slug],
                [
                    'id'          => Str::uuid(),
                    'user_id'     => $user->id,
                    'name'        => $data['name'],
                    'slug'        => $slug,
                    'phone'       => $data['phone'],
                    'address'     => $data['address'],
                    'latitude'    => $data['latitude'],
                    'longitude'   => $data['longitude'],
                    'city'        => 'Lomé',
                    'district'    => $data['district'],
                    'is_active'   => true,
                    'is_verified' => true,
                ]
            );

            $index++;
        }

        $this->command->info('✅ ' . count($pharmacies) . ' vraies pharmacies de Lomé créées.');
    }
}