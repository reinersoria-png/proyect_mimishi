<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) return;

        DB::transaction(function () {
            $zonas = [
                ['Lima Metropolitana', 'Lima', 'Lima', 'propio', 8, 1],
                ['Arequipa (provincia)', 'Arequipa', 'Arequipa', 'externo', 18, 3],
            ];
            foreach ($zonas as [$nombre, $dep, $prov, $tipo, $costo, $dias]) {
                $zona = DB::table('zonas_entrega')->where('nombre', $nombre)->first();
                $id = $zona?->id ?? DB::table('zonas_entrega')->insertGetId([
                    'nombre' => $nombre, 'departamento' => $dep, 'provincia' => $prov,
                    'tipo_entrega' => $tipo, 'costo_envio' => $costo, 'tiempo_estimado_dias' => $dias,
                    'activo' => true, 'created_at' => now(), 'updated_at' => now(),
                ]);
                for ($i = $dias; $i < $dias + 14; $i++) {
                    $fecha = now('America/Lima')->addDays($i)->toDateString();
                    foreach ([['09:00:00','12:00:00'], ['14:00:00','17:00:00']] as [$inicio, $fin]) {
                        DB::table('horarios_entrega')->insertOrIgnore([
                            'zona_entrega_id' => $id, 'fecha' => $fecha, 'hora_inicio' => $inicio,
                            'hora_fin' => $fin, 'capacidad_maxima' => 10, 'activo' => true,
                            'created_at' => now(), 'updated_at' => now(),
                        ]);
                    }
                }
            }
            foreach ([['propio','Delivery MIMISHI'], ['externo','Transportista externo de prueba']] as [$tipo,$nombre]) {
                if (!DB::table('transportistas')->where('nombre', $nombre)->exists()) {
                    DB::table('transportistas')->insert(['tipo'=>$tipo,'nombre'=>$nombre,'activo'=>true,'created_at'=>now(),'updated_at'=>now()]);
                }
            }
        });
    }
}
