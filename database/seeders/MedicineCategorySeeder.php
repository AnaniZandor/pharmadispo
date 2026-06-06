<?php

namespace Database\Seeders;

use App\Models\MedicineCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MedicineCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Antipaludéens',        'color' => '#E63946'],
            ['name' => 'Antibiotiques',         'color' => '#2A9D8F'],
            ['name' => 'Analgésiques',          'color' => '#E9C46A'],
            ['name' => 'Antiparasitaires',      'color' => '#F4A261'],
            ['name' => 'Vitamines',             'color' => '#52B788'],
            ['name' => 'Antidiabétiques',       'color' => '#4361EE'],
            ['name' => 'Antihistaminiques',     'color' => '#7209B7'],
            ['name' => 'Antidiarrhéiques',      'color' => '#3A86FF'],
            ['name' => 'Anti-inflammatoires',   'color' => '#FB5607'],
            ['name' => 'Réhydratation',         'color' => '#06D6A0'],
            ['name' => 'Antihypertenseurs',     'color' => '#8338EC'],
            ['name' => 'Antiviraux',            'color' => '#FF006E'],
            ['name' => 'Dermatologie',          'color' => '#FFBE0B'],
            ['name' => 'Ophtalmologie',         'color' => '#3A0CA3'],
            ['name' => 'Gastro-entérologie',    'color' => '#4CC9F0'],
        ];

        foreach ($categories as $category) {
            MedicineCategory::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name'  => $category['name'],
                    'color' => $category['color'],
                ]
            );
        }

        $this->command->info('✅ ' . count($categories) . ' catégories de médicaments créées.');
    }
}