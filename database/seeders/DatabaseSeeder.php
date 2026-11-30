<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles del sistema
        foreach (['admin', 'professional', 'patient'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // 2. Administrador General
        $admin = \App\Models\User::updateOrCreate(
            ['email' => 'admin@mentesana.bo'],
            [
                'name'              => 'Admin MenteSana',
                'password'          => Hash::make('admin_secret_2024'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // 3. Paciente principal de prueba
        $patient = \App\Models\User::updateOrCreate(
            ['email' => 'ana.demo@mentesana.test'],
            [
                'name'              => 'Ana Sofía Morales',
                'password'          => Hash::make('demo_password_123'),
                'phone'             => '72418930',
                'email_verified_at' => now(),
            ]
        );
        $patient->assignRole('patient');

        DB::table('profiles_patient')->updateOrInsert(
            ['user_id' => $patient->id],
            [
                'display_name' => 'Ana Sofía',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]
        );

        // 4. Ciudades, especialidades, profesionales, pacientes, citas, artículos y pruebas en vivo
        $this->call([
            CitySeeder::class,
            CategoryAndSpecialtySeeder::class,
            ProfessionalSeeder::class,
            PatientAndAppointmentSeeder::class,
            ArticleSeeder::class,
            PresentationDemoSeeder::class,
        ]);
    }
}
