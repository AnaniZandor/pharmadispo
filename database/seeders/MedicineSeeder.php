<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            [
                'name'                  => 'Paracétamol 500mg',
                'generic_name'          => 'Paracétamol',
                'dci'                   => 'Paracétamol',
                'dosage'                => '500mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Sanofi',
                'requires_prescription' => false,
                'categories'            => ['Analgésiques', 'Anti-inflammatoires'],
            ],
            [
                'name'                  => 'Coartem',
                'generic_name'          => 'Artemether/Luméfantrine',
                'dci'                   => 'Artemether/Luméfantrine',
                'dosage'                => '20mg/120mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Novartis',
                'requires_prescription' => false,
                'categories'            => ['Antipaludéens'],
            ],
            [
                'name'                  => 'Amoxicilline 500mg',
                'generic_name'          => 'Amoxicilline',
                'dci'                   => 'Amoxicilline',
                'dosage'                => '500mg',
                'form'                  => 'capsule',
                'laboratory'            => 'GSK',
                'requires_prescription' => true,
                'categories'            => ['Antibiotiques'],
            ],
            [
                'name'                  => 'ORS Sachet',
                'generic_name'          => 'Sels de réhydratation orale',
                'dci'                   => 'Sels de réhydratation',
                'dosage'                => '20.5g',
                'form'                  => 'other',
                'laboratory'            => 'UNICEF',
                'requires_prescription' => false,
                'categories'            => ['Réhydratation', 'Antidiarrhéiques'],
            ],
            [
                'name'                  => 'Ibuprofène 400mg',
                'generic_name'          => 'Ibuprofène',
                'dci'                   => 'Ibuprofène',
                'dosage'                => '400mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Pfizer',
                'requires_prescription' => false,
                'categories'            => ['Analgésiques', 'Anti-inflammatoires'],
            ],
            [
                'name'                  => 'Quinine 300mg',
                'generic_name'          => 'Quinine',
                'dci'                   => 'Quinine',
                'dosage'                => '300mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Sanofi',
                'requires_prescription' => true,
                'categories'            => ['Antipaludéens'],
            ],
            [
                'name'                  => 'Métronidazole 500mg',
                'generic_name'          => 'Métronidazole',
                'dci'                   => 'Métronidazole',
                'dosage'                => '500mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Sanofi',
                'requires_prescription' => true,
                'categories'            => ['Antibiotiques', 'Antiparasitaires'],
            ],
            [
                'name'                  => 'Vitamine C 500mg',
                'generic_name'          => 'Acide ascorbique',
                'dci'                   => 'Acide ascorbique',
                'dosage'                => '500mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Bayer',
                'requires_prescription' => false,
                'categories'            => ['Vitamines'],
            ],
            [
                'name'                  => 'Fer + Acide folique',
                'generic_name'          => 'Sulfate ferreux + Acide folique',
                'dci'                   => 'Sulfate ferreux',
                'dosage'                => '200mg + 0.4mg',
                'form'                  => 'tablet',
                'laboratory'            => 'WHO',
                'requires_prescription' => false,
                'categories'            => ['Vitamines'],
            ],
            [
                'name'                  => 'Ciprofloxacine 500mg',
                'generic_name'          => 'Ciprofloxacine',
                'dci'                   => 'Ciprofloxacine',
                'dosage'                => '500mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Bayer',
                'requires_prescription' => true,
                'categories'            => ['Antibiotiques'],
            ],
            [
                'name'                  => 'Oméprazole 20mg',
                'generic_name'          => 'Oméprazole',
                'dci'                   => 'Oméprazole',
                'dosage'                => '20mg',
                'form'                  => 'capsule',
                'laboratory'            => 'AstraZeneca',
                'requires_prescription' => false,
                'categories'            => ['Gastro-entérologie'],
            ],
            [
                'name'                  => 'Loratadine 10mg',
                'generic_name'          => 'Loratadine',
                'dci'                   => 'Loratadine',
                'dosage'                => '10mg',
                'form'                  => 'tablet',
                'laboratory'            => 'Schering',
                'requires_prescription' => false,
                'categories'            => ['Antihistaminiques'],
            ],
            [
                'name'                  => 'Insuline Rapide',
                'generic_name'          => 'Insuline humaine',
                'dci'                   => 'Insuline humaine',
                'dosage'                => '100 UI/ml',
                'form'                  => 'injection',
                'laboratory'            => 'Novo Nordisk',
                'requires_prescription' => true,
                'categories'            => ['Antidiabétiques'],
            ],
            [
                'name'                  => 'Zinc 20mg',
                'generic_name'          => 'Sulfate de zinc',
                'dci'                   => 'Sulfate de zinc',
                'dosage'                => '20mg',
                'form'                  => 'tablet',
                'laboratory'            => 'UNICEF',
                'requires_prescription' => false,
                'categories'            => ['Vitamines', 'Antidiarrhéiques'],
            ],
            [
                'name'                  => 'Sirop Amoxicilline 250mg',
                'generic_name'          => 'Amoxicilline',
                'dci'                   => 'Amoxicilline',
                'dosage'                => '250mg/5ml',
                'form'                  => 'syrup',
                'laboratory'            => 'GSK',
                'requires_prescription' => true,
                'categories'            => ['Antibiotiques'],
            ],
        ];

        foreach ($medicines as $data) {
            $categories = $data['categories'];
            unset($data['categories']);

            $medicine = Medicine::firstOrCreate(
                ['dci' => $data['dci'], 'dosage' => $data['dosage']],
                array_merge($data, ['id' => Str::uuid()])
            );

            // Associer les catégories
            $categoryIds = MedicineCategory::whereIn('name', $categories)
                                           ->pluck('id')
                                           ->toArray();
            $medicine->categories()->sync($categoryIds);
        }

        $this->command->info('✅ ' . count($medicines) . ' médicaments créés avec leurs catégories.');
    }
}