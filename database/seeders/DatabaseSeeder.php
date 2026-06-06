<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Démarrage du peuplement de la base PharmaDispo...');
        $this->command->newLine();

        $this->call([
            MedicineCategorySeeder::class,
            MedicineSeeder::class,
            UserSeeder::class,
            PharmacySeeder::class,
            DutyZoneSeeder::class,
            PharmacyStockSeeder::class,
            OnDutyScheduleSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('✅ Base de données PharmaDispo peuplée avec succès !');
        $this->command->newLine();
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe'],
            [
                ['Admin',       'admin@pharmadispo.tg',      'Admin@2024'],
                ['Pharmacien',  'pharmacien@pharmadispo.tg', 'Pharma@2024'],
                ['Utilisateur', 'user@pharmadispo.tg',       'User@2024'],
            ]
        );
    }
}