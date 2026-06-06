<?php

namespace Database\Seeders;

use App\Models\OnDutySchedule;
use App\Models\Pharmacy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OnDutyScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $pharmacies = Pharmacy::where('is_verified', true)->get();

        if ($pharmacies->isEmpty()) {
            $this->command->error('❌ Aucune pharmacie vérifiée trouvée.');
            return;
        }

        $count = 0;

        // Générer les gardes pour les 14 prochains jours
        for ($day = 0; $day < 14; $day++) {
            $date = Carbon::today()->addDays($day);

            // 3 pharmacies de garde par jour
            $onDutyPharmacies = $pharmacies->random(min(3, $pharmacies->count()));

            foreach ($onDutyPharmacies as $pharmacy) {
                $is24h = rand(0, 4) === 0; // 20% de chance d'être 24h

                OnDutySchedule::firstOrCreate(
                    [
                        'pharmacy_id' => $pharmacy->id,
                        'duty_date'   => $date->toDateString(),
                    ],
                    [
                        'id'           => Str::uuid(),
                        'open_time'    => $is24h ? null : '08:00',
                        'close_time'   => $is24h ? null : fake()->randomElement([
                            '22:00', '23:00', '00:00'
                        ]),
                        'is_24h'       => $is24h,
                        'is_confirmed' => $day <= 7, // Les 7 premiers jours sont confirmés
                    ]
                );

                $count++;
            }
        }

        $this->command->info('✅ ' . $count . ' gardes planifiées sur 14 jours.');
    }
}