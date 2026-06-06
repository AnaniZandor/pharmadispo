<?php

namespace Database\Factories;

use App\Models\MedicineCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MedicineCategoryFactory extends Factory
{
    protected $model = MedicineCategory::class;

    private array $categories = [
        ['name' => 'Antipaludéens',      'color' => '#E63946'],
        ['name' => 'Antibiotiques',       'color' => '#2A9D8F'],
        ['name' => 'Analgésiques',        'color' => '#E9C46A'],
        ['name' => 'Antiparasitaires',    'color' => '#F4A261'],
        ['name' => 'Vitamines',           'color' => '#52B788'],
        ['name' => 'Antidiabétiques',     'color' => '#4361EE'],
        ['name' => 'Antihistaminiques',   'color' => '#7209B7'],
        ['name' => 'Antidiarrhéiques',    'color' => '#3A86FF'],
        ['name' => 'Anti-inflammatoires', 'color' => '#FB5607'],
        ['name' => 'Réhydratation',       'color' => '#06D6A0'],
    ];

    public function definition(): array
    {
        $category = fake()->randomElement($this->categories);

        return [
            'id'    => Str::uuid(),
            'name'  => $category['name'],
            'slug'  => Str::slug($category['name']),
            'color' => $category['color'],
        ];
    }
}