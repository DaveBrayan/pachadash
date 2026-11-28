<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Registra al Super Administrador con admin@pachabol.com en MySQL.
     */
    public function run(): void
    {
        User::truncate();

        User::create([
            'nombres' => 'Super',
            'apellidos' => 'Administrador',
            'name' => 'Super Administrador',
            'cargo' => 'Super Administrador General',
            'email' => 'admin@pachabol.com',
            'telefono' => '+591 71023456',
            'rol' => 'Admin',
            'sistemas' => ['Landing', 'Lab', 'Congreso', 'Recursos'],
            'permisos' => 'Total (SuperAdmin)',
            'estado' => 'Activo',
            'password' => Hash::make('PachaPass2026*'),
            'must_change_password' => false,
            'two_factor_enabled' => true,
            'two_factor_secret' => 'PACHA-2FA-SA-7789',
            'password_reset_token' => 'PCH-RST-' . strtoupper(Str::random(12)),
            'ultimo_acceso' => now(),
        ]);
    }
}
