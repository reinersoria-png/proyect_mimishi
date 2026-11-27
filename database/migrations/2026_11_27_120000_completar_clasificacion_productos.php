<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Support\CatalogoConfig;
use App\Support\ClasificacionProducto;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('productos as p')->join('categorias as c', 'c.id', '=', 'p.categoria_id')
            ->select('p.*', 'c.nombre as categoria_nombre')->orderBy('p.id')->chunkById(100, function ($productos) {
                foreach ($productos as $p) {
                    $sub = $p->subcategoria;
                    if (!$sub || !in_array($sub, CatalogoConfig::subcategorias($p->categoria_nombre), true)) {
                        $sub = ClasificacionProducto::sugerir($p->categoria_nombre, $p->nombre);
                    }
                    $datos = ['subcategoria' => $sub];
                    $datos['descripcion'] = $p->descripcion === null ? null : trim(preg_replace('/\n?\[Filtros:.*?\]\s*$/s', '', $p->descripcion));
                    if (CatalogoConfig::arenaExclusiva($p->categoria_nombre, $sub) && mb_strtoupper(trim($p->marca ?? '')) !== 'MIMISHI') {
                        $datos['estado'] = false;
                    }
                    if (empty($p->filtros) || in_array($p->filtros, ['[]','{}'], true)) {
                        if ($p->sku === 'MIM-F01' && $sub === 'Alimento seco') $datos['filtros'] = json_encode(['Por edad'=>['Adultos']], JSON_UNESCAPED_UNICODE);
                        if ($p->sku === 'MIM-F02' && $sub === 'Snacks') $datos['filtros'] = json_encode(['Sabor'=>['Pollo']], JSON_UNESCAPED_UNICODE);
                        if (in_array($p->sku, ['MIM-A01','MIM-A02'], true) && $sub === 'Arena aglomerante') $datos['filtros'] = json_encode(['Peso'=>[$p->sku === 'MIM-A01' ? '4 kg - 5 kg' : '8 kg - 10 kg']], JSON_UNESCAPED_UNICODE);
                    }
                    DB::table('productos')->where('id', $p->id)->update($datos);
                }
            }, 'p.id', 'id');
    }

    public function down(): void
    {
        // No revertir datos de catálogo ni reactivar productos de marcas ajenas.
    }
};
