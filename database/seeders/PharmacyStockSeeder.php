<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\PharmacyStock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PharmacyStockSeeder extends Seeder
{
    public function run(): void
    {
        $pharmacies = Pharmacy::all();
        $medicines  = Medicine::all();

        if ($pharmacies->isEmpty() || $medicines->isEmpty()) {
            $this->command->error('❌ Aucune pharmacie ou médicament trouvé. Lance PharmacySeeder et MedicineSeeder d\'abord.');
            return;
        }

        $prices = [250, 500, 750, 1000, 1500, 2000, 2500, 3000, 5000];
        $count  = 0;

        foreach ($pharmacies as $pharmacy) {
            // Chaque pharmacie a entre 5 et 12 médicaments en stock
            $selectedMedicines = $medicines->random(min(rand(5, 12), $medicines->count()));

            foreach ($selectedMedicines as $medicine) {
                $quantity = rand(0, 80);

                PharmacyStock::firstOrCreate(
                    [
                        'pharmacy_id' => $pharmacy->id,
                        'medicine_id' => $medicine->id,
                    ],
                    [
                        'id'           => Str::uuid(),
                        'quantity'     => $quantity,
                        'unit_price'   => fake()->randomElement($prices),
                        'expiry_date'  => fake()->dateTimeBetween('+3 months', '+3 years'),
                        'is_available' => $quantity > 0,
                        'last_updated' => now(),
                    ]
                );

                $count++;
            }
        }

        $this->command->info('✅ ' . $count . ' entrées de stock créées pour ' . $pharmacies->count() . ' pharmacies.');
    }
}