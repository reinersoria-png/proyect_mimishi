<?php
namespace App\Support;
use Illuminate\Support\Facades\DB;
class PrecioPromocional
{
    public static function consulta()
    {
        $ahora=now();
        return DB::table('promocion_productos as pp')->join('promociones as pr','pr.id','=','pp.promocion_id')
            ->whereColumn('pp.producto_id','p.id')->where('pr.estado',true)
            ->where('pr.fecha_inicio','<=',$ahora)->where('pr.fecha_fin','>',$ahora)
            ->whereColumn('pp.precio_promocional','<','p.precio')->where('pp.precio_promocional','>',0)
            ->selectRaw('MIN(pp.precio_promocional)');
    }
    public static function expresion($consulta): string
    {
        return 'COALESCE(('.$consulta->toSql().'), p.precio)';
    }
}
