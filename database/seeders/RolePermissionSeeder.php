<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $administrador = Role::where('nombre', 'Administrador')
                ->firstOrFail();

            $cliente = Role::where('nombre', 'Cliente')
                ->firstOrFail();

            $permisosAdmin = Permission::where('estado', true)
                ->whereNotIn('slug', [
                    'proveedores.gestionar',
                    'proveedores.portal',
                    'entregas.asignadas',
                ])
                ->pluck('id');

            $administrador->permissions()->sync($permisosAdmin);

            $permisosCliente = Permission::where('estado', true)
                ->whereIn('slug', [
                    'productos.ver',
                    'pedidos.ver',
                    'pedidos.crear',
                    'pedidos.cancelar',
                    'reclamos.registrar',
                    'perfil.ver',
                    'perfil.editar',
                ])
                ->pluck('id');

            $cliente->permissions()->sync($permisosCliente);

        });
    }
}
