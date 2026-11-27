<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImagenProductoSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }
        $skus = ['MIM-A01', 'MIM-A02', 'MIM-F01', 'MIM-F02', 'MIM-J01', 'MIM-J02', 'MIM-X01', 'MIM-X02', 'MIM-H01', 'MIM-C01', 'MIM-J03', 'MIM-H02'];
        foreach ($skus as $sku) {
            $producto = DB::table('productos')->where('sku', $sku)->first();
            if (!$producto || DB::table('producto_imagenes')->where('producto_id', $producto->id)->exists()) {
                continue;
            }
            $archivo = strtolower($sku).'.webp';
            $origen = public_path('images/productos/'.$archivo);
            $ruta = 'productos/mimishi-catalogo/'.$archivo;
            if (!is_file($origen) || !Storage::disk('public')->put($ruta, file_get_contents($origen))) {
                throw new \RuntimeException('No se pudo copiar la imagen de '.$sku);
            }
            DB::transaction(function () use ($producto, $ruta) {
                DB::table('productos')->where('id', $producto->id)->lockForUpdate()->first();
                if (DB::table('producto_imagenes')->where('producto_id', $producto->id)->exists()) {
                    return;
                }
                DB::table('producto_imagenes')->insert([
                    'producto_id' => $producto->id,
                    'ruta_imagen' => $ruta,
                    'texto_alternativo' => $producto->nombre,
                    'es_principal' => true,
                    'orden' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        }
    }
}
