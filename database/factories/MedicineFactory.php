<?php

namespace Database\Factories;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MedicineFactory extends Factory
{
    protected $model = Medicine::class;

    private array $medicines = [
        ['name' => 'Paracétamol 500mg',     'dci' => 'Paracétamol',      'form' => 'tablet',    'lab' => 'Sanofi'],
        ['name' => 'Amoxicilline 250mg',     'dci' => 'Amoxicilline',     'form' => 'capsule',   'lab' => 'GSK'],
        ['name' => 'Artemether 20mg',        'dci' => 'Artemether',       'form' => 'tablet',    'lab' => 'Novartis'],
        ['name' => 'Coartem',               'dci' => 'Artemether/Luméf', 'form' => 'tablet',    'lab' => 'Novartis'],
        ['name' => 'ORS Sachet',            'dci' => 'Sels de réhydrat', 'form' => 'other',     'lab' => 'UNICEF'],
        ['name' => 'Ibuprofène 400mg',      'dci' => 'Ibuprofène',       'form' => 'tablet',    'lab' => 'Pfizer'],
        ['name' => 'Métronidazole 250mg',   'dci' => 'Métronidazole',    'form' => 'tablet',    'lab' => 'Sanofi'],
        ['name' => 'Cotrimoxazole 480mg',   'dci' => 'Cotrimoxazole',    'form' => 'tablet',    'lab' => 'GSK'],
        ['name' => 'Vitamine C 500mg',      'dci' => 'Acide ascorbique', 'form' => 'tablet',    'lab' => 'Bayer'],
        ['name' => 'Fer + Acide folique',   'dci' => 'Sulfate ferreux',  'form' => 'tablet',    'lab' => 'WHO'],
        ['name' => 'Sirop Amoxicilline',    'dci' => 'Amoxicilline',     'form' => 'syrup',     'lab' => 'GSK'],
        ['name' => 'Sirop Paracétamol',     'dci' => 'Paracétamol',      'form' => 'syrup',     'lab' => 'Sanofi'],
        ['name' => 'Ciprofloxacine 500mg',  'dci' => 'Ciprofloxacine',   'form' => 'tablet',    'lab' => 'Bayer'],
        ['name' => 'Doxycycline 100mg',     'dci' => 'Doxycycline',      'form' => 'capsule',   'lab' => 'Pfizer'],
        ['name' => 'Mébendazole 500mg',     'dci' => 'Mébendazole',      'form' => 'tablet',    'lab' => 'Janssen'],
        ['name' => 'Oméprazole 20mg',       'dci' => 'Oméprazole',       'form' => 'capsule',   'lab' => 'AstraZeneca'],
        ['name' => 'Loratadine 10mg',       'dci' => 'Loratadine',       'form' => 'tablet',    'lab' => 'Schering'],
        ['name' => 'Insuline Rapide',       'dci' => 'Insuline humaine', 'form' => 'injection', 'lab' => 'Novo Nordisk'],
        ['name' => 'Quinine 300mg',         'dci' => 'Quinine',          'form' => 'tablet',    'lab' => 'Sanofi'],
        ['name' => 'Zinc 20mg',             'dci' => 'Sulfate de zinc',  'form' => 'tablet',    'lab' => 'UNICEF'],
    ];

    public function definition(): array
    {
        $medicine = fake()->randomElement($this->medicines);

        return [
            'id'                    => Str::uuid(),
            'name'                  => $medicine['name'],
            'generic_name'          => $medicine['dci'],
            'dci'                   => $medicine['dci'],
            'dosage'                => fake()->randomElement(['100mg', '250mg', '500mg', '1g']),
            'form'                  => $medicine['form'],
            'laboratory'            => $medicine['lab'],
            'barcode'               => fake()->unique()->ean13(),
            'description'           => fake()->sentence(),
            'requires_prescription' => fake()->boolean(30),
        ];
    }

    public function prescription(): static
    {
        return $this->state(fn() => [
            'requires_prescription' => true,
        ]);
    }

    public function otc(): static
    {
        return $this->state(fn() => [
            'requires_prescription' => false,
        ]);
    }
}