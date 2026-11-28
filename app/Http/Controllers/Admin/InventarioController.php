<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
class InventarioController extends Controller {
    public function index(Request $request) {
        $f=$request->validate(['buscar'=>'nullable|string|max:100','tipo'=>'nullable|in:entrada,salida,ajuste','desde'=>'nullable|date_format:Y-m-d','hasta'=>['nullable','date_format:Y-m-d',...($request->filled('desde')?['after_or_equal:desde']:[])]]);
        $movimientos=DB::table('movimientos_inventario as m')->join('inventarios as i','i.id','=','m.inventario_id')->join('productos as p','p.id','=','i.producto_id')->leftJoin('users as u','u.id','=','m.user_id')->select('m.*','p.nombre as producto','p.sku','u.name as usuario')
            ->when(!empty($f['buscar']),fn($q)=>$q->where(fn($x)=>$x->where('p.nombre','like','%'.$f['buscar'].'%')->orWhere('p.sku','like','%'.$f['buscar'].'%')))
            ->when(isset($f['tipo']),fn($q)=>$q->where('m.tipo_movimiento',$f['tipo']))
            ->when(isset($f['desde']),fn($q)=>$q->where('m.created_at','>=',Carbon::parse($f['desde'],'America/Lima')->utc()))
            ->when(isset($f['hasta']),fn($q)=>$q->where('m.created_at','<',Carbon::parse($f['hasta'],'America/Lima')->addDay()->utc()))
            ->orderByDesc('m.id')->paginate(20)->withQueryString();
        return view('admin.inventario',compact('movimientos'));
    }
}
