<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer l'administrateur principal
        User::firstOrCreate(
            ['email' => 'admin@pharmadispo.tg'],
            [
                'id'                => Str::uuid(),
                'name'              => 'Administrateur PharmaDispo',
                'password'          => Hash::make('Admin@2024'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Créer un compte de test pharmacien
        User::firstOrCreate(
            ['email' => 'pharmacien@pharmadispo.tg'],
            [
                'id'                => Str::uuid(),
                'name'              => 'Pharmacien Test',
                'password'          => Hash::make('Pharma@2024'),
                'role'              => 'pharmacist',
                'email_verified_at' => now(),
            ]
        );

        // Créer un compte utilisateur de test
        User::firstOrCreate(
            ['email' => 'user@pharmadispo.tg'],
            [
                'id'                => Str::uuid(),
                'name'              => 'Utilisateur Test',
                'password'          => Hash::make('User@2024'),
                'role'              => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Créer 10 pharmaciens supplémentaires
        User::factory()
            ->count(10)
            ->pharmacist()
            ->create();

        $this->command->info('✅ Comptes utilisateurs créés :');
        $this->command->info('   Admin     → admin@pharmadispo.tg / Admin@2024');
        $this->command->info('   Pharmacien → pharmacien@pharmadispo.tg / Pharma@2024');
        $this->command->info('   Utilisateur → user@pharmadispo.tg / User@2024');
        $this->command->info('   + 10 pharmaciens générés automatiquement');
    }
}