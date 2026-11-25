<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $anterior = Role::where('nombre', 'Superadministrador')->first();

            if ($anterior && !Role::where('nombre', 'Administrador')->exists()) {
                $anterior->update([
                    'nombre' => 'Administrador',
                ]);
            }

            Role::updateOrCreate(
                ['nombre' => 'Administrador'],
                [
                    'descripcion' => 'Administración general de MIMISHI',
                    'estado' => true,
                ]
            );

            Role::updateOrCreate(
                ['nombre' => 'Cliente'],
                [
                    'descripcion' => 'Compras y seguimiento de pedidos',
                    'estado' => true,
                ]
            );

            Role::whereNotIn('nombre', [
                'Administrador',
                'Cliente',
            ])->update(['estado' => false]);

        });
    }
}
