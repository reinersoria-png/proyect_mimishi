<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function () {
            $administrador = User::firstOrCreate(
                ['email' => 'admin@mimishi.pe'],
                [
                    'name' => 'Administrador MIMISHI',
                    'password' => 'Admin1234',
                    'telefono' => '999111222',
                    'estado' => true,
                ]
            );

            $cliente = User::firstOrCreate(
                ['email' => 'cliente@mimishi.pe'],
                [
                    'name' => 'Cliente MIMISHI',
                    'password' => 'Cliente1234',
                    'telefono' => '999333444',
                    'estado' => true,
                ]
            );

            $rolAdmin = Role::where('nombre', 'Administrador')
                ->firstOrFail();

            $rolCliente = Role::where('nombre', 'Cliente')
                ->firstOrFail();

            if ($administrador->wasRecentlyCreated) {
                $administrador->roles()->attach($rolAdmin->id);
            }

            if ($cliente->wasRecentlyCreated) {
                $cliente->roles()->attach($rolCliente->id);
            }
        });
    }
}
