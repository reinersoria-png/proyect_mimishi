<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tablas = [
            'recepcion_detalles',
            'recepciones_abastecimiento',
            'abastecimiento_detalles',
            'solicitudes_abastecimiento',
            'proveedor_perfiles',
            'gastos',
        ];

        foreach ($tablas as $tabla) {
            if (Schema::hasTable($tabla) && DB::table($tabla)->exists()) {
                throw new RuntimeException(
                    "La tabla $tabla contiene registros."
                );
            }
        }

        foreach ($tablas as $tabla) {
            Schema::dropIfExists($tabla);
        }
    }

    public function down(): void
    {
        $migraciones = [
            '2026_11_12_081211_create_proveedor_perfiles_table.php',
            '2026_11_13_032743_create_solicitudes_abastecimiento_table.php',
            '2026_11_13_032856_create_abastecimiento_detalles_table.php',
            '2026_11_13_032941_create_recepciones_abastecimiento_table.php',
            '2026_11_13_033046_create_recepcion_detalles_table.php',
            '2026_11_13_034234_create_gastos_table.php',
        ];

        foreach ($migraciones as $archivo) {
            $migracion = require __DIR__ . '/' . $archivo;
            $migracion->up();
        }
    }
};